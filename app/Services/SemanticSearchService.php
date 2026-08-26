<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteEmbedding;
use App\Services\Ai\Contracts\AiServiceInterface;
use Illuminate\Support\Collection;

class SemanticSearchService
{
    protected AiServiceInterface $aiService;

    public function __construct(AiServiceInterface $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Compute and store/update vector embedding for a note.
     */
    public function indexNote(Note $note): NoteEmbedding
    {
        $text = $note->title . "\n\n" . $note->content;
        if (!empty($note->category)) {
            $text .= "\nCategory: " . $note->category;
        }
        if (!empty($note->tags) && is_array($note->tags)) {
            $text .= "\nTags: " . implode(', ', $note->tags);
        }

        $vector = $this->aiService->generateEmbedding($text);
        $dimension = count($vector);
        $model = $this->aiService->getModelName();

        return NoteEmbedding::updateOrCreate(
            ['note_id' => $note->id],
            [
                'vector' => $vector,
                'dimension' => $dimension,
                'model' => $model,
            ]
        );
    }

    /**
     * Compute cosine similarity between two float vectors.
     *
     * Cosine Similarity = (A . B) / (||A|| * ||B||)
     */
    public function cosineSimilarity(array $vecA, array $vecB): float
    {
        $countA = count($vecA);
        $countB = count($vecB);

        if ($countA === 0 || $countB === 0) {
            return 0.0;
        }

        // Pad with zeros if dimensions differ
        $len = max($countA, $countB);
        $dotProduct = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        for ($i = 0; $i < $len; $i++) {
            $valA = $vecA[$i] ?? 0.0;
            $valB = $vecB[$i] ?? 0.0;

            $dotProduct += ($valA * $valB);
            $normA += ($valA * $valA);
            $normB += ($valB * $valB);
        }

        if ($normA <= 0.0 || $normB <= 0.0) {
            return 0.0;
        }

        $similarity = $dotProduct / (sqrt($normA) * sqrt($normB));
        
        // Clamp value to [-1.0, 1.0] to handle floating point precision
        return max(-1.0, min(1.0, $similarity));
    }

    /**
     * Perform AI-powered semantic search across all notes.
     *
     * @param string $query Natural language query
     * @param int $limit Max results to return
     * @param float $minScore Minimum similarity threshold (0.0 to 1.0)
     * @param string|null $category Filter by category
     * @return array Ranked results with similarity scores and highlight metadata
     */
    public function search(string $query, int $limit = 10, float $minScore = 0.05, ?string $category = null): array
    {
        $trimmedQuery = trim($query);
        if (empty($trimmedQuery)) {
            return [];
        }

        // 1. Generate query vector
        $queryVector = $this->aiService->generateEmbedding($trimmedQuery);

        // 2. Fetch all embeddings with notes
        $embeddingQuery = NoteEmbedding::with('note');
        if (!empty($category) && $category !== 'all') {
            $embeddingQuery->whereHas('note', fn($q) => $q->where('category', $category));
        }

        $embeddings = $embeddingQuery->get();

        // 3. Calculate similarity for each note
        $results = [];
        foreach ($embeddings as $embedding) {
            if (!$embedding->note) {
                continue;
            }

            $noteVector = $embedding->vector;
            if (!is_array($noteVector) || empty($noteVector)) {
                continue;
            }

            $similarity = $this->cosineSimilarity($queryVector, $noteVector);
            
            // Apply bonus if exact keyword is present in title or content
            $keywordBonus = 0.0;
            $qLower = strtolower($trimmedQuery);
            if (str_contains(strtolower($embedding->note->title), $qLower)) {
                $keywordBonus += 0.15;
            } elseif (str_contains(strtolower($embedding->note->content), $qLower)) {
                $keywordBonus += 0.08;
            }

            $finalScore = min(1.0, $similarity + $keywordBonus);

            if ($finalScore >= $minScore) {
                $results[] = [
                    'note' => $embedding->note,
                    'similarity_score' => round($finalScore, 4),
                    'similarity_percentage' => round($finalScore * 100, 1) . '%',
                    'raw_cosine' => round($similarity, 4),
                    'model' => $embedding->model,
                ];
            }
        }

        // 4. Sort descending by similarity score
        usort($results, fn($a, $b) => $b['similarity_score'] <=> $a['similarity_score']);

        return array_slice($results, 0, $limit);
    }

    /**
     * Batch index all notes missing embeddings or all notes.
     */
    public function reindexAll(): int
    {
        $count = 0;
        Note::chunk(50, function (Collection $notes) use (&$count) {
            foreach ($notes as $note) {
                $this->indexNote($note);
                $count++;
            }
        });

        return $count;
    }
}
