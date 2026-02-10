@extends('layouts.app')

@section('title', $listing->title)

@section('content')
{{-- Breadcrumb --}}
<nav class="mb-6 flex items-center gap-2 text-sm text-gray-500">
    <a href="{{ route('provider.listings.index') }}" class="hover:text-teal-600 transition">My Listings</a>
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-400 truncate max-w-xs">{{ $listing->title }}</span>
</nav>

<div class="max-w-4xl">
    {{-- Image Gallery --}}
    @if($listing->images && $listing->images->count())
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden mb-6">
            <div class="aspect-video bg-gray-100 overflow-hidden">
                <img src="{{ $listing->images->first()->url }}" alt="{{ $listing->title }}" class="w-full h-full object-cover" id="providerMainImage">
            </div>
            @if($listing->images->count() > 1)
                <div class="flex gap-2 p-3 bg-gray-50 overflow-x-auto">
                    @foreach($listing->images as $img)
                        <button type="button"
                            onclick="document.getElementById('providerMainImage').src='{{ $img->url }}'; document.querySelectorAll('.pthumb').forEach(b => b.classList.remove('ring-2','ring-teal-500')); this.classList.add('ring-2','ring-teal-500');"
                            class="pthumb flex-shrink-0 w-20 h-16 rounded-lg overflow-hidden border-2 border-transparent hover:border-teal-400 transition {{ $loop->first ? 'ring-2 ring-teal-500' : '' }}">
                            <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    {{-- Listing Info --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                <div class="mt-2 flex flex-wrap gap-3 text-sm text-gray-500">
                    <span>{{ $listing->category->name }}</span>
                    <span>{{ $listing->city->name }}{{ $listing->suburb ? ', ' . $listing->suburb->name : '' }}</span>
                    <span class="font-semibold text-teal-600">${{ number_format($listing->price, 0) }}{{ $listing->pricing_model->value === 'hourly' ? '/hr' : '' }}</span>
                </div>
            </div>
            @php
                $statusColors = [
                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'pending_approval' => 'bg-amber-50 text-amber-700 border-amber-200',
                    'rejected' => 'bg-red-50 text-red-700 border-red-200',
                    'suspended' => 'bg-gray-100 text-gray-600 border-gray-200',
                    'draft' => 'bg-gray-50 text-gray-600 border-gray-200',
                ];
            @endphp
            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold border {{ $statusColors[$listing->status->value] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                {{ $listing->status->label() }}
            </span>
        </div>

        @if($listing->status->value === 'rejected' && $listing->rejection_reason)
            <div class="mt-5 rounded-lg bg-red-50 border border-red-200 p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <div>
                    <h3 class="font-semibold text-red-800 text-sm">Rejection reason</h3>
                    <p class="text-red-700 mt-1 text-sm">{{ $listing->rejection_reason }}</p>
                </div>
            </div>
        @endif

        <div class="mt-6 pt-6 border-t border-gray-100">
            <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Description</h2>
            <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
                {!! nl2br(e($listing->description)) !!}
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap gap-3">
            <a href="{{ route('provider.listings.edit', $listing) }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Listing
            </a>
            @if($listing->status->value === 'draft')
                <form method="POST" action="{{ route('provider.listings.submit', $listing) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 text-white text-sm font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        Submit for Approval
                    </button>
                </form>
            @endif
            @if($listing->status->value === 'rejected')
                <form method="POST" action="{{ route('provider.listings.resubmit', $listing) }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 text-white text-sm font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Resubmit for Approval
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
