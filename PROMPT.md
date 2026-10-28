Build Cite RAG Desk in THIS folder: C:\xampp\htdocs\cite-rag-desk

A recruiter-ready RAG (retrieval-augmented generation) desk. Ask a question, retrieve the best knowledge chunks, answer with citations.

Laravel 13 + Vue 3 starter kit is already here. Reuse it. Do not create a second app inside NewPortfolio.

## Must satisfy

- Models: `Document` (title, slug, body, source_label), `Chunk` (document_id, body, position), `Ask` (question, answer, retrieved_chunk_ids json, confidence).
- Ingest: split each document into ~400 character chunks with 40-character overlap. Artisan `knowledge:ingest` rebuilds chunks from documents.
- Retrieve: pure-PHP TF-IDF cosine over chunks (no Redis, no vector DB). Return top 4 with scores.
- Answer: `App\Services\Llm\LlmClient` interface. `FakeLlmClient` in tests and when `GEMINI_API_KEY` is missing (must still cite retrieved document titles). Optional Gemini (`gemini-2.0-flash` or the project default) when the key is set. 12s timeout. Never an unhandled 500.
- If best retrieval score is below a documented threshold, answer "I don't know from the knowledge base." and still show the weak matches.
- Public UI (no login): question form, answer, citation cards (document title + snippet + score). Three example questions as buttons. Empty state.
- Seed 8 English documents about a fictional last-mile SOP (dispatch, failed delivery, time windows, driver handoff). No real company names.
- Pest: (1) retrieval ranks the obviously right document first, (2) citations include that title, (3) tests bind FakeLlm, (4) low-score question returns the I-don't-know path, (5) `knowledge:ingest` creates chunks.
- README in English with a mermaid architecture (Ask → Retriever → LLM → citations), how to run without an API key, how to enable Gemini, how tests prove RAG.

## GitHub

- git init -b main if needed
- git config user.name "Oscar Munoz"
- git config user.email "oscarxxi@gmail.com"
- Do not commit .env, vendor, node_modules
- Commit: feat: add citation RAG desk
- Public repo https://github.com/oscarmmi/cite-rag-desk and push main
- gh repo edit oscarmmi/cite-rag-desk --description "RAG desk: retrieve knowledge chunks and answer with citations (Laravel + Vue)." --add-topic laravel --add-topic vue --add-topic rag --add-topic ai --add-topic php
- Stop. Print the GitHub URL.

No Impeccable. No Redis. No file uploads in v1 (seeded documents only).
