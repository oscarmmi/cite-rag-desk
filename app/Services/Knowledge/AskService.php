<?php

namespace App\Services\Knowledge;

use App\Models\Ask;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\LlmClient;
use Illuminate\Support\Facades\Log;
use Throwable;

class AskService
{
    public const ABSTENTION_THRESHOLD = 0.08;

    public function __construct(
        private readonly Retriever $retriever,
        private readonly LlmClient $llm,
        private readonly FakeLlmClient $fallback,
    ) {}

    /** @return array{ask: Ask, answer: string, confidence: float, sources: array<int, array{title: string, body: string, score: float, position: int}>} */
    public function ask(string $question): array
    {
        $matches = $this->retriever->search($question);
        $confidence = $matches[0]['score'] ?? 0.0;
        $sources = array_map(fn (array $match): array => [
            'title' => $match['chunk']->document->title,
            'body' => $match['chunk']->body,
            'score' => $match['score'],
            'position' => $match['chunk']->position,
        ], $matches);

        if ($confidence < self::ABSTENTION_THRESHOLD) {
            $answer = "I don't know from the knowledge base.";
        } else {
            $llmSources = array_map(fn (array $source): array => [
                'title' => $source['title'],
                'body' => $source['body'],
            ], $sources);

            try {
                $answer = $this->llm->answer($question, $llmSources);
            } catch (Throwable $exception) {
                Log::warning('LLM answer failed; using the extractive fallback.', [
                    'exception' => $exception::class,
                    'message' => $exception->getMessage(),
                ]);
                $answer = $this->fallback->answer($question, $llmSources);
            }
        }

        $ask = Ask::query()->create([
            'question' => $question,
            'answer' => $answer,
            'retrieved_chunk_ids' => array_map(fn (array $match): int => $match['chunk']->id, $matches),
            'confidence' => $confidence,
        ]);

        return compact('ask', 'answer', 'confidence', 'sources');
    }
}
