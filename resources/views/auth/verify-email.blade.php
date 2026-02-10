<x-guest-layout>
    <div class="text-center mb-6">
        <div class="w-16 h-16 mx-auto mb-4 bg-teal-100 rounded-full flex items-center justify-center">
            <svg class="w-8 h-8 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h1 class="text-2xl font-bold text-gray-900">Verify your email</h1>
        <p class="mt-2 text-sm text-gray-500 leading-relaxed">
            Thanks for signing up! Please verify your email by clicking the link we just sent you. If you didn't receive it, we'll gladly send another.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 rounded-lg bg-emerald-50 border border-emerald-200 p-4 text-center">
            <p class="text-sm font-medium text-emerald-800">A new verification link has been sent to your email address.</p>
        </div>
    @endif

    <div class="flex flex-col gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full justify-center">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2.5 text-sm font-medium text-gray-600 hover:text-gray-900 transition text-center">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
