<?php

namespace App\Console\Commands;

use App\Models\Chunk;
use App\Models\Document;
use App\Services\Knowledge\Chunker;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class IngestKnowledge extends Command
{
    protected $signature = 'knowledge:ingest';

    protected $description = 'Rebuild searchable knowledge chunks from all documents';

    public function handle(Chunker $chunker): int
    {
        $chunkCount = 0;

        DB::transaction(function () use ($chunker, &$chunkCount): void {
            Chunk::query()->delete();

            Document::query()->orderBy('id')->each(function (Document $document) use ($chunker, &$chunkCount): void {
                foreach ($chunker->split($document->body) as $position => $body) {
                    $document->chunks()->create([
                        'body' => $body,
                        'position' => $position,
                    ]);
                    $chunkCount++;
                }
            });
        });

        $this->info("Knowledge index rebuilt: {$chunkCount} chunks from ".Document::query()->count().' documents.');

        return self::SUCCESS;
    }
}
