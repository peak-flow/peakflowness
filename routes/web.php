<?php

use App\Http\Controllers\AiCompletionController;
use App\Http\Controllers\InboxItemController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('projects', ProjectController::class);

Route::get('projects/{project}/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::get('projects/{project}/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
Route::put('projects/{project}/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::delete('projects/{project}/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

Route::get('ai-completions', [AiCompletionController::class, 'index'])->name('ai-completions.index');
Route::get('ai-completions/{aiCompletion}', [AiCompletionController::class, 'show'])->name('ai-completions.show');

Route::get('inbox', [InboxItemController::class, 'index'])->name('inbox.index');
Route::get('inbox/create', [InboxItemController::class, 'create'])->name('inbox.create');
Route::post('inbox', [InboxItemController::class, 'store'])->name('inbox.store');
Route::get('inbox/{inboxItem}/triage', [InboxItemController::class, 'triage'])->name('inbox.triage');
Route::post('inbox/{inboxItem}/retriage', [InboxItemController::class, 'retriage'])->name('inbox.retriage');
Route::post('inbox/{inboxItem}/process', [InboxItemController::class, 'process'])->name('inbox.process');
Route::post('inbox/{inboxItem}/archive', [InboxItemController::class, 'archive'])->name('inbox.archive');
