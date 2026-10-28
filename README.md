# Cite RAG Desk

Cite RAG Desk is a small, working retrieval-augmented generation (RAG) desk for a fictional last-mile delivery operation. Ask about dispatch, delivery exceptions, time windows, or driver handoffs; the app retrieves the best handbook passages, answers from that evidence, and shows ranked citations alongside the response.

The retrieval layer is intentionally transparent: Laravel stores document chunks in SQLite and ranks them with pure-PHP TF-IDF cosine similarity. There is no vector database, Redis, login, or external dependency required to try the demo.

## How the AI flow works

```mermaid
flowchart LR
    A[Question] --> B[TF-IDF Retriever]
    K[(Documents and chunks)] --> B
    B --> C{Best score ≥ 0.08?}
    C -- No --> D[Abstain: I don't know]
    C -- Yes --> E[LlmClient interface]
    E --> F{Gemini API key?}
    F -- Yes --> G[Gemini 2.0 Flash]
    F -- No --> H[Extractive FakeLlmClient]
    G --> I[Answer]
    H --> I
    D --> J[Persist Ask + show ranked citations]
    I --> J
    B --> J
```

Each indexed passage is approximately 400 characters with a 40-character overlap. Retrieval builds TF-IDF vectors over chunk text plus its document title, computes cosine similarity, and returns up to four passages with scores. A best score below **0.08** triggers a deterministic abstention while still surfacing the weak matches. That threshold is deliberately visible in `App\Services\Knowledge\AskService` so it can be tuned against a larger evaluation set.

`App\Services\Llm\LlmClient` keeps generation swappable. With no API key, an extractive fallback quotes retrieved passages and names their document titles. When Gemini is enabled, the same bounded context is sent to `gemini-2.0-flash` with a 12-second HTTP timeout. A provider error falls back to the extractive answer instead of surfacing as an unhandled server error. Retrieval-only abstentions do not call the model.

## Run locally

Requirements: PHP 8.3+, Composer, Node.js, and pnpm or npm. SQLite is the default database.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan knowledge:ingest
pnpm install
pnpm dev
```

In a second terminal, serve the Laravel app:

```bash
php artisan serve
```

Open <http://127.0.0.1:8000>. The seed command adds eight English documents from the fictional operations handbook. There are no demo credentials because the desk is public and has no login. You can safely run `php artisan knowledge:ingest` again at any time; it rebuilds the chunk index from the current documents.

To produce static frontend assets instead of running the dev server:

```bash
pnpm build
```

## Optional Gemini

The app works without an API key. To use Gemini, set these values in `.env` and restart Laravel:

```dotenv
GEMINI_API_KEY=your-google-ai-studio-key
GEMINI_MODEL=gemini-2.0-flash
```

The key is read only by the server-side `GeminiLlmClient`. Without it, Laravel binds `FakeLlmClient`, which returns retrieved excerpts with their document titles as citations.

## Tests

Run the full PHP suite with:

```bash
php artisan test
```

The Pest feature tests verify that:

1. TF-IDF puts an obviously relevant document ahead of an unrelated one.
2. The question flow binds a fake LLM and carries the cited document title into the answer and citation list.
3. A low-scoring question takes the “I don't know” path while preserving weak matches.
4. `knowledge:ingest` creates ordered chunks from a document.
5. The public desk renders with the expected empty-state and fallback-mode data.

The deterministic fake means those checks run without network access or an API key. To run Laravel formatting and static analysis as configured in Composer, use `composer lint:check` and `composer types:check`.

## Stack

- Laravel 13 and PHP 8.3+
- Vue 3, Inertia, Tailwind CSS
- SQLite, Eloquent, Pest
- Pure-PHP TF-IDF cosine retrieval
- Optional Gemini 2.0 Flash behind `LlmClient`
