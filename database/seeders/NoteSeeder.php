<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Services\SemanticSearchService;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(SemanticSearchService $semanticSearchService): void
    {
        $notesData = [
            [
                'title' => 'Kubernetes Pod CrashLoopBackOff Troubleshooting',
                'content' => "When encountering CrashLoopBackOff in Kubernetes clusters, first inspect logs using kubectl logs <pod-name> --previous. Common root causes include out-of-memory (OOMKilled) events, misconfigured environment variables, missing secret mounts, or application startup panics. Verify liveness and readiness probe timings to ensure containers have adequate grace periods.",
                'category' => 'DevOps',
                'tags' => ['kubernetes', 'docker', 'devops', 'troubleshooting'],
                'is_pinned' => true,
                'color' => '#fef3c7', // amber soft
            ],
            [
                'title' => 'Redis High-Performance Caching Patterns',
                'content' => "Redis serves as an in-memory data store providing sub-millisecond response latency. We can implement Cache-Aside pattern for database reads, Write-Through or Write-Behind for database persistence, and set appropriate TTLs with cache invalidation triggers on mutation events. Using Redis Hashes and sorted sets optimizes memory consumption.",
                'category' => 'Backend',
                'tags' => ['redis', 'caching', 'performance', 'database'],
                'is_pinned' => true,
                'color' => '#fee2e2', // red soft
            ],
            [
                'title' => 'Vector Embeddings & Cosine Similarity in AI Search',
                'content' => "Vector embeddings map discrete textual tokens into continuous multi-dimensional geometric spaces where semantically related concepts cluster together. Cosine similarity calculates the cosine of the angle between two non-zero vectors, bounded between -1 and 1. Dot product over normalized unit vectors offers optimal compute throughput for semantic information retrieval.",
                'category' => 'AI & ML',
                'tags' => ['ai', 'embeddings', 'vectors', 'nlp', 'math'],
                'is_pinned' => false,
                'color' => '#e0e7ff', // indigo soft
            ],
            [
                'title' => 'Laravel 12 Clean Architecture & Service Container',
                'content' => "Leveraging dependency injection via the Laravel Service Container decouples controllers from database queries and third-party APIs. By introducing Service layers, FormRequest validation, DTOs, and API Resources, we guarantee strict separation of concerns, high testability with PHPUnit, and maintainable enterprise backend code.",
                'category' => 'Architecture',
                'tags' => ['laravel', 'php', 'architecture', 'clean-code'],
                'is_pinned' => false,
                'color' => '#dcfce7', // emerald soft
            ],
            [
                'title' => 'Frontend UX Best Practices for Modern SPAs',
                'content' => "Delivering responsive, delightful user experiences requires instantaneous visual feedback, optimistic UI updates, skeleton loading states during async network requests, accessible contrast ratios, and cohesive typographic scales. Micro-interactions and subtle transitions elevate simple CRUD apps to premium tier software.",
                'category' => 'Design',
                'tags' => ['frontend', 'ux', 'css', 'design-system'],
                'is_pinned' => false,
                'color' => '#f3e8ff', // purple soft
            ],
            [
                'title' => 'Sprint Planning: Q3 AI Features Roadmap',
                'content' => "Agenda for tomorrow's executive engineering sync: 1. Finalize automated semantic search rollout. 2. Implement rate limiting on AI summary endpoints to protect inference budget. 3. Run load testing against Redis cluster. 4. Release Swagger OpenAPI documentation to external partner developer portal.",
                'category' => 'Productivity',
                'tags' => ['planning', 'roadmap', 'meeting', 'agile'],
                'is_pinned' => false,
                'color' => '#e0f2fe', // sky soft
            ],
        ];

        foreach ($notesData as $data) {
            $note = Note::create($data);
            // Automatically generate vector embedding
            $semanticSearchService->indexNote($note);
        }
    }
}
