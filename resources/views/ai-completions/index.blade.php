@extends('layouts.app')

@section('title', 'AI Completions')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">AI Completions</h1>
        <p class="text-gray-600 text-sm">{{ $completions->total() }} total completions</p>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">ID</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Purpose</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Model</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Duration</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Created</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($completions as $completion)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('ai-completions.show', $completion) }}" class="text-blue-600 hover:underline">
                                #{{ $completion->id }}
                            </a>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-800">
                                {{ $completion->purpose ?? 'general' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ Str::limit($completion->model, 25) }}
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            {{ number_format($completion->duration_ms / 1000, 1) }}s
                        </td>
                        <td class="px-4 py-3">
                            @if($completion->success)
                                <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">OK</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded bg-red-100 text-red-800">Error</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">
                            {{ $completion->created_at->format('M j, H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                            No AI completions yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $completions->links() }}
    </div>
@endsection
