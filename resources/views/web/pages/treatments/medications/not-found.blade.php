@extends('web.layout.master')

@section('title', 'Medication View Not Found')

@section('css')
<link href="{{ asset('css/app.css') }}" rel="stylesheet">
@endsection

@section('content')
<div class="flex items-center justify-center bg-light-blue py-5">
    <div class="text-center text-gray-800 p-8 max-w-md mx-auto">
        <h1 class="text-6xl font-extrabold mb-4 text-gray-900">404</h1>
        <p class="text-xl mb-4 text-gray-700">The view for the medication "{{ $slug }}" could not be found.</p>
        <p class="mb-6 text-gray-600">It might have been removed, renamed, or is temporarily unavailable.</p>
        <a href="{{ route('web.index') }}" class="btn btn-primary">Return to Homepage</a>
    </div>
</div>
@endsection

@section('script')
<!-- Add any specific scripts if needed -->
@endsection
