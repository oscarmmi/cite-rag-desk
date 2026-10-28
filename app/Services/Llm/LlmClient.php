<?php

namespace App\Services\Llm;

interface LlmClient
{
    /** @param array<int, array{title: string, body: string}> $sources */
    public function answer(string $question, array $sources): string;
}
