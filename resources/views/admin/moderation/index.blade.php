@extends('layouts.app')

@section('title', 'Moderation')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Moderation Queue</h1>
    <p class="mt-2 text-gray-500">Review and approve or reject listings submitted by providers.</p>
</div>

{{-- Queue Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $listings->total() }}</p>
            <p class="text-sm text-gray-500">Pending Review</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Listing::where('status', 'approved')->count() }}</p>
            <p class="text-sm text-gray-500">Approved</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-4">
        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center shrink-0">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ \App\Models\Listing::where('status', 'rejected')->count() }}</p>
            <p class="text-sm text-gray-500">Rejected</p>
        </div>
    </div>
</div>

{{-- Listing Cards --}}
<div class="space-y-5">
    @forelse($listings as $listing)
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            <div class="flex flex-col md:flex-row">
                {{-- Thumbnail --}}
                <div class="md:w-48 md:h-auto h-48 bg-gray-100 shrink-0 overflow-hidden">
                    @if($listing->images && $listing->images->count())
                        <img src="{{ $listing->images->first()->url }}" alt="" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                </div>

                {{-- Content --}}
                <div class="flex-1 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">{{ $listing->title }}</h2>
                            <div class="mt-1 flex flex-wrap gap-2 text-sm text-gray-500">
                                <span>{{ $listing->category->name }}</span>
                                <span class="text-gray-300">|</span>
                                <span>{{ $listing->city->name }}</span>
                                <span class="text-gray-300">|</span>
                                <span class="font-medium text-teal-600">${{ number_format($listing->price, 0) }}{{ $listing->pricing_model->value === 'hourly' ? '/hr' : '' }}</span>
                            </div>
                            <div class="mt-1 text-sm text-gray-400">
                                By <span class="text-gray-600 font-medium">{{ $listing->user->name }}</span> &middot; {{ $listing->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>

                    <p class="mt-3 text-sm text-gray-600 line-clamp-2">{{ Str::limit($listing->description, 200) }}</p>

                    {{-- Action Forms --}}
                    <div class="mt-5 pt-5 border-t border-gray-100 flex flex-col xl:flex-row gap-3">
                        {{-- Approve --}}
                        <form method="POST" action="{{ route('admin.moderation.approve', $listing) }}" class="flex items-center gap-2">
                            @csrf
                            <input type="text" name="note" placeholder="Note (optional)"
                                class="flex-1 min-w-0 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 transition shrink-0 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Approve
                            </button>
                        </form>

                        {{-- Reject --}}
                        <form method="POST" action="{{ route('admin.moderation.reject', $listing) }}" class="flex items-center gap-2">
                            @csrf
                            <input type="text" name="rejection_reason" placeholder="Reason (required)" required
                                class="flex-1 min-w-0 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 focus:outline-none transition">
                            <input type="text" name="note" placeholder="Note"
                                class="w-32 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 focus:outline-none transition">
                            <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shrink-0 shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-gray-200 p-16 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900">All caught up!</h3>
            <p class="mt-2 text-gray-500">No pending listings to review.</p>
        </div>
    @endforelse
</div>

@if($listings->hasPages())
<div class="mt-6">{{ $listings->links() }}</div>
@endif
@endsection
