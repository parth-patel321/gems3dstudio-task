@extends('layouts.app')

@section('title', 'My Listings')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">My Listings</h1>
        <p class="mt-1 text-gray-500">Manage and track your listings</p>
    </div>
    <a href="{{ route('provider.listings.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm text-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Post New Listing
    </a>
</div>

{{-- Stats Cards --}}
@if($listings->total() > 0)
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    @php
        $allListings = auth()->user()->listings;
        $counts = [
            'total' => $allListings->count(),
            'approved' => $allListings->where('status', \App\Enums\ListingStatus::Approved)->count(),
            'pending' => $allListings->where('status', \App\Enums\ListingStatus::PendingApproval)->count(),
            'draft' => $allListings->where('status', \App\Enums\ListingStatus::Draft)->count(),
        ];
    @endphp
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-2xl font-bold text-gray-900">{{ $counts['total'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Total</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-2xl font-bold text-emerald-600">{{ $counts['approved'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Approved</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-2xl font-bold text-amber-600">{{ $counts['pending'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Pending</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-2xl font-bold text-gray-500">{{ $counts['draft'] }}</p>
        <p class="text-sm text-gray-500 mt-1">Draft</p>
    </div>
</div>
@endif

{{-- Listing Items --}}
<div class="space-y-4">
    @forelse($listings as $listing)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition-shadow">
            <div class="flex flex-col sm:flex-row">
                {{-- Thumbnail --}}
                <div class="sm:w-40 sm:h-32 h-48 bg-gray-100 shrink-0 overflow-hidden">
                    @if($listing->images && $listing->images->count())
                        <img src="{{ $listing->images->first()->url }}" alt="" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            <a href="{{ route('provider.listings.show', $listing) }}" class="font-semibold text-gray-900 hover:text-teal-600 transition text-lg truncate">{{ $listing->title }}</a>
                            @php
                                $statusColors = [
                                    'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'pending_approval' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                    'suspended' => 'bg-gray-100 text-gray-600 border-gray-200',
                                    'draft' => 'bg-gray-50 text-gray-600 border-gray-200',
                                ];
                            @endphp
                            <span class="shrink-0 inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold border {{ $statusColors[$listing->status->value] ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                {{ $listing->status->label() }}
                            </span>
                        </div>
                        <div class="flex flex-wrap gap-3 text-sm text-gray-500">
                            <span>{{ $listing->category->name }}</span>
                            <span>{{ $listing->city->name }}</span>
                            <span class="font-medium text-teal-600">${{ number_format($listing->price, 0) }}{{ $listing->pricing_model->value === 'hourly' ? '/hr' : '' }}</span>
                        </div>
                        @if($listing->status->value === 'rejected' && $listing->rejection_reason)
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ Str::limit($listing->rejection_reason, 80) }}
                            </p>
                        @endif
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('provider.listings.edit', $listing) }}" class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">Edit</a>
                        <a href="{{ route('provider.listings.show', $listing) }}" class="px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-lg hover:bg-teal-700 transition">View</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-gray-200 p-16 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            <h3 class="text-lg font-semibold text-gray-900">No listings yet</h3>
            <p class="mt-2 text-gray-500">Get started by creating your first listing.</p>
            <a href="{{ route('provider.listings.create') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Post your first listing
            </a>
        </div>
    @endforelse
</div>

@if($listings->hasPages())
<div class="mt-6">{{ $listings->links() }}</div>
@endif
@endsection
