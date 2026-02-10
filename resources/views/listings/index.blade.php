@extends('layouts.app')

@section('title', 'Browse Listings')

@section('content')
{{-- Page Header --}}
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900">Browse Listings</h1>
    <p class="mt-2 text-gray-600">Discover services and offerings from trusted providers</p>
</div>

{{-- Search & Filters --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
    <form method="GET" action="{{ route('listings.index') }}">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Keyword</label>
                <div class="relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Search listings..."
                        class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Category</label>
                <select name="category"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                    style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                    <option value="">All categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Location</label>
                <select name="city"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                    style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                    <option value="">All areas</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" @selected(request('city') == $city->id)>{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-5 pt-5 border-t border-gray-100 flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Min price</label>
                <input type="number" name="price_min" value="{{ request('price_min') }}" step="0.01" min="0" placeholder="$0"
                    class="w-32 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Max price</label>
                <input type="number" name="price_max" value="{{ request('price_max') }}" step="0.01" min="0" placeholder="Any"
                    class="w-32 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Sort by</label>
                <select name="sort"
                    class="w-48 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 bg-white focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition appearance-none"
                    style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 20 20%22><path stroke=%22%236b7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6 8 4 4 4-4%22/></svg>'); background-position: right 0.75rem center; background-repeat: no-repeat; background-size: 1.25em 1.25em; padding-right: 2.5rem;">
                    <option value="newest" @selected(request('sort') == 'newest')>Newest first</option>
                    <option value="price_asc" @selected(request('sort') == 'price_asc')>Price: Low to High</option>
                    <option value="price_desc" @selected(request('sort') == 'price_desc')>Price: High to Low</option>
                </select>
            </div>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Search
            </button>
            @if(request()->hasAny(['keyword','category','city','suburb','price_min','price_max','sort']))
                <a href="{{ route('listings.index') }}" class="px-4 py-2.5 text-sm font-medium text-gray-500 hover:text-gray-900 transition">Clear all</a>
            @endif
        </div>
    </form>
</div>

{{-- Category Quick Links --}}
@if($categories->isNotEmpty() && !request()->hasAny(['keyword','category','city','suburb','price_min','price_max']))
<div class="mb-8">
    <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Browse by category</h2>
    <div class="flex flex-wrap gap-2">
        @foreach($categories as $cat)
            <a href="{{ route('listings.index', ['category' => $cat->id]) }}"
               class="px-4 py-2 bg-white border border-gray-200 rounded-full text-sm font-medium text-gray-700 hover:border-teal-400 hover:text-teal-700 hover:bg-teal-50 transition">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>
</div>
@endif

{{-- Results Header --}}
<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-600">
        @if(request()->hasAny(['keyword','category','city','suburb','price_min','price_max']))
            <span class="font-semibold text-gray-900">{{ $listings->total() }}</span> result{{ $listings->total() !== 1 ? 's' : '' }} found
        @else
            Showing all <span class="font-semibold text-gray-900">{{ $listings->total() }}</span> listings
        @endif
    </p>
</div>

{{-- Listing Grid --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($listings as $listing)
        <a href="{{ route('listings.show', $listing) }}" class="group bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg hover:border-teal-200 transition-all duration-200">
            <div class="aspect-[4/3] bg-gray-100 overflow-hidden relative">
                @if($listing->images && $listing->images->count())
                    <img src="{{ $listing->images->first()->url }}" alt="{{ $listing->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
                <div class="absolute top-3 left-3">
                    <span class="inline-block px-2.5 py-1 bg-white/90 backdrop-blur-sm rounded-lg text-xs font-semibold text-teal-700">{{ $listing->category->name }}</span>
                </div>
            </div>
            <div class="p-5">
                <h3 class="font-semibold text-gray-900 group-hover:text-teal-600 transition line-clamp-2 leading-snug">{{ $listing->title }}</h3>
                <p class="mt-2 text-sm text-gray-500 line-clamp-2">{{ Str::limit($listing->description, 80) }}</p>
                <div class="mt-4 flex items-center justify-between">
                    <span class="text-lg font-bold text-teal-600">${{ number_format($listing->price, 0) }}<span class="text-sm font-normal text-gray-500">{{ $listing->pricing_model->value === 'hourly' ? '/hr' : '' }}</span></span>
                    <span class="flex items-center gap-1 text-xs text-gray-500">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $listing->city->name }}
                    </span>
                </div>
            </div>
        </a>
    @empty
        <div class="col-span-full bg-white rounded-xl border border-gray-200 p-16 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <h3 class="text-lg font-semibold text-gray-900">No listings found</h3>
            <p class="mt-2 text-gray-500">Try adjusting your search filters or browse all listings.</p>
            <a href="{{ route('listings.index') }}" class="mt-4 inline-block px-5 py-2.5 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition text-sm">Clear Filters</a>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
@if($listings->hasPages())
<div class="mt-8">{{ $listings->links() }}</div>
@endif
@endsection
