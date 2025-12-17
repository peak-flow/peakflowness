@extends('layouts.app')

@section('title', 'Inbox')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Inbox</h1>
        <a href="{{ route('inbox.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            + Brain Dump
        </a>
    </div>

    @if($inboxItems->isEmpty())
        <div class="bg-white rounded shadow p-6 text-center">
            <p class="text-gray-500 mb-4">Your inbox is empty. Capture a thought!</p>
            <a href="{{ route('inbox.create') }}" class="text-blue-500 hover:text-blue-600">+ Add something</a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($inboxItems as $item)
                <div class="bg-white rounded shadow p-4">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <p class="text-gray-800">{{ Str::limit($item->content, 200) }}</p>
                            <p class="text-gray-400 text-sm mt-2">{{ $item->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex items-center gap-2 ml-4">
                            <a href="{{ route('inbox.triage', $item) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                Triage
                            </a>
                            <form action="{{ route('inbox.archive', $item) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-400 hover:text-gray-600 text-sm">Archive</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
