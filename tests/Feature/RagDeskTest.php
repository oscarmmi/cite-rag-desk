<?php

use App\Models\Chunk;
use App\Models\Document;
use App\Services\Knowledge\Retriever;
use App\Services\Llm\FakeLlmClient;
use App\Services\Llm\LlmClient;

beforeEach(function () {
    config(['services.gemini.key' => null]);
});

function makeKnowledgeChunk(string $title, string $slug, string $body): Chunk
{
    $document = Document::query()->create([
        'title' => $title,
        'slug' => $slug,
        'body' => $body,
        'source_label' => 'Test handbook',
    ]);

    return $document->chunks()->create(['body' => $body, 'position' => 0]);
}

it('ranks the obviously relevant document first with pure PHP retrieval', function () {
    makeKnowledgeChunk(
        'Failed delivery and retry procedure',
        'failed-delivery',
        'When a delivery fails, choose the no answer, unsafe access, address issue, or declined reason. Record a note, contact the recipient once, and ask dispatch to schedule a retry.',
    );
    makeKnowledgeChunk(
        'Driver handoff at the depot',
        'driver-handoff',
        'At shift handoff, both drivers count undelivered parcels and compare them with the manifest before custody changes.',
    );

    $results = app(Retriever::class)->search('What should I do after a failed delivery?');

    expect($results)->toHaveCount(2)
        ->and($results[0]['chunk']->document->title)->toBe('Failed delivery and retry procedure')
        ->and($results[0]['score'])->toBeGreaterThan($results[1]['score']);
});

it('uses the bound fake client and includes the cited document title in its answer', function () {
    $this->app->instance(LlmClient::class, new FakeLlmClient);
    makeKnowledgeChunk(
        'Failed delivery and retry procedure',
        'failed-delivery',
        'For a failed delivery, record the exception, contact the recipient once, and ask dispatch to schedule the retry.',
    );

    expect(app(LlmClient::class))->toBeInstanceOf(FakeLlmClient::class);

    $this->post('/ask', ['question' => 'What happens after a failed delivery?'])
        ->assertRedirect(route('home'));

    $result = session('answer');
    expect($result['answer'])->toContain('Failed delivery and retry procedure')
        ->and($result['sources'][0]['title'])->toBe('Failed delivery and retry procedure');
});

it('abstains below the documented score threshold while retaining weak matches', function () {
    makeKnowledgeChunk(
        'Driver handoff at the depot',
        'driver-handoff',
        'At shift handoff, both drivers count undelivered parcels and compare them with the manifest.',
    );

    $this->post('/ask', ['question' => 'Explain moonlit orchards and violin strings'])
        ->assertRedirect(route('home'));

    $result = session('answer');
    expect($result['answer'])->toBe("I don't know from the knowledge base.")
        ->and($result['confidence'])->toBeLessThan(0.08)
        ->and($result['sources'])->not->toBeEmpty();
});

it('falls back to cited excerpts when the configured LLM client fails', function () {
    $this->app->instance(LlmClient::class, new class implements LlmClient
    {
        public function answer(string $question, array $sources): string
        {
            throw new RuntimeException('Provider unavailable');
        }
    });
    makeKnowledgeChunk(
        'Driver handoff at the depot',
        'driver-handoff',
        'At shift handoff, both drivers count undelivered parcels and compare them with the manifest.',
    );

    $this->post('/ask', ['question' => 'How does the driver handoff work?'])
        ->assertRedirect(route('home'));

    expect(session('answer.answer'))->toContain('Driver handoff at the depot');
});

it('rebuilds indexed chunks from documents with the knowledge ingest command', function () {
    $body = str_repeat('The driver confirms parcel handoff against the route manifest. ', 24);
    Document::query()->create([
        'title' => 'Driver handoff',
        'slug' => 'driver-handoff',
        'body' => $body,
        'source_label' => 'Test handbook',
    ]);

    $this->artisan('knowledge:ingest')->assertSuccessful();

    expect(Chunk::query()->count())->toBeGreaterThan(1)
        ->and(Chunk::query()->orderBy('position')->first()->position)->toBe(0)
        ->and(Chunk::query()->orderByDesc('position')->first()->position)->toBeGreaterThan(0);
});

it('seeds the eight-document fictional operations handbook', function () {
    $this->seed();

    expect(Document::query()->count())->toBe(8)
        ->and(Chunk::query()->count())->toBeGreaterThanOrEqual(8);
});

it('renders the public desk and communicates its empty state data', function () {
    $this->withoutVite()->get(route('home'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Welcome')
            ->where('documentCount', 0)
            ->where('chunkCount', 0)
            ->where('llmMode', 'Extractive fallback')
            ->where('result', null));
});
