<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiServiceInterface;
use InvalidArgumentException;

class AiManager implements AiServiceInterface
{
    protected AiServiceInterface $driver;

    public function __construct(?string $provider = null)
    {
        $provider = $provider ?? (string)config('ai.provider', 'gemini');
        $this->driver = $this->resolveDriver($provider);
    }

    protected function resolveDriver(string $provider): AiServiceInterface
    {
        return match (strtolower($provider)) {
            'gemini', 'google' => new GeminiAiService(),
            'openai', 'gpt' => new OpenAiService(),
            'local' => new LocalEmbeddingService((int)config('ai.local.dimension', 64)),
            default => new LocalEmbeddingService((int)config('ai.local.dimension', 64)),
        };
    }

    public function generateSummary(string $content, ?string $title = null): string
    {
        return $this->driver->generateSummary($content, $title);
    }

    public function generateEmbedding(string $text): array
    {
        return $this->driver->generateEmbedding($text);
    }

    public function getModelName(): string
    {
        return $this->driver->getModelName();
    }

    public function getDriver(): AiServiceInterface
    {
        return $this->driver;
    }
}
