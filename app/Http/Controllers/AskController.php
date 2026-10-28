<?php

namespace App\Http\Controllers;

use App\Services\Knowledge\AskService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AskController extends Controller
{
    public function __invoke(Request $request, AskService $asks): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $result = $asks->ask($validated['question']);

        $request->session()->flash('answer', [
            'question' => $result['ask']->question,
            'answer' => $result['answer'],
            'confidence' => $result['confidence'],
            'sources' => $result['sources'],
        ]);

        return to_route('home');
    }
}
