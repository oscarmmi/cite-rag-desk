<?php

namespace App\Services\Llm;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiLlmClient implements LlmClient
{
    public function __construct(private readonly string $apiKey, private readonly string $model) {}

    public function answer(string $question, array $sources): string
    {
        $context = collect($sources)
            ->map(fn (array $source): string => "Source: {$source['title']}\n{$source['body']}")
            ->implode("\n\n---\n\n");

        $response = Http::timeout(12)
            ->acceptJson()
            ->withHeaders(['x-goog-api-key' => $this->apiKey])
            ->post(sprintf(
                'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
                rawurlencode($this->model),
            ), [
                'systemInstruction' => [
                    'parts' => [[
                        'text' => 'Answer only from the supplied knowledge excerpts. Be concise, name the source title in your answer, and say you do not know when the excerpts do not contain the answer.',
                    ]],
                ],
                'contents' => [[
                    'role' => 'user',
                    'parts' => [[
                        'text' => "Knowledge excerpts:\n{$context}\n\nQuestion: {$question}",
                    ]],
                ]],
                'generationConfig' => ['temperature' => 0.2, 'maxOutputTokens' => 400],
            ])
            ->throw();

        $text = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Gemini returned an empty answer.');
        }

        return trim($text);
    }
}
