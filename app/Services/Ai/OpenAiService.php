<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpenAiService implements AiServiceInterface
{
    protected string $apiKey;
    protected string $model;
    protected string $embeddingModel;
    protected string $endpoint;
    protected LocalEmbeddingService $localFallback;

    public function __construct(?string $apiKey = null, ?string $model = null, ?string $embeddingModel = null)
    {
        $this->apiKey = $apiKey ?? (string)config('ai.openai.api_key', '');
        $this->model = $model ?? (string)config('ai.openai.model', 'gpt-4o-mini');
        $this->embeddingModel = $embeddingModel ?? (string)config('ai.openai.embedding_model', 'text-embedding-3-small');
        $this->endpoint = (string)config('ai.openai.endpoint', 'https://api.openai.com/v1');
        $this->localFallback = new LocalEmbeddingService();
    }

    public function getModelName(): string
    {
        return !empty($this->apiKey) ? "openai:{$this->model}" : $this->localFallback->getModelName();
    }

    public function generateSummary(string $content, ?string $title = null): string
    {
        if (empty($this->apiKey)) {
            return $this->localFallback->generateSummary($content, $title);
        }

        try {
            $userPrompt = "Please generate a clear, executive summary (2-4 key bullet points) of the following note.";
            if ($title) {
                $userPrompt .= "\nTitle: {$title}";
            }
            $userPrompt .= "\nContent:\n{$content}";

            $response = Http::withToken($this->apiKey)
                ->timeout(10)
                ->post("{$this->endpoint}/chat/completions", [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are an AI assistant specialized in concise, structured text summarization.'],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'temperature' => 0.3,
                    'max_tokens' => 250,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $text = $data['choices'][0]['message']['content'] ?? null;
                if (!empty($text)) {
                    return trim($text);
                }
            }

            Log::warning('OpenAI summary API non-200 response: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('OpenAI summary failed: ' . $e->getMessage());
        }

        return $this->localFallback->generateSummary($content, $title);
    }

    public function generateEmbedding(string $text): array
    {
        if (empty($this->apiKey)) {
            return $this->localFallback->generateEmbedding($text);
        }

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(10)
                ->post("{$this->endpoint}/embeddings", [
                    'model' => $this->embeddingModel,
                    'input' => $text,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $values = $data['data'][0]['embedding'] ?? null;
                if (is_array($values) && !empty($values)) {
                    return $values;
                }
            }

            Log::warning('OpenAI embedding API non-200: ' . $response->body());
        } catch (\Throwable $e) {
            Log::error('OpenAI embedding failed: ' . $e->getMessage());
        }

        return $this->localFallback->generateEmbedding($text);
    }
}
