<?php

namespace App\Services\Ai\Contracts;

interface AiServiceInterface
{
    /**
     * Generate an AI-powered summary of the note content.
     *
     * @param string $content Note text content
     * @param string|null $title Optional note title for context
     * @return string Generated concise summary
     */
    public function generateSummary(string $content, ?string $title = null): string;

    /**
     * Generate dense vector embedding array for semantic search.
     *
     * @param string $text Note text or search query
     * @return array<float> Normalized vector float array
     */
    public function generateEmbedding(string $text): array;

    /**
     * Get the identifier name of the AI model/provider.
     */
    public function getModelName(): string;
}
