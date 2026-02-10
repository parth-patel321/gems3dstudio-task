@extends('layouts.app')

@section('title', 'Post New Listing')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Breadcrumb --}}
    <nav class="mb-6 flex items-center gap-2 text-sm text-gray-500">
        <a href="{{ route('provider.listings.index') }}" class="hover:text-teal-600 transition">My Listings</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">New Listing</span>
    </nav>

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Post a new listing</h1>
        <p class="mt-2 text-gray-500">Fill in the details below. Your listing will be reviewed before going live.</p>
    </div>

    <form method="POST" action="{{ route('provider.listings.store') }}" enctype="multipart/form-data">
        @csrf
        @include('provider.listings._form', ['listing' => null])

        <div class="mt-8 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Listing
            </button>
            <a href="{{ route('provider.listings.index') }}" class="px-6 py-3 text-gray-700 font-medium rounded-lg hover:bg-gray-100 transition">Cancel</a>
        </div>
    </form>
</div>
@endsection
