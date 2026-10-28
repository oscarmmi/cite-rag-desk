<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

type Source = {
    title: string;
    body: string;
    score: number;
    position: number;
};

type AnswerResult = {
    question: string;
    answer: string;
    confidence: number;
    sources: Source[];
};

defineProps<{
    documentCount: number;
    chunkCount: number;
    llmMode: string;
    result: AnswerResult | null;
}>();

const form = useForm({ question: '' });

const examples = [
    'What should I do after a failed delivery?',
    'How are delivery time windows handled?',
    'What happens during a driver handoff?',
];

function ask(question = form.question) {
    form.question = question;
    form.post('/ask', { preserveScroll: true });
}

function scoreLabel(score: number): string {
    return `${Math.round(score * 100)}% match`;
}
</script>

<template>
    <Head title="Cite RAG Desk">
        <meta
            name="description"
            content="Ask questions about a last-mile operations handbook and inspect the evidence behind each answer."
        />
    </Head>

    <div class="min-h-screen bg-[#f5f6f8] text-slate-900">
        <header class="border-b border-slate-200/80 bg-white">
            <div
                class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8"
            >
                <a
                    href="/"
                    class="flex items-center gap-3"
                    aria-label="Cite RAG Desk home"
                >
                    <span
                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-sm shadow-indigo-200"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            class="h-5 w-5"
                            aria-hidden="true"
                        >
                            <path
                                d="M5 5.75A2.75 2.75 0 0 1 7.75 3H19v15H7.75A2.75 2.75 0 0 0 5 20.75v-15Z"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M5 6v14.75A2.25 2.25 0 0 1 7.25 18.5H19M9 7.5h6M9 11h6"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-sm font-semibold tracking-tight"
                            >Cite RAG Desk</span
                        >
                        <span class="block text-xs text-slate-500"
                            >Operations knowledge, with receipts</span
                        >
                    </span>
                </a>
                <div
                    class="hidden items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-800 sm:flex"
                >
                    <span
                        class="h-1.5 w-1.5 rounded-full bg-emerald-500"
                    ></span>
                    Knowledge base ready
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-5 pt-10 pb-16 sm:px-8 sm:pt-14">
            <section class="mx-auto max-w-3xl text-center">
                <p
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1.5 text-xs font-semibold tracking-[0.13em] text-indigo-700 uppercase"
                >
                    <svg
                        viewBox="0 0 20 20"
                        fill="currentColor"
                        class="h-3.5 w-3.5"
                        aria-hidden="true"
                    >
                        <path
                            d="M10 1.667 12.575 7.1l5.925.85-4.25 4.175 1 5.9L10 15.242l-5.25 2.783 1-5.9L1.5 7.95l5.925-.85L10 1.667Z"
                        />
                    </svg>
                    Grounded answers, traceable sources
                </p>
                <h1
                    class="text-4xl font-semibold tracking-[-0.045em] text-slate-950 sm:text-5xl"
                >
                    Ask the handbook.
                    <span class="text-indigo-600">See the evidence.</span>
                </h1>
                <p
                    class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg"
                >
                    Explore a fictional last-mile operations playbook. Every
                    answer starts with the most relevant passages, and every
                    citation links back to its source.
                </p>
            </section>

            <section
                class="mx-auto mt-10 max-w-4xl rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_12px_40px_-28px_rgba(15,23,42,0.28)] sm:p-6"
            >
                <form @submit.prevent="ask()">
                    <label
                        for="question"
                        class="mb-3 block text-sm font-semibold text-slate-800"
                        >What would you like to know?</label
                    >
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <div class="relative flex-1">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                class="pointer-events-none absolute top-1/2 left-4 h-5 w-5 -translate-y-1/2 text-slate-400"
                                aria-hidden="true"
                            >
                                <circle
                                    cx="10.8"
                                    cy="10.8"
                                    r="6.3"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />
                                <path
                                    d="m15.5 15.5 4 4"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                />
                            </svg>
                            <input
                                id="question"
                                v-model="form.question"
                                type="text"
                                maxlength="1000"
                                placeholder="e.g. What should I do after a failed delivery?"
                                class="w-full rounded-xl border border-slate-300 bg-white py-3.5 pr-4 pl-12 text-sm text-slate-900 transition outline-none placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100"
                                :aria-invalid="Boolean(form.errors.question)"
                                aria-describedby="question-hint question-error"
                            />
                        </div>
                        <button
                            type="submit"
                            :disabled="
                                form.processing ||
                                form.question.trim().length < 5
                            "
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            <svg
                                v-if="!form.processing"
                                viewBox="0 0 20 20"
                                fill="none"
                                class="h-4 w-4"
                                aria-hidden="true"
                            >
                                <path
                                    d="M3.333 10h13.334M10 3.333 16.667 10 10 16.667"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <span
                                v-if="form.processing"
                                class="h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"
                            ></span>
                            {{
                                form.processing ? 'Searching…' : 'Ask the desk'
                            }}
                        </button>
                    </div>
                    <p id="question-hint" class="mt-2.5 text-xs text-slate-500">
                        Ask a specific question about dispatch, delivery, or
                        driver procedures.
                    </p>
                    <p
                        v-if="form.errors.question"
                        id="question-error"
                        class="mt-2 text-sm text-rose-600"
                        role="alert"
                    >
                        {{ form.errors.question }}
                    </p>
                </form>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <p class="mb-2.5 text-xs font-medium text-slate-500">
                        Try an example
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="example in examples"
                            :key="example"
                            type="button"
                            class="rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-left text-xs text-slate-600 transition hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-700"
                            @click="ask(example)"
                        >
                            {{ example }}
                        </button>
                    </div>
                </div>
            </section>

            <section
                v-if="result"
                class="mx-auto mt-8 max-w-4xl"
                aria-live="polite"
            >
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-4"
                    >
                        <div>
                            <p
                                class="text-xs font-semibold tracking-[0.12em] text-indigo-600 uppercase"
                            >
                                Answer
                            </p>
                            <h2
                                class="mt-2 text-lg leading-7 font-semibold text-slate-950"
                            >
                                {{ result.question }}
                            </h2>
                        </div>
                        <span
                            class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600"
                        >
                            Best match
                            {{ Math.round(result.confidence * 100) }}%
                        </span>
                    </div>
                    <div
                        class="mt-5 rounded-xl border border-indigo-100 bg-indigo-50/60 p-5"
                    >
                        <div
                            class="mb-2 flex items-center gap-2 text-xs font-semibold tracking-[0.1em] text-indigo-700 uppercase"
                        >
                            <span
                                class="flex h-6 w-6 items-center justify-center rounded-lg bg-white text-indigo-600 shadow-sm"
                            >
                                <svg
                                    viewBox="0 0 20 20"
                                    fill="none"
                                    class="h-3.5 w-3.5"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M10 2.5v2.083M10 15.417V17.5M17.5 10h-2.083M4.583 10H2.5M15.303 4.697l-1.473 1.473M6.17 13.83l-1.473 1.473m10.606 0L13.83 13.83M6.17 6.17 4.697 4.697M12.5 10a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </span>
                            Grounded response
                        </div>
                        <p
                            class="text-sm leading-7 whitespace-pre-line text-slate-800"
                        >
                            {{ result.answer }}
                        </p>
                    </div>

                    <div class="mt-7">
                        <div
                            class="mb-3 flex items-center justify-between gap-3"
                        >
                            <h3 class="text-sm font-semibold text-slate-900">
                                Retrieved evidence
                            </h3>
                            <span class="text-xs text-slate-500"
                                >{{ result.sources.length }} passages · ranked
                                by TF-IDF cosine</span
                            >
                        </div>
                        <div v-if="result.sources.length" class="grid gap-3">
                            <article
                                v-for="(source, index) in result.sources"
                                :key="`${source.title}-${source.position}`"
                                class="rounded-xl border border-slate-200 p-4"
                            >
                                <div
                                    class="flex flex-wrap items-center justify-between gap-2"
                                >
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-slate-100 text-xs font-semibold text-slate-600"
                                            >{{
                                                String(index + 1).padStart(
                                                    2,
                                                    '0',
                                                )
                                            }}</span
                                        >
                                        <h4
                                            class="text-sm font-semibold text-slate-900"
                                        >
                                            {{ source.title }}
                                        </h4>
                                    </div>
                                    <span
                                        class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700"
                                        >{{ scoreLabel(source.score) }}</span
                                    >
                                </div>
                                <p
                                    class="mt-3 pl-9 text-sm leading-6 text-slate-600"
                                >
                                    {{ source.body }}
                                </p>
                            </article>
                        </div>
                        <p
                            v-else
                            class="rounded-xl border border-dashed border-slate-300 px-4 py-6 text-center text-sm text-slate-500"
                        >
                            No knowledge chunks are indexed yet.
                        </p>
                    </div>
                </div>
            </section>

            <section
                v-else
                class="mx-auto mt-8 max-w-4xl rounded-2xl border border-dashed border-slate-300 bg-white/60 px-6 py-9 text-center"
            >
                <div
                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-500"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        class="h-6 w-6"
                        aria-hidden="true"
                    >
                        <path
                            d="M7 3.75h7.25L19 8.5v11.75H7a2 2 0 0 1-2-2v-12.5a2 2 0 0 1 2-2Z"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linejoin="round"
                        />
                        <path
                            d="M14 4v5h5M9 13h6M9 16h6"
                            stroke="currentColor"
                            stroke-width="1.5"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>
                <h2 class="mt-4 text-sm font-semibold text-slate-900">
                    Your answer and sources will appear here
                </h2>
                <p class="mt-1.5 text-sm text-slate-500">
                    Start with one of the examples above, or ask your own
                    question.
                </p>
            </section>

            <footer
                class="mx-auto mt-8 flex max-w-4xl flex-col justify-between gap-3 border-t border-slate-200 pt-5 text-xs text-slate-500 sm:flex-row sm:items-center"
            >
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <span
                        ><strong class="font-semibold text-slate-700">{{
                            documentCount
                        }}</strong>
                        source documents</span
                    >
                    <span
                        ><strong class="font-semibold text-slate-700">{{
                            chunkCount
                        }}</strong>
                        indexed chunks</span
                    >
                    <span class="inline-flex items-center gap-1.5"
                        ><span
                            class="h-1.5 w-1.5 rounded-full bg-indigo-500"
                        ></span
                        >{{ llmMode }}</span
                    >
                </div>
                <span>Fictional operations playbook · No account required</span>
            </footer>
        </main>
    </div>
</template>
