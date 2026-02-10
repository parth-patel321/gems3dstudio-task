@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Welcome back, {{ auth()->user()->name }}!</h1>
    <p class="mt-2 text-gray-500">Here's an overview of your account activity.</p>
</div>

@php
    $user = auth()->user();
    $myListings = $user->listings;
    $totalListings = $myListings->count();
    $approvedListings = $myListings->where('status', \App\Enums\ListingStatus::Approved)->count();
    $pendingListings = $myListings->where('status', \App\Enums\ListingStatus::PendingApproval)->count();
    $draftListings = $myListings->where('status', \App\Enums\ListingStatus::Draft)->count();
@endphp

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $totalListings }}</p>
                <p class="text-xs text-gray-500">Total Listings</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $approvedListings }}</p>
                <p class="text-xs text-gray-500">Live</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingListings }}</p>
                <p class="text-xs text-gray-500">Pending</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900">{{ $draftListings }}</p>
                <p class="text-xs text-gray-500">Drafts</p>
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h2>
        <div class="space-y-3">
            <a href="{{ route('provider.listings.create') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-teal-200 transition">
                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">Post New Listing</p>
                    <p class="text-xs text-gray-500">Create and publish a new listing</p>
                </div>
            </a>
            <a href="{{ route('provider.listings.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-blue-200 transition">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">Manage Listings</p>
                    <p class="text-xs text-gray-500">View, edit, and track your listings</p>
                </div>
            </a>
            <a href="{{ route('listings.index') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition group">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-purple-200 transition">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">Browse Marketplace</p>
                    <p class="text-xs text-gray-500">Explore all available listings</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Recent Listings --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Recent Listings</h2>
        @if($myListings->count())
            <div class="space-y-3">
                @foreach($myListings->sortByDesc('created_at')->take(5) as $listing)
                    <a href="{{ route('provider.listings.show', $listing) }}" class="flex items-center justify-between p-3 rounded-lg hover:bg-gray-50 transition">
                        <div class="min-w-0">
                            <p class="font-medium text-gray-900 text-sm truncate">{{ $listing->title }}</p>
                            <p class="text-xs text-gray-500">{{ $listing->created_at->diffForHumans() }}</p>
                        </div>
                        @php
                            $badgeColors = [
                                'approved' => 'bg-emerald-50 text-emerald-700',
                                'pending_approval' => 'bg-amber-50 text-amber-700',
                                'rejected' => 'bg-red-50 text-red-700',
                                'suspended' => 'bg-gray-100 text-gray-600',
                                'draft' => 'bg-gray-50 text-gray-500',
                            ];
                        @endphp
                        <span class="shrink-0 ml-3 px-2 py-0.5 rounded text-xs font-semibold {{ $badgeColors[$listing->status->value] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ $listing->status->label() }}
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-sm text-gray-500">No listings yet. Create your first one!</p>
            </div>
        @endif
    </div>
</div>
@endsection
