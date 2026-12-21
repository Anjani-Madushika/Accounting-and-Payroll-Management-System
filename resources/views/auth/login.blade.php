<x-guest-layout>
    <div class="mb-5">
        <h1 class="text-xl font-bold text-[#0B1F3A] tracking-tight">Welcome back</h1>
        <p class="text-xs text-slate-500 mt-1">Sign in to access your company workspace.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 flex items-start gap-2.5" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <p class="font-semibold text-rose-800">Login Failed</p>
                <p class="mt-0.5 text-rose-600 font-medium">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4" novalidate>
        @csrf

        <!-- Email Address or Username -->
        <div>
            <x-input-label for="email" :value="__('Email or Username')" />
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                </span>
                <x-text-input id="email"
                              class="block w-full pl-10 py-2.5 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              type="text"
                              name="email"
                              :value="old('email')"
                              required
                              autofocus
                              autocomplete="username"
                              placeholder="admin@company.com or username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-password-input id="password"
                              name="password"
                              class="py-2.5 {{ $errors->has('password') || $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : '' }}"
                              required autocomplete="current-password"
                              placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-0.5">
            <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[#D9480F] shadow-xs focus:ring-0 focus:ring-offset-0 cursor-pointer" name="remember">
                <span class="ms-2 text-xs font-medium text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-[#C2410C] hover:text-[#0B1F3A] hover:underline focus:outline-none focus:ring-0 transition" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if (Route::has('register'))
            <div class="mt-5 pt-4 border-t border-slate-200/80 text-center">
                <span class="text-xs text-slate-500">{{ __("Don't have a company workspace?") }}</span>
                <a class="text-xs font-semibold text-[#0B1F3A] hover:text-[#D9480F] hover:underline focus:outline-none focus:ring-0 ms-1 transition" href="{{ route('register') }}">
                    {{ __('Register Company') }}
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>
