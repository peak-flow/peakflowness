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

    <!-- Tasks section placeholder -->
    <div class="bg-white rounded shadow p-6 max-w-4xl mt-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Tasks</h2>
            {{-- <a href="#" class="text-blue-500 hover:text-blue-600 text-sm">Add Task</a> --}}
        </div>
        <p class="text-gray-500 text-sm">Tasks coming soon...</p>
    </div>
@endsection
