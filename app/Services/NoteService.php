<?php

namespace App\Services;

use App\Models\Note;
use App\Services\Ai\Contracts\AiServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class NoteService
{
    protected AiServiceInterface $aiService;
    protected SemanticSearchService $semanticSearchService;

    public function __construct(AiServiceInterface $aiService, SemanticSearchService $semanticSearchService)
    {
        $this->aiService = $aiService;
        $this->semanticSearchService = $semanticSearchService;
    }

    /**
     * Get paginated notes list with search, category filtering, and sorting.
     */
    public function getPaginatedNotes(array $filters = [], int $limit = 10): LengthAwarePaginator
    {
        $limit = max(1, min(100, $limit)); // Ensure limit is between 1 and 100

        $query = Note::with('embedding')
            ->search($filters['search'] ?? null)
            ->category($filters['category'] ?? null)
            ->pinnedFirst();

        return $query->paginate($limit);
    }

    /**
     * Create a new note and generate its semantic embedding.
     */
    public function createNote(array $data): Note
    {
        $note = Note::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'category' => $data['category'] ?? 'General',
            'tags' => $data['tags'] ?? [],
            'is_pinned' => (bool)($data['is_pinned'] ?? false),
            'color' => $data['color'] ?? '#ffffff',
        ]);

        // Generate vector embedding for semantic search
        try {
            $this->semanticSearchService->indexNote($note);
        } catch (\Throwable $e) {
            Log::warning("Embedding generation failed for note {$note->id}: " . $e->getMessage());
        }

        $this->clearNotesCache();

        return $note->load('embedding');
    }

    /**
     * Get note by ID.
     */
    public function getNoteById(int $id): Note
    {
        return Note::with('embedding')->findOrFail($id);
    }

    /**
     * Update an existing note and regenerate embedding if content changed.
     */
    public function updateNote(Note $note, array $data): Note
    {
        $contentOrTitleChanged = (isset($data['title']) && $data['title'] !== $note->title)
            || (isset($data['content']) && $data['content'] !== $note->content)
            || (isset($data['category']) && $data['category'] !== $note->category);

        $note->update($data);

        if ($contentOrTitleChanged) {
            // Reset existing summary if content was modified
            if (isset($data['content']) && $data['content'] !== $note->getOriginal('content')) {
                $note->update([
                    'summary' => null,
                    'summary_generated_at' => null,
                ]);
                $this->clearSummaryCache($note->id);
            }

            // Regenerate vector embedding
            try {
                $this->semanticSearchService->indexNote($note);
            } catch (\Throwable $e) {
                Log::warning("Embedding update failed for note {$note->id}: " . $e->getMessage());
            }
        }

        $this->clearNotesCache();

        return $note->fresh(['embedding']);
    }

    /**
     * Delete a note and its embeddings.
     */
    public function deleteNote(Note $note): bool
    {
        $id = $note->id;
        $deleted = $note->delete();

        $this->clearSummaryCache($id);
        $this->clearNotesCache();

        return (bool)$deleted;
    }

    /**
     * Generate an AI-powered summary for a note with Redis/Laravel Cache.
     */
    public function generateSummary(Note $note, bool $force = false): array
    {
        $cacheKey = "note_summary_{$note->id}";

        if (!$force) {
            // Return cached summary if exists in cache
            $cachedSummary = Cache::get($cacheKey);
            if ($cachedSummary) {
                return [
                    'note_id' => $note->id,
                    'title' => $note->title,
                    'summary' => $cachedSummary,
                    'generated_at' => $note->summary_generated_at?->toIso8601String() ?? now()->toIso8601String(),
                    'cached' => true,
                    'model' => $this->aiService->getModelName(),
                ];
            }

            // Return saved database summary if already generated
            if (!empty($note->summary)) {
                Cache::put($cacheKey, $note->summary, config('ai.cache_ttl_seconds', 86400));
                return [
                    'note_id' => $note->id,
                    'title' => $note->title,
                    'summary' => $note->summary,
                    'generated_at' => $note->summary_generated_at?->toIso8601String() ?? now()->toIso8601String(),
                    'cached' => true,
                    'model' => $this->aiService->getModelName(),
                ];
            }
        }

        // Generate fresh AI summary
        $summary = $this->aiService->generateSummary($note->content, $note->title);
        $generatedAt = now();

        // Update note in database
        $note->update([
            'summary' => $summary,
            'summary_generated_at' => $generatedAt,
        ]);

        // Store in Redis / Cache store
        Cache::put($cacheKey, $summary, config('ai.cache_ttl_seconds', 86400));

        return [
            'note_id' => $note->id,
            'title' => $note->title,
            'summary' => $summary,
            'generated_at' => $generatedAt->toIso8601String(),
            'cached' => false,
            'model' => $this->aiService->getModelName(),
        ];
    }

    protected function clearSummaryCache(int $noteId): void
    {
        Cache::forget("note_summary_{$noteId}");
    }

    protected function clearNotesCache(): void
    {
        Cache::forget('notes_stats');
    }
}
