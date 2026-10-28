<?php

namespace App\Services\Knowledge;

use App\Models\Chunk;

class Retriever
{
    private const STOP_WORDS = [
        'a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from', 'how',
        'i', 'in', 'is', 'it', 'of', 'on', 'or', 'the', 'to', 'was', 'what',
        'when', 'where', 'which', 'who', 'why', 'with',
    ];

    /** @return array<int, array{chunk: Chunk, score: float}> */
    public function search(string $question, int $limit = 4): array
    {
        $chunks = Chunk::query()->with('document')->get();

        if ($chunks->isEmpty()) {
            return [];
        }

        $documents = $chunks->map(fn (Chunk $chunk): array => $this->terms(
            $chunk->document->title.' '.$chunk->body,
        ))->all();
        $queryTerms = $this->terms($question);
        $documentFrequency = [];

        foreach ($documents as $terms) {
            foreach (array_unique(array_keys($terms)) as $term) {
                $documentFrequency[$term] = ($documentFrequency[$term] ?? 0) + 1;
            }
        }

        $scores = [];
        foreach ($documents as $index => $terms) {
            $scores[$index] = $this->cosine($queryTerms, $terms, $documentFrequency, count($documents));
        }

        $indices = array_keys($scores);
        usort($indices, fn (int $left, int $right): int => $scores[$right] <=> $scores[$left]);

        return collect(array_slice($indices, 0, max(0, $limit)))
            ->map(fn (int $index): array => [
                'chunk' => $chunks[$index],
                'score' => round($scores[$index], 4),
            ])
            ->all();
    }

    /** @return array<string, int> */
    private function terms(string $text): array
    {
        preg_match_all('/[\pL\pN]+/u', mb_strtolower($text), $matches);
        $tokens = array_filter($matches[0], fn (string $token): bool => ! in_array($token, self::STOP_WORDS, true));

        return array_count_values($tokens);
    }

    /**
     * @param  array<string, int>  $query
     * @param  array<string, int>  $document
     * @param  array<string, int>  $frequency
     */
    private function cosine(array $query, array $document, array $frequency, int $corpusSize): float
    {
        if ($query === [] || $document === []) {
            return 0.0;
        }

        $queryVector = $this->weightedVector($query, $frequency, $corpusSize);
        $documentVector = $this->weightedVector($document, $frequency, $corpusSize);
        $dot = 0.0;

        foreach ($queryVector as $term => $weight) {
            $dot += $weight * ($documentVector[$term] ?? 0.0);
        }

        $queryNorm = sqrt(array_sum(array_map(fn (float $value): float => $value ** 2, $queryVector)));
        $documentNorm = sqrt(array_sum(array_map(fn (float $value): float => $value ** 2, $documentVector)));

        return $queryNorm === 0.0 || $documentNorm === 0.0 ? 0.0 : $dot / ($queryNorm * $documentNorm);
    }

    /**
     * @param  array<string, int>  $terms
     * @param  array<string, int>  $frequency
     * @return array<string, float>
     */
    private function weightedVector(array $terms, array $frequency, int $corpusSize): array
    {
        $vector = [];

        foreach ($terms as $term => $count) {
            $inverseDocumentFrequency = log(($corpusSize + 1) / (($frequency[$term] ?? 0) + 1)) + 1;
            $vector[$term] = $count * $inverseDocumentFrequency;
        }

        return $vector;
    }
}
