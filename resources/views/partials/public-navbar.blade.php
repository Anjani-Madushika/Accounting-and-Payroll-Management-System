<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200">
    <div class="w-full px-4 sm:px-8 lg:px-10 py-3 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group min-w-0 shrink-0">
            <x-application-logo theme="dark" class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl shadow-sm transition-transform duration-200 group-hover:scale-105 shrink-0" />
            <div class="min-w-0">
                <span class="text-base sm:text-lg font-bold tracking-tight text-[#0B1F3A] block leading-tight truncate">CoreLedger</span>
                <span class="block text-[9px] sm:text-[10px] uppercase tracking-[0.16em] text-[#C2410C] font-semibold truncate">Accounting &amp; Payroll</span>
            </div>
        </a>

        <nav class="hidden md:flex items-center gap-7 text-sm font-medium">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-[#0B1F3A] font-semibold' : 'text-slate-600 hover:text-[#D9480F]' }} transition">
                Home
            </a>
            <a href="{{ request()->routeIs('home') ? '#overview' : route('home') . '#overview' }}"
               class="text-slate-600 hover:text-[#D9480F] transition">
                Overview
            </a>
            <a href="{{ request()->routeIs('home') ? '#features' : route('home') . '#features' }}"
               class="text-slate-600 hover:text-[#D9480F] transition">
                Features
            </a>
            <a href="{{ request()->routeIs('home') ? '#roles' : route('home') . '#roles' }}"
               class="text-slate-600 hover:text-[#D9480F] transition">
                Roles &amp; Security
            </a>
        </nav>

        <div class="hidden md:flex items-center gap-2.5">
            <a href="{{ route('login') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('login') ? 'bg-[#0B1F3A] text-white shadow-sm' : 'text-[#0B1F3A] hover:bg-slate-100' }}">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold transition {{ request()->routeIs('register') ? 'bg-[#B83B0B] text-white shadow-sm' : 'text-white bg-[#D9480F] hover:bg-[#B83B0B] shadow-sm' }}">
                <span>Register Company</span>
            </a>
        </div>

        <!-- Mobile Quick Action + Menu Toggle -->
        <div class="flex md:hidden items-center gap-2 shrink-0">
            <a href="{{ route('login') }}"
               class="inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold border {{ request()->routeIs('login') ? 'bg-[#0B1F3A] text-white border-[#0B1F3A]' : 'border-slate-300 text-[#0B1F3A] bg-white' }}">
                Login
            </a>

            <button type="button"
                    id="public-mobile-menu-btn"
                    onclick="togglePublicMobileMenu()"
                    aria-expanded="false"
                    aria-controls="public-mobile-menu"
                    aria-label="Toggle navigation menu"
                    class="inline-flex items-center justify-center p-2 rounded-lg border border-slate-300 bg-white text-[#0B1F3A] hover:bg-slate-50 transition cursor-pointer">
                <svg id="public-menu-icon-open" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg id="public-menu-icon-close" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Navigation -->
    <div id="public-mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg">
        <nav class="flex flex-col space-y-1 text-sm font-medium">
            <a href="{{ route('home') }}" onclick="togglePublicMobileMenu(false)"
               class="px-3 py-2 rounded-lg {{ request()->routeIs('home') ? 'bg-orange-50 text-[#D9480F] font-semibold' : 'text-[#0B1F3A] hover:bg-slate-50' }}">
                Home
            </a>
            <a href="{{ request()->routeIs('home') ? '#overview' : route('home') . '#overview' }}" onclick="togglePublicMobileMenu(false)"
               class="px-3 py-2 rounded-lg text-[#0B1F3A] hover:bg-slate-50">
                Overview
            </a>
            <a href="{{ request()->routeIs('home') ? '#features' : route('home') . '#features' }}" onclick="togglePublicMobileMenu(false)"
               class="px-3 py-2 rounded-lg text-[#0B1F3A] hover:bg-slate-50">
                Features
            </a>
            <a href="{{ request()->routeIs('home') ? '#roles' : route('home') . '#roles' }}" onclick="togglePublicMobileMenu(false)"
               class="px-3 py-2 rounded-lg text-[#0B1F3A] hover:bg-slate-50">
                Roles &amp; Security
            </a>
        </nav>

        <div class="pt-3 border-t border-slate-200 grid grid-cols-2 gap-2.5">
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-[#0B1F3A] hover:bg-[#13315C]">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-[#D9480F] hover:bg-[#B83B0B]">
                Register Company
            </a>
        </div>
    </div>
</header>

<script>
    function togglePublicMobileMenu(forceState) {
        const menu = document.getElementById('public-mobile-menu');
        const btn = document.getElementById('public-mobile-menu-btn');
        const openIcon = document.getElementById('public-menu-icon-open');
        const closeIcon = document.getElementById('public-menu-icon-close');
        if (!menu || !btn) return;

        const isHidden = menu.classList.contains('hidden');
        const shouldOpen = typeof forceState === 'boolean' ? forceState : isHidden;

        menu.classList.toggle('hidden', !shouldOpen);
        btn.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        if (openIcon && closeIcon) {
            openIcon.classList.toggle('hidden', shouldOpen);
            closeIcon.classList.toggle('hidden', !shouldOpen);
        }
    }
</script>
