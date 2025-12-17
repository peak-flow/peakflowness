<?php

use App\Http\Controllers\AiCompletionController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('projects', ProjectController::class);

Route::get('ai-completions', [AiCompletionController::class, 'index'])->name('ai-completions.index');
Route::get('ai-completions/{aiCompletion}', [AiCompletionController::class, 'show'])->name('ai-completions.show');
