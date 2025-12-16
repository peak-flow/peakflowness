@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Projects</h1>
        <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            New Project
        </a>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-500">Created</th>
                    <th class="px-6 py-3 text-right text-sm font-medium text-gray-500">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($projects as $project)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('projects.show', $project) }}" class="text-blue-600 hover:underline">
                                {{ $project->name }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded
                                {{ $project->status === 'active' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $project->status === 'archived' ? 'bg-gray-100 text-gray-800' : '' }}
                                {{ $project->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                            ">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $project->created_at->format('M j, Y') }}
                        </td>
                        <td class="px-6 py-4 text-right" x-data="{ open: false }">
                            <a href="{{ route('projects.edit', $project) }}" class="text-gray-600 hover:text-gray-900 mr-3">Edit</a>
                            <button @click="open = true" class="text-red-600 hover:text-red-800">Delete</button>

                            <!-- Delete Modal -->
                            <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center">
                                <div class="fixed inset-0 bg-black opacity-25" @click="open = false"></div>
                                <div class="bg-white rounded shadow-lg p-6 z-10 max-w-sm w-full mx-4">
                                    <h3 class="text-lg font-medium mb-4">Delete Project?</h3>
                                    <p class="text-gray-600 mb-6">This will permanently delete "{{ $project->name }}".</p>
                                    <div class="flex justify-end space-x-3">
                                        <button @click="open = false" class="px-4 py-2 text-gray-600 hover:text-gray-800">
                                            Cancel
                                        </button>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            No projects yet. <a href="{{ route('projects.create') }}" class="text-blue-600 hover:underline">Create one</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
