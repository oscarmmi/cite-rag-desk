<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('body');
            $table->string('source_label');
            $table->timestamps();
        });

        Schema::create('chunks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('document_id')->constrained()->cascadeOnDelete();
            $table->longText('body');
            $table->unsignedInteger('position');
            $table->timestamps();
            $table->unique(['document_id', 'position']);
        });

        Schema::create('asks', function (Blueprint $table): void {
            $table->id();
            $table->text('question');
            $table->longText('answer');
            $table->json('retrieved_chunk_ids');
            $table->float('confidence')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asks');
        Schema::dropIfExists('chunks');
        Schema::dropIfExists('documents');
    }
};
