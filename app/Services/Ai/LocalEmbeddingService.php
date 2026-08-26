<?php

namespace App\Services\Ai;

use App\Services\Ai\Contracts\AiServiceInterface;

class LocalEmbeddingService implements AiServiceInterface
{
    protected int $dimension;

    /**
     * Common English stop words for filtering.
     */
    protected array $stopWords = [
        'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'as', 'at',
        'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by', 'could', 'did',
        'do', 'does', 'doing', 'down', 'during', 'each', 'few', 'for', 'from', 'further', 'had', 'has', 'have',
        'having', 'he', 'her', 'here', 'hers', 'herself', 'him', 'himself', 'his', 'how', 'i', 'if', 'in',
        'into', 'is', 'it', 'its', 'itself', 'just', 'me', 'more', 'most', 'my', 'myself', 'no', 'nor', 'not',
        'now', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'our', 'ours', 'ourselves', 'out', 'over',
        'own', 'same', 'she', 'should', 'so', 'some', 'such', 'than', 'that', 'the', 'their', 'theirs', 'them',
        'themselves', 'then', 'there', 'these', 'they', 'this', 'those', 'through', 'to', 'too', 'under', 'until',
        'up', 'very', 'was', 'we', 'were', 'what', 'when', 'where', 'which', 'while', 'who', 'whom', 'why',
        'will', 'with', 'would', 'you', 'your', 'yours', 'yourself', 'yourselves'
    ];

    public function __construct(int $dimension = 64)
    {
        $this->dimension = $dimension;
    }

    public function getModelName(): string
    {
        return 'local-vector-engine-v1';
    }

    /**
     * Generate dense vector embedding (64 dimensions) normalized to L2 norm = 1.0.
     */
    public function generateEmbedding(string $text): array
    {
        $vector = array_fill(0, $this->dimension, 0.0);
        $normalizedText = strtolower(trim($text));
        
        if (empty($normalizedText)) {
            return $vector;
        }

        // 1. Word tokens
        $words = preg_split('/[^\p{L}\p{N}]+/u', $normalizedText, -1, PREG_SPLIT_NO_EMPTY);
        
        foreach ($words as $word) {
            if (in_array($word, $this->stopWords) && strlen($word) < 4) {
                continue;
            }
            
            // Hash word into multiple buckets for semantic representation
            $hash = crc32($word);
            $idx1 = abs($hash) % $this->dimension;
            $idx2 = abs((int)($hash * 31 + 17)) % $this->dimension;
            
            $weight = strlen($word) >= 5 ? 1.5 : 1.0;
            $vector[$idx1] += $weight;
            $vector[$idx2] += ($weight * 0.5);

            // 2. Character n-grams (3-grams for subword morphologic similarity)
            $len = mb_strlen($word);
            if ($len >= 3) {
                for ($i = 0; $i <= $len - 3; $i++) {
                    $ngram = mb_substr($word, $i, 3);
                    $ngramHash = abs(crc32($ngram)) % $this->dimension;
                    $vector[$ngramHash] += 0.35;
                }
            }
        }

        // L2 normalize the vector: ||v|| = 1.0
        $sumSquares = 0.0;
        foreach ($vector as $val) {
            $sumSquares += ($val * $val);
        }

        $magnitude = sqrt($sumSquares);
        if ($magnitude > 0.0) {
            for ($i = 0; $i < $this->dimension; $i++) {
                $vector[$i] = round($vector[$i] / $magnitude, 6);
            }
        }

        return $vector;
    }

    /**
     * Generate concise extractive and conceptual AI summary from text content.
     */
    public function generateSummary(string $content, ?string $title = null): string
    {
        $cleanContent = trim(strip_tags($content));
        if (empty($cleanContent)) {
            return 'No content available to summarize.';
        }

        // Split into sentences
        $sentences = preg_split('/(?<=[.?!])\s+/u', $cleanContent, -1, PREG_SPLIT_NO_EMPTY);
        
        if (count($sentences) <= 2) {
            return $cleanContent;
        }

        // Calculate term frequency
        $words = preg_split('/[^\p{L}\p{N}]+/u', strtolower($cleanContent), -1, PREG_SPLIT_NO_EMPTY);
        $wordFreq = [];
        foreach ($words as $w) {
            if (!in_array($w, $this->stopWords) && strlen($w) > 2) {
                $wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
            }
        }

        // Score sentences
        $scoredSentences = [];
        foreach ($sentences as $index => $sentence) {
            $sWords = preg_split('/[^\p{L}\p{N}]+/u', strtolower($sentence), -1, PREG_SPLIT_NO_EMPTY);
            $score = 0;
            foreach ($sWords as $sw) {
                $score += $wordFreq[$sw] ?? 0;
            }
            
            // Positional bonus: first sentence gets 1.5x, second gets 1.2x
            if ($index === 0) $score *= 1.5;
            if ($index === 1) $score *= 1.2;

            // Title relevance bonus
            if ($title) {
                $titleWords = preg_split('/[^\p{L}\p{N}]+/u', strtolower($title), -1, PREG_SPLIT_NO_EMPTY);
                foreach ($titleWords as $tw) {
                    if (in_array($tw, $sWords)) {
                        $score += 3.0;
                    }
                }
            }

            $scoredSentences[] = [
                'index' => $index,
                'sentence' => trim($sentence),
                'score' => $score,
            ];
        }

        // Sort by score descending and take top 2-3 sentences
        usort($scoredSentences, fn($a, $b) => $b['score'] <=> $a['score']);
        $topSentences = array_slice($scoredSentences, 0, min(3, count($scoredSentences)));

        // Re-order top sentences chronologically to maintain natural flow
        usort($topSentences, fn($a, $b) => $a['index'] <=> $b['index']);

        $summaryParts = array_map(fn($item) => $item['sentence'], $topSentences);
        return implode(' ', $summaryParts);
    }
}
