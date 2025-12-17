@extends('layouts.app')

@section('title', 'AI Completion #' . $aiCompletion->id)

@section('content')
    <div class="mb-6">
        <a href="{{ route('ai-completions.index') }}" class="text-gray-600 hover:text-gray-900">&larr; Back to Completions</a>
    </div>

    <div class="bg-white rounded shadow p-6 max-w-4xl">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Completion #{{ $aiCompletion->id }}</h1>
                <div class="flex gap-2 mt-2">
                    <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-800">
                        {{ $aiCompletion->purpose ?? 'general' }}
                    </span>
                    @if($aiCompletion->success)
                        <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">OK</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Error</span>
                    @endif
                </div>
            </div>
            <div class="text-right text-sm text-gray-500">
                <div>{{ $aiCompletion->created_at->format('M j, Y H:i:s') }}</div>
                <div>{{ number_format($aiCompletion->duration_ms / 1000, 2) }}s</div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
            <div>
                <span class="text-gray-500">Provider:</span>
                <span class="font-medium">{{ $aiCompletion->provider }}</span>
            </div>
            <div>
                <span class="text-gray-500">Model:</span>
                <span class="font-medium">{{ $aiCompletion->model }}</span>
            </div>
            @if($aiCompletion->prompt_tokens)
            <div>
                <span class="text-gray-500">Prompt tokens:</span>
                <span class="font-medium">{{ $aiCompletion->prompt_tokens }}</span>
            </div>
            @endif
            @if($aiCompletion->completion_tokens)
            <div>
                <span class="text-gray-500">Completion tokens:</span>
                <span class="font-medium">{{ $aiCompletion->completion_tokens }}</span>
            </div>
            @endif
        </div>

        <div class="mb-6">
            <h2 class="text-sm font-medium text-gray-500 mb-2">System Prompt</h2>
            <pre class="bg-gray-50 p-4 rounded text-sm overflow-x-auto whitespace-pre-wrap">{{ $aiCompletion->system_prompt }}</pre>
        </div>

        <div class="mb-6">
            <h2 class="text-sm font-medium text-gray-500 mb-2">User Message</h2>
            <pre class="bg-blue-50 p-4 rounded text-sm overflow-x-auto whitespace-pre-wrap">{{ $aiCompletion->user_message }}</pre>
        </div>

        <div class="mb-6">
            <h2 class="text-sm font-medium text-gray-500 mb-2">Response</h2>
            <pre class="bg-green-50 p-4 rounded text-sm overflow-x-auto whitespace-pre-wrap">{{ $aiCompletion->response }}</pre>
        </div>

        @if($aiCompletion->error)
        <div>
            <h2 class="text-sm font-medium text-red-500 mb-2">Error</h2>
            <pre class="bg-red-50 p-4 rounded text-sm overflow-x-auto whitespace-pre-wrap">{{ $aiCompletion->error }}</pre>
        </div>
        @endif
    </div>
@endsection
