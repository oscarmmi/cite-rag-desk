<?php

use App\Http\Controllers\AskController;
use App\Models\Chunk;
use App\Models\Document;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'documentCount' => Document::query()->count(),
        'chunkCount' => Chunk::query()->count(),
        'llmMode' => filled(config('services.gemini.key')) ? 'Gemini 2.0 Flash' : 'Extractive fallback',
        'result' => session('answer'),
    ]);
})->name('home');

Route::post('/ask', AskController::class)->name('ask');
