@extends('layouts.app')

@section('title', $listing->title)

@section('content')
{{-- Breadcrumb --}}
<nav class="mb-6 flex items-center gap-2 text-sm text-gray-500">
    <a href="{{ route('listings.index') }}" class="hover:text-teal-600 transition">Listings</a>
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <a href="{{ route('listings.index', ['category' => $listing->category_id]) }}" class="hover:text-teal-600 transition">{{ $listing->category->name }}</a>
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span class="text-gray-400 truncate max-w-xs">{{ $listing->title }}</span>
</nav>

<div class="lg:grid lg:grid-cols-3 lg:gap-8">
    {{-- Main Content --}}
    <div class="lg:col-span-2 space-y-6">
        {{-- Image Gallery --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
            @if($listing->images->count())
                <div class="aspect-video bg-gray-100 overflow-hidden">
                    <img src="{{ $listing->images->first()->url }}" alt="{{ $listing->title }}" class="w-full h-full object-cover" id="mainImage">
                </div>
                @if($listing->images->count() > 1)
                    <div class="flex gap-2 p-3 bg-gray-50 overflow-x-auto">
                        @foreach($listing->images as $img)
                            <button type="button"
                                onclick="document.getElementById('mainImage').src='{{ $img->url }}'; document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('ring-2','ring-teal-500')); this.classList.add('ring-2','ring-teal-500');"
                                class="thumb-btn flex-shrink-0 w-20 h-16 rounded-lg overflow-hidden border-2 border-transparent hover:border-teal-400 transition {{ $loop->first ? 'ring-2 ring-teal-500' : '' }}">
                                <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            @endif
        </div>

        {{-- Details --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="inline-block px-2.5 py-1 bg-teal-50 text-teal-700 rounded-lg text-xs font-semibold">{{ $listing->category->name }}</span>
                    <h1 class="mt-3 text-2xl font-bold text-gray-900">{{ $listing->title }}</h1>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap gap-4 text-sm text-gray-500">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                    {{ $listing->city->name }}{{ $listing->suburb ? ', ' . $listing->suburb->name : '' }}
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Posted {{ $listing->created_at->diffForHumans() }}
                </span>
            </div>
            <div class="mt-6 pt-6 border-t border-gray-100">
                <h2 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Description</h2>
                <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
                    {!! nl2br(e($listing->description)) !!}
                </div>
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="mt-6 lg:mt-0 space-y-6">
        {{-- Price Card --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6 sticky top-24">
            <div class="text-center pb-5 border-b border-gray-100">
                <p class="text-3xl font-bold text-gray-900">${{ number_format($listing->price, 0) }}<span class="text-base font-normal text-gray-500">{{ $listing->pricing_model->value === 'hourly' ? ' /hr' : '' }}</span></p>
                <p class="mt-1 text-sm text-gray-500">{{ $listing->pricing_model->label() }}</p>
            </div>

            <div class="py-5 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Listed by</h3>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-teal-100 text-teal-700 rounded-full flex items-center justify-center font-bold">
                        {{ strtoupper(substr($listing->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $listing->user->name }}</p>
                        <p class="text-xs text-gray-500">Contact via form below</p>
                    </div>
                </div>
            </div>

            {{-- Enquiry Form --}}
            @if(session('enquiry_success'))
                <div class="mt-5 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-center">
                    <svg class="w-8 h-8 mx-auto text-emerald-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-sm font-medium text-emerald-800">Your enquiry has been sent!</p>
                </div>
            @else
                <div class="mt-5">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">Send an enquiry</h3>
                    <form method="POST" action="{{ route('enquiries.store', $listing) }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="_enquiry_token" value="{{ $enquiryToken }}">
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Your email" required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition">
                        <textarea name="message" rows="3" placeholder="Write your message..." required
                            class="w-full px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm text-gray-900 placeholder-gray-400 focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 focus:outline-none transition resize-none">{{ old('message') }}</textarea>
                        <button type="submit" class="w-full py-2.5 bg-teal-600 text-white font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm text-sm">
                            Send Message
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
