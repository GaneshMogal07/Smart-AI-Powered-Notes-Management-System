<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Http\Requests\SemanticSearchRequest;
use App\Http\Resources\NoteResource;
use App\Http\Resources\NoteCollection;
use App\Models\Note;
use App\Services\NoteService;
use App\Services\SemanticSearchService;
use App\Services\Ai\Contracts\AiServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class NoteController extends Controller
{
    protected NoteService $noteService;
    protected SemanticSearchService $semanticSearchService;
    protected AiServiceInterface $aiService;

    public function __construct(
        NoteService $noteService,
        SemanticSearchService $semanticSearchService,
        AiServiceInterface $aiService
    ) {
        $this->noteService = $noteService;
        $this->semanticSearchService = $semanticSearchService;
        $this->aiService = $aiService;
    }

    /**
     * Display a paginated listing of notes.
     *
     * GET /api/notes?page=1&limit=10&search=...&category=...
     */
    public function index(Request $request): NoteCollection
    {
        $limit = (int)$request->query('limit', 10);
        $filters = [
            'search' => $request->query('search'),
            'category' => $request->query('category'),
        ];

        $notes = $this->noteService->getPaginatedNotes($filters, $limit);

        return new NoteCollection($notes);
    }

    /**
     * Store a newly created note.
     *
     * POST /api/notes
     */
    public function store(StoreNoteRequest $request): JsonResponse
    {
        $note = $this->noteService->createNote($request->validated());

        return (new NoteResource($note))
            ->additional([
                'success' => true,
                'message' => 'Note created successfully and indexed for semantic search.',
            ])
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified note.
     *
     * GET /api/notes/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            $note = $this->noteService->getNoteById($id);

            return (new NoteResource($note))
                ->additional([
                    'success' => true,
                ])
                ->response()
                ->setStatusCode(Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Note with ID {$id} not found.",
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Update the specified note.
     *
     * PUT/PATCH /api/notes/{id}
     */
    public function update(UpdateNoteRequest $request, int $id): JsonResponse
    {
        try {
            $note = $this->noteService->getNoteById($id);
            $updatedNote = $this->noteService->updateNote($note, $request->validated());

            return (new NoteResource($updatedNote))
                ->additional([
                    'success' => true,
                    'message' => 'Note updated successfully.',
                ])
                ->response()
                ->setStatusCode(Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Note with ID {$id} not found.",
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Remove the specified note.
     *
     * DELETE /api/notes/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $note = $this->noteService->getNoteById($id);
            $this->noteService->deleteNote($note);

            return response()->json([
                'success' => true,
                'message' => 'Note deleted successfully.',
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Note with ID {$id} not found.",
            ], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Generate an AI-based summary of the note content.
     *
     * POST /api/notes/{id}/summary
     */
    public function summary(Request $request, int $id): JsonResponse
    {
        try {
            $note = $this->noteService->getNoteById($id);
            $force = $request->boolean('force', false);

            $summaryData = $this->noteService->generateSummary($note, $force);

            return response()->json([
                'success' => true,
                'message' => 'AI Summary generated successfully.',
                'data' => $summaryData,
            ], Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => "Note with ID {$id} not found.",
            ], Response::HTTP_NOT_FOUND);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate AI summary: ' . $e->getMessage(),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * AI-Powered Semantic Search using Vector Embeddings & Cosine Similarity.
     *
     * POST /api/notes/semantic-search
     * GET /api/notes/semantic-search?query=...
     */
    public function semanticSearch(SemanticSearchRequest $request): JsonResponse
    {
        $query = $request->input('query');
        $limit = (int)($request->input('limit') ?? 10);
        $category = $request->input('category');
        $minScore = (float)($request->input('min_score') ?? 0.05);

        $results = $this->semanticSearchService->search($query, $limit, $minScore, $category);

        $formattedResults = array_map(function ($item) {
            return [
                'note' => new NoteResource($item['note']),
                'similarity_score' => $item['similarity_score'],
                'similarity_percentage' => $item['similarity_percentage'],
                'raw_cosine' => $item['raw_cosine'],
                'model' => $item['model'],
            ];
        }, $results);

        return response()->json([
            'success' => true,
            'query' => $query,
            'results_count' => count($formattedResults),
            'model_used' => $this->aiService->getModelName(),
            'data' => $formattedResults,
        ], Response::HTTP_OK);
    }

    /**
     * Get system overview stats for dashboard.
     *
     * GET /api/notes/stats/overview
     */
    public function stats(): JsonResponse
    {
        $totalNotes = Note::count();
        $notesWithSummary = Note::whereNotNull('summary')->count();
        $notesWithEmbeddings = \App\Models\NoteEmbedding::count();
        $categories = Note::select('category', \DB::raw('count(*) as count'))
            ->groupBy('category')
            ->pluck('count', 'category');

        return response()->json([
            'success' => true,
            'data' => [
                'total_notes' => $totalNotes,
                'notes_with_summary' => $notesWithSummary,
                'notes_with_embeddings' => $notesWithEmbeddings,
                'categories' => $categories,
                'ai_provider' => config('ai.provider'),
                'active_model' => $this->aiService->getModelName(),
            ]
        ], Response::HTTP_OK);
    }
}
