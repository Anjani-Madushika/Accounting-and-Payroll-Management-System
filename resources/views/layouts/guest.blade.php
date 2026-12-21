<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CoreLedger') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body style="font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;"
          class="min-h-screen flex flex-col bg-white text-[#0B1F3A] antialiased selection:bg-[#0B1F3A] selection:text-white">
        @include('partials.public-navbar')

        <main class="relative flex-1 flex flex-col justify-center items-center px-4 py-8 sm:py-10 overflow-hidden"
              style="background-image: url('{{ asset('images/accounting-office-hero.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
            <!-- Subtle Dark-Blue Scrim -->
            <div aria-hidden="true"
                 class="pointer-events-none absolute inset-0 bg-[#0B1F3A]/55 backdrop-blur-[2px]"></div>

            <!-- Unified Auth Card -->
            <div class="relative z-10 w-full {{ request()->routeIs('register') ? 'sm:max-w-lg' : 'sm:max-w-md' }} bg-white rounded-2xl shadow-[0_24px_60px_-15px_rgba(11,31,58,0.42)] border border-white overflow-hidden">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0B1F3A] via-[#D9480F] to-[#0B1F3A]"></div>

                <div class="px-6 sm:px-7 pt-5 pb-4 border-b border-slate-200/80 flex items-center gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <x-application-logo theme="dark" class="w-10 h-10 rounded-xl shadow-sm shrink-0" />
                        <div class="min-w-0">
                            <span class="block text-base font-bold tracking-tight text-[#0B1F3A] leading-tight truncate">{{ config('app.name', 'CoreLedger') }}</span>
                            <span class="block text-[10px] uppercase tracking-[0.16em] text-[#C2410C] font-semibold truncate">Accounting &amp; Payroll</span>
                        </div>
                    </div>
                </div>

                <div class="px-6 sm:px-7 py-5">
                    {{ $slot }}
                </div>
            </div>
        </main>

        @include('partials.validation-scripts')
    </body>
</html>
