<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\NoteEmbedding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_note_with_valid_data(): void
    {
        $payload = [
            'title' => 'Building Microservices in Go',
            'content' => 'High throughput microservices using gRPC and Go channels.',
            'category' => 'Backend',
            'tags' => ['go', 'grpc', 'microservices'],
            'is_pinned' => true,
            'color' => '#3b82f6',
        ];

        $response = $this->postJson('/api/notes', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Building Microservices in Go')
            ->assertJsonPath('data.category', 'Backend')
            ->assertJsonPath('data.is_pinned', true);

        $this->assertDatabaseHas('notes', [
            'title' => 'Building Microservices in Go',
            'category' => 'Backend',
        ]);

        // Assert vector embedding was automatically created
        $this->assertDatabaseHas('note_embeddings', [
            'note_id' => $response->json('data.id'),
        ]);
    }

    public function test_cannot_create_note_without_title_or_content(): void
    {
        $response = $this->postJson('/api/notes', [
            'category' => 'General',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['title', 'content']]);
    }

    public function test_can_list_notes_with_pagination(): void
    {
        Note::factory()->count(15)->create();

        $response = $this->getJson('/api/notes?page=1&limit=5');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('pagination.per_page', 5)
            ->assertJsonPath('pagination.current_page', 1)
            ->assertJsonPath('pagination.total', 15)
            ->assertJsonCount(5, 'data');
    }

    public function test_can_retrieve_single_note(): void
    {
        $note = Note::create([
            'title' => 'Single Note Test',
            'content' => 'Content of single note for unit testing.',
            'category' => 'DevOps',
        ]);

        $response = $this->getJson("/api/notes/{$note->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $note->id)
            ->assertJsonPath('data.title', 'Single Note Test');
    }

    public function test_returns_404_when_retrieving_non_existent_note(): void
    {
        $response = $this->getJson('/api/notes/99999');

        $response->assertStatus(404)
            ->assertJsonPath('success', false);
    }

    public function test_can_update_existing_note(): void
    {
        $note = Note::create([
            'title' => 'Original Title',
            'content' => 'Original Content',
            'category' => 'General',
        ]);

        $response = $this->putJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
            'content' => 'Updated Content description.',
            'category' => 'Tech',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.title', 'Updated Title')
            ->assertJsonPath('data.category', 'Tech');

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_can_delete_note_and_cascade_embeddings(): void
    {
        $note = Note::create([
            'title' => 'Note to be deleted',
            'content' => 'This note will be removed completely.',
        ]);

        NoteEmbedding::create([
            'note_id' => $note->id,
            'vector' => [0.1, 0.2, 0.3],
            'dimension' => 3,
            'model' => 'test-model',
        ]);

        $response = $this->deleteJson("/api/notes/{$note->id}");

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
        $this->assertDatabaseMissing('note_embeddings', ['note_id' => $note->id]);
    }
}
