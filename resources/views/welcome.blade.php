@extends('layouts.app')

@section('title', 'PeakFlowness')

@section('content')
    <div class="text-center py-12">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">PeakFlowness</h1>
        <p class="text-gray-600 mb-8">Get stuff done. Stay on track.</p>
        <a href="{{ route('projects.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded text-lg">
            View Projects
        </a>
    </div>
@endsection
