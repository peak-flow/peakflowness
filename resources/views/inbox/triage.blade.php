@extends('layouts.app')

@section('title', 'Triage Inbox Item')

@section('content')
    <div class="mb-6">
        <a href="{{ route('inbox.index') }}" class="text-gray-600 hover:text-gray-900">&larr; Back to Inbox</a>
    </div>

    <div class="max-w-3xl">
        <!-- Original content -->
        <div class="bg-white rounded shadow p-6 mb-6">
            <h2 class="text-sm font-medium text-gray-500 mb-2">Your input</h2>
            <p class="text-gray-800">{{ $inboxItem->content }}</p>
        </div>

        <!-- AI error state -->
        @if($aiError ?? false)
            <div class="bg-red-50 border border-red-200 rounded shadow p-6 mb-6">
                <div class="flex items-start gap-3">
                    <div class="text-red-500 text-xl">!</div>
                    <div class="flex-1">
                        <h2 class="text-lg font-bold text-red-800 mb-2">AI Unavailable</h2>
                        <p class="text-red-700 mb-4">{{ $aiError }}</p>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('inbox.triage', $inboxItem) }}" class="inline-block bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                                Retry
                            </a>
                            <span class="text-gray-400 text-sm">Fallback AI not configured</span>
                        </div>
                    </div>
                </div>
            </div>
        @elseif(session('error'))
            <div class="bg-red-50 border border-red-200 rounded shadow p-6 mb-6">
                <div class="flex items-start gap-3">
                    <div class="text-red-500 text-xl">!</div>
                    <div class="flex-1">
                        <p class="text-red-700">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- AI suggestions -->
        <div class="bg-white rounded shadow p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Where should this go?</h2>

            @if(isset($inboxItem->ai_suggestion['options']))
                <div class="space-y-4">
                    @foreach($inboxItem->ai_suggestion['options'] as $index => $option)
                        <div class="border border-gray-200 rounded p-4 hover:border-blue-300 transition-colors">
                            <form action="{{ route('inbox.process', $inboxItem) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="{{ $option['type'] }}">
                                <input type="hidden" name="option_index" value="{{ $index }}">

                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        @if($option['type'] === 'new_project')
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="px-2 py-0.5 text-xs rounded bg-green-100 text-green-700">New Project</span>
                                                <span class="font-medium text-gray-800">{{ $option['title'] }}</span>
                                            </div>
                                            @if(isset($option['description']))
                                                <p class="text-gray-600 text-sm">{{ $option['description'] }}</p>
                                            @endif
                                        @elseif($option['type'] === 'split_projects')
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="px-2 py-0.5 text-xs rounded bg-purple-100 text-purple-700">Split into Projects</span>
                                            </div>
                                            <ul class="text-gray-600 text-sm list-disc list-inside">
                                                @foreach($option['projects'] ?? [] as $project)
                                                    <li>{{ $project['title'] }}</li>
                                                @endforeach
                                            </ul>
                                        @elseif($option['type'] === 'task_for_project')
                                            <div class="flex items-center gap-2 mb-1">
                                                <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-700">Add to Project</span>
                                                <span class="font-medium text-gray-800">{{ $option['project_name'] }}</span>
                                            </div>
                                            <p class="text-gray-600 text-sm">Task: {{ $option['task_title'] }}</p>
                                        @endif

                                        @if(isset($option['reasoning']))
                                            <p class="text-gray-400 text-xs mt-2 italic">{{ $option['reasoning'] }}</p>
                                        @endif
                                    </div>

                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm ml-4">
                                        Choose
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @elseif(!($aiError ?? false))
                <p class="text-gray-500">No suggestions available.</p>
            @else
                <p class="text-gray-500">Start LM Studio and click Retry above to get AI suggestions.</p>
            @endif
        </div>

        <!-- Clarification form -->
        <div class="bg-gray-50 rounded shadow p-6" x-data="{ showForm: false }">
            <button @click="showForm = !showForm" class="text-gray-600 hover:text-gray-800 text-sm">
                None of these? Tell me where it should go...
            </button>

            <form x-show="showForm" x-cloak action="{{ route('inbox.retriage', $inboxItem) }}" method="POST" class="mt-4">
                @csrf
                <div class="mb-4">
                    <label for="clarification" class="block text-sm font-medium text-gray-700 mb-1">
                        Where should this go?
                    </label>
                    <textarea name="clarification" id="clarification" rows="3"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="This should be a task in the Website Redesign project..."></textarea>
                </div>
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded text-sm">
                    Re-analyze
                </button>
            </form>
        </div>
    </div>
@endsection
