<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-[#0B1F3A] tracking-tight">Reset your password</h1>
        <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1.5 w-full {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500' : '' }}" type="email" name="email" :value="old('email')" required autofocus placeholder="admin@company.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center py-3">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-200 text-center">
            <a class="text-xs font-semibold text-[#0B1F3A] hover:text-[#D9480F] hover:underline rounded-md focus:outline-none transition" href="{{ route('login') }}">
                &larr; {{ __('Back to Log in') }}
            </a>
        </div>
    </form>
</x-guest-layout>
