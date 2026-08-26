<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Services\SemanticSearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SemanticSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_perform_semantic_search_and_rank_by_cosine_similarity(): void
    {
        $semanticService = app(SemanticSearchService::class);

        $note1 = Note::create([
            'title' => 'Kubernetes Pod Crash Troubleshooting',
            'content' => 'Kubernetes container failure, OOMKilled, readiness probe timeout, and pod crash loop debugging.',
            'category' => 'DevOps',
        ]);
        $semanticService->indexNote($note1);

        $note2 = Note::create([
            'title' => 'Italian Pasta Cooking Recipe',
            'content' => 'Boil salted water and cook spaghetti al dente with olive oil, garlic, and fresh parmesan cheese.',
            'category' => 'Food',
        ]);
        $semanticService->indexNote($note2);

        // Search for cloud container crash
        $response = $this->postJson('/api/notes/semantic-search', [
            'query' => 'container failure and kubernetes pod crash',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('query', 'container failure and kubernetes pod crash')
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'note' => ['id', 'title'],
                        'similarity_score',
                        'similarity_percentage',
                        'raw_cosine',
                        'model',
                    ]
                ]
            ]);

        $results = $response->json('data');
        $this->assertNotEmpty($results);
        // The top match must be the Kubernetes note
        $this->assertEquals($note1->id, $results[0]['note']['id']);
    }

    public function test_semantic_search_requires_query_string(): void
    {
        $response = $this->postJson('/api/notes/semantic-search', []);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['query']]);
    }

    public function test_semantic_search_supports_get_request(): void
    {
        $semanticService = app(SemanticSearchService::class);
        $note = Note::create([
            'title' => 'Vector Math for AI',
            'content' => 'Cosine similarity is computed via dot product over normalized Euclidean vectors.',
            'category' => 'AI & ML',
        ]);
        $semanticService->indexNote($note);

        $response = $this->getJson('/api/notes/semantic-search?query=vector%20cosine%20math');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);
    }
}
