<?php

namespace App\Services\Llm;

class FakeLlmClient implements LlmClient
{
    public function answer(string $question, array $sources): string
    {
        $citations = collect($sources)
            ->map(fn (array $source): string => sprintf('[%s] %s', $source['title'], trim($source['body'])))
            ->implode("\n\n");

        return "Based on the retrieved operating notes:\n\n{$citations}";
    }
}
