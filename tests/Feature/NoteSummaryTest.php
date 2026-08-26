<?php

namespace Tests\Feature;

use App\Models\Note;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class NoteSummaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_generate_ai_summary_for_note(): void
    {
        $note = Note::create([
            'title' => 'Kubernetes Pod Recovery and Monitoring',
            'content' => 'In Kubernetes, pod health is monitored via liveness and readiness probes. If a container crashes continuously, Kubernetes marks it as CrashLoopBackOff. To inspect issues, run kubectl describe pod followed by kubectl logs to capture runtime errors and OOM events.',
            'category' => 'DevOps',
        ]);

        $response = $this->postJson("/api/notes/{$note->id}/summary");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.note_id', $note->id)
            ->assertJsonStructure([
                'data' => [
                    'note_id',
                    'title',
                    'summary',
                    'generated_at',
                    'cached',
                    'model',
                ]
            ]);

        $this->assertNotEmpty($response->json('data.summary'));
        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
        ]);
        
        $updatedNote = $note->fresh();
        $this->assertNotNull($updatedNote->summary);
        $this->assertNotNull($updatedNote->summary_generated_at);
    }

    public function test_summary_is_cached_on_subsequent_requests(): void
    {
        $note = Note::create([
            'title' => 'Redis Memory Architecture',
            'content' => 'Redis maintains dataset in memory. It provides persistence via RDB snapshots and AOF logs.',
            'category' => 'Backend',
        ]);

        // First call generates summary
        $response1 = $this->postJson("/api/notes/{$note->id}/summary");
        $response1->assertStatus(200);

        // Second call should return cached response
        $response2 = $this->postJson("/api/notes/{$note->id}/summary");
        $response2->assertStatus(200)
            ->assertJsonPath('data.cached', true);
    }

    public function test_returns_404_for_summary_on_non_existent_note(): void
    {
        $response = $this->postJson('/api/notes/999999/summary');

        $response->assertStatus(404)
            ->assertJsonPath('success', false);
    }
}
