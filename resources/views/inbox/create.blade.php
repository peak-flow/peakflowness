@extends('layouts.app')

@section('title', 'Brain Dump')

@section('content')
    <div class="mb-6">
        <a href="{{ route('inbox.index') }}" class="text-gray-600 hover:text-gray-900">&larr; Back to Inbox</a>
    </div>

    <div class="bg-white rounded shadow p-6 max-w-2xl">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Brain Dump</h1>
        <p class="text-gray-500 mb-6">Capture whatever's on your mind. AI will help you figure out where it belongs.</p>

        <form action="{{ route('inbox.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">What's on your mind?</label>
                <textarea name="content" id="content" rows="6" autofocus
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500
                    @error('content') border-red-500 @enderror"
                    placeholder="I need to fix the login bug, also should probably update the docs...">{{ old('content') }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-3">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Capture & Triage
                </button>
                <a href="{{ route('inbox.index') }}" class="px-4 py-2 text-gray-600 hover:text-gray-900">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
