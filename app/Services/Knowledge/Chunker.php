<?php

namespace App\Services\Knowledge;

class Chunker
{
    /** @return list<string> */
    public function split(string $text, int $chunkSize = 400, int $overlap = 40): array
    {
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        $length = mb_strlen($text);

        if ($length === 0) {
            return [];
        }

        $chunks = [];
        $start = 0;

        while ($start < $length) {
            $window = mb_substr($text, $start, $chunkSize);
            $end = min($start + mb_strlen($window), $length);

            if ($end < $length && mb_strlen($window) === $chunkSize) {
                $lastSpace = mb_strrpos($window, ' ');

                if ($lastSpace !== false && $lastSpace > (int) ($chunkSize * 0.6)) {
                    $end = $start + $lastSpace;
                }
            }

            $chunk = trim(mb_substr($text, $start, $end - $start));

            if ($chunk !== '') {
                $chunks[] = $chunk;
            }

            if ($end >= $length) {
                break;
            }

            $start = max($start + 1, $end - $overlap);
        }

        return $chunks;
    }
}
