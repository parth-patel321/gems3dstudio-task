@extends('layouts.app')

@section('title', 'Edit Listing')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Breadcrumb --}}
    <nav class="mb-6 flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('provider.listings.index') }}" class="hover:text-teal-600 transition">My Listings</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('provider.listings.show', $listing) }}" class="hover:text-teal-600 transition truncate max-w-xs">{{ $listing->title }}</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">Edit</span>
    </nav>

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Edit listing</h1>
        <p class="mt-2 text-gray-500">Update the details of your listing below.</p>
    </div>

    <form method="POST" action="{{ route('provider.listings.update', $listing) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('provider.listings._form', ['listing' => $listing])

        <div class="mt-8 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">
                Save Changes
            </button>
            <a href="{{ route('provider.listings.show', $listing) }}" class="px-6 py-3 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
