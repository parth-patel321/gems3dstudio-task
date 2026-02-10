<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'ListingHub') }} - Find Services & Listings</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="font-sans antialiased bg-white">
    {{-- Navbar --}}
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-lg border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <a href="/" class="flex items-center gap-2">
                <div class="w-9 h-9 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <span class="text-lg font-bold text-gray-900">ListingHub</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Dashboard</a>
                    <a href="{{ route('listings.index') }}" class="px-5 py-2.5 bg-teal-600 text-white text-sm font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">Browse Listings</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">Log in</a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 bg-teal-600 text-white text-sm font-semibold rounded-lg hover:bg-teal-700 transition shadow-sm">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="pt-32 pb-20 bg-gradient-to-b from-teal-50 via-white to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-teal-100 text-teal-800 rounded-full text-sm font-medium mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Your local marketplace
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight">
                Find the right<br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-600">services & listings</span>
            </h1>
            <p class="mt-6 text-lg sm:text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Discover trusted providers, browse local services, and connect with the right people for your needs.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('listings.index') }}"
                   class="w-full sm:w-auto px-8 py-3.5 bg-teal-600 text-white text-base font-semibold rounded-xl hover:bg-teal-700 transition shadow-lg shadow-teal-600/25">
                    Browse Listings
                </a>
                @guest
                <a href="{{ route('register') }}"
                   class="w-full sm:w-auto px-8 py-3.5 bg-white text-gray-700 text-base font-semibold rounded-xl hover:bg-gray-50 transition border border-gray-300 shadow-sm">
                    Become a Provider
                </a>
                @endguest
            </div>
        </div>
    </section>

    {{-- Stats --}}
    <section class="py-12 border-y border-gray-100 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-3xl font-bold text-teal-600">500+</p>
                    <p class="mt-1 text-sm text-gray-600">Active Listings</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-teal-600">100+</p>
                    <p class="mt-1 text-sm text-gray-600">Providers</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-teal-600">20+</p>
                    <p class="mt-1 text-sm text-gray-600">Categories</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-teal-600">50+</p>
                    <p class="mt-1 text-sm text-gray-600">Locations</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900">How it works</h2>
                <p class="mt-3 text-gray-600 text-lg">Simple steps to find what you need</p>
            </div>
            <div class="grid md:grid-cols-3 gap-10">
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-teal-50 transition-colors">
                    <div class="w-16 h-16 mx-auto bg-teal-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Search & Filter</h3>
                    <p class="mt-3 text-gray-600 leading-relaxed">Browse listings by category, location, price range, and more to find exactly what you need.</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-teal-50 transition-colors">
                    <div class="w-16 h-16 mx-auto bg-teal-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">View Details</h3>
                    <p class="mt-3 text-gray-600 leading-relaxed">Check descriptions, pricing, photos, and provider information before making contact.</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-gray-50 hover:bg-teal-50 transition-colors">
                    <div class="w-16 h-16 mx-auto bg-teal-100 rounded-2xl flex items-center justify-center mb-5">
                        <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Get in Touch</h3>
                    <p class="mt-3 text-gray-600 leading-relaxed">Send an enquiry directly through our platform. Your email stays private and secure.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-gradient-to-br from-teal-600 to-emerald-700">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-bold text-white">Ready to list your services?</h2>
            <p class="mt-4 text-teal-100 text-lg">Join hundreds of providers and start reaching customers today.</p>
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                @guest
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 bg-white text-teal-700 text-base font-semibold rounded-xl hover:bg-teal-50 transition shadow-lg">
                    Create Free Account
                </a>
                @endguest
                <a href="{{ route('listings.index') }}" class="w-full sm:w-auto px-8 py-3.5 bg-teal-500 text-white text-base font-semibold rounded-xl hover:bg-teal-400 transition border border-teal-400">
                    Explore Listings
                </a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="py-8 bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <span class="text-sm font-semibold text-gray-400">ListingHub</span>
            </div>
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} ListingHub. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
