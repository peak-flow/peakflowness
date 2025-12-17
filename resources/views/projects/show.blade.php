@extends('layouts.app')

@section('title', $project->name)

@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-gray-600 hover:text-gray-900">&larr; Back to Projects</a>
    </div>

    <div class="bg-white rounded shadow p-6 max-w-4xl">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $project->name }}</h1>
                <span class="inline-block mt-2 px-2 py-1 text-xs rounded
                    {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $project->status === 'archived' ? 'bg-gray-100 text-gray-800' : '' }}
                    {{ $project->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                ">
                    {{ ucfirst($project->status) }}
                </span>
            </div>
            <a href="{{ route('projects.edit', $project) }}" class="text-gray-600 hover:text-gray-900">Edit</a>
        </div>

        @if($project->description)
            <div class="mb-6">
                <h2 class="text-sm font-medium text-gray-500 mb-2">Description</h2>
                <p class="text-gray-700">{{ $project->description }}</p>
            </div>
        @endif

        <div class="text-sm text-gray-500">
            Created {{ $project->created_at->format('M j, Y') }}
        </div>
    </div>

    <!-- Tasks section -->
    <div class="bg-white rounded shadow p-6 max-w-4xl mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tasks</h2>
            <a href="{{ route('tasks.create', $project) }}" class="text-blue-500 hover:text-blue-600 text-sm">+ Add Task</a>
        </div>

        @if($project->rootTasks->isEmpty())
            <p class="text-gray-500 text-sm">No tasks yet. Add one to get started.</p>
        @else
            <div class="space-y-2">
                @foreach($project->rootTasks as $task)
                    <div class="border border-gray-200 rounded p-3" x-data="{ showDelete: false }">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-gray-800">{{ $task->title }}</span>
                                    <span class="px-2 py-0.5 text-xs rounded
                                        {{ $task->priority === 'low' ? 'bg-gray-100 text-gray-600' : '' }}
                                        {{ $task->priority === 'medium' ? 'bg-blue-100 text-blue-700' : '' }}
                                        {{ $task->priority === 'high' ? 'bg-orange-100 text-orange-700' : '' }}
                                        {{ $task->priority === 'urgent' ? 'bg-red-100 text-red-700' : '' }}
                                    ">{{ ucfirst($task->priority) }}</span>
                                    <span class="px-2 py-0.5 text-xs rounded
                                        {{ $task->status === 'pending' ? 'bg-gray-100 text-gray-600' : '' }}
                                        {{ $task->status === 'in_progress' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                        {{ $task->status === 'done' ? 'bg-green-100 text-green-700' : '' }}
                                    ">{{ str_replace('_', ' ', ucfirst($task->status)) }}</span>
                                </div>
                                @if($task->description)
                                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($task->description, 100) }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 text-sm">
                                <a href="{{ route('tasks.edit', [$project, $task]) }}" class="text-gray-500 hover:text-gray-700">Edit</a>
                                <button @click="showDelete = true" class="text-red-500 hover:text-red-700">Delete</button>
                            </div>
                        </div>

                        <!-- Delete confirmation -->
                        <div x-show="showDelete" x-cloak class="mt-3 p-3 bg-red-50 rounded border border-red-200">
                            <p class="text-sm text-red-800 mb-2">Delete this task?</p>
                            <div class="flex gap-2">
                                <form action="{{ route('tasks.destroy', [$project, $task]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white text-sm rounded hover:bg-red-600">Delete</button>
                                </form>
                                <button @click="showDelete = false" class="px-3 py-1 text-sm text-gray-600 hover:text-gray-800">Cancel</button>
                            </div>
                        </div>

                        <!-- Subtasks -->
                        @if($task->children->isNotEmpty())
                            <div class="mt-3 ml-4 space-y-2">
                                @foreach($task->children as $subtask)
                                    <div class="border-l-2 border-gray-200 pl-3 py-1">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm text-gray-700">{{ $subtask->title }}</span>
                                                <span class="px-1.5 py-0.5 text-xs rounded
                                                    {{ $subtask->status === 'pending' ? 'bg-gray-100 text-gray-600' : '' }}
                                                    {{ $subtask->status === 'in_progress' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                                    {{ $subtask->status === 'done' ? 'bg-green-100 text-green-700' : '' }}
                                                ">{{ str_replace('_', ' ', ucfirst($subtask->status)) }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-xs">
                                                <a href="{{ route('tasks.edit', [$project, $subtask]) }}" class="text-gray-400 hover:text-gray-600">Edit</a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
