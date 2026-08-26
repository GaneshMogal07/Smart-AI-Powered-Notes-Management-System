<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiAiService implements AiServiceInterface
{
    protected string $apiKey;
    protected string $model;
    protected string $embeddingModel;
    protected string $endpoint;
    protected LocalEmbeddingService $localFallback;

    public function __construct(?string $apiKey = null, ?string $model = null, ?string $embeddingModel = null)
    {
        $this->apiKey = $apiKey ?? (string)config('ai.gemini.api_key', '');
        $this->model = $model ?? (string)config('ai.gemini.model', 'gemini-1.5-flash');
        $this->embeddingModel = $embeddingModel ?? (string)config('ai.gemini.embedding_model', 'text-embedding-004');
        $this->endpoint = (string)config('ai.gemini.endpoint', 'https://generativelanguage.googleapis.com/v1beta/models');
        $this->localFallback = new LocalEmbeddingService();
    }

    public function getModelName(): string
    {
        return !empty($this->apiKey) ? "gemini:{$this->model}" : $this->localFallback->getModelName();
    }

    /**
     * Generate an AI-powered summary using Google Gemini 1.5 Flash.
     */
    public function generateSummary(string $content, ?string $title = null): string
    {
        if (empty($this->apiKey)) {
            return $this->localFallback->generateSummary($content, $title);
        }

        try {
            $prompt = "You are an intelligent note assistant. Generate a clear, concise, and structured summary (2-4 sentences or bullet points) of the following note.";
            if ($title) {
                $prompt .= "\nNote Title: {$title}";
            }
            $prompt .= "\nNote Content:\n{$content}\n\nSummary:";

            $response = Http::timeout(10)->post("{$this->endpoint}/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.3,
                    'maxOutputTokens' => 300,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if (!empty($text)) {
                    return trim($text);
                }
            }

            Log::warning('Gemini summary API non-200 response: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('Gemini summary generation failed: ' . $e->getMessage());
        }

        // Graceful fallback to local algorithm
        return $this->localFallback->generateSummary($content, $title);
    }

    /**
     * Generate dense vector embedding.
     */
    public function generateEmbedding(string $text): array
    {
        if (empty($this->apiKey)) {
            return $this->localFallback->generateEmbedding($text);
        }

        try {
            $response = Http::timeout(10)->post("{$this->endpoint}/{$this->embeddingModel}:embedContent?key={$this->apiKey}", [
                'content' => [
                    'parts' => [
                        ['text' => $text]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $values = $data['embedding']['values'] ?? null;
                if (is_array($values) && !empty($values)) {
                    return $values;
                }
            }

            Log::warning('Gemini embedding API non-200 response: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('Gemini embedding generation failed: ' . $e->getMessage());
        }

        return $this->localFallback->generateEmbedding($text);
    }
}
