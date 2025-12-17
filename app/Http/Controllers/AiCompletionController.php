<?php

namespace App\Http\Controllers;

use App\Models\AiCompletion;

class AiCompletionController extends Controller
{
    public function index()
    {
        $completions = AiCompletion::latest()->paginate(20);

        return view('ai-completions.index', compact('completions'));
    }

    public function show(AiCompletion $aiCompletion)
    {
        return view('ai-completions.show', compact('aiCompletion'));
    }
}
