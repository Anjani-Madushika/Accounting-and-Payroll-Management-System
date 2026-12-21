<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — CoreLedger</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #F8FAFC;
            color: #0B1F3A;
        }
        .btn-primary {
            background-color: #D9480F;
        }
        .btn-primary:hover {
            background-color: #B83B0B;
        }
        .btn-forest,
        .btn-navy {
            background-color: #0B1F3A;
        }
        .btn-forest:hover,
        .btn-navy:hover {
            background-color: #13315C;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0B1F3A] antialiased overflow-x-hidden">
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
            ->implode('') ?: 'U';

        $roleBadgeClass = match($user->role) {
            'SUPER_ADMIN' => 'bg-[#0B1F3A] text-white border border-[#0B1F3A]',
            'ADMIN' => 'bg-[#D9480F] text-white border border-[#B83B0B]',
            'ACCOUNTANT' => 'bg-orange-50 text-[#B83B0B] border border-orange-200',
            'HR' => 'bg-slate-100 text-[#0B1F3A] border border-slate-300',
            default => 'bg-white text-slate-700 border border-slate-300',
        };
    @endphp

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)"
             class="fixed inset-0 z-30 bg-[#0B1F3A]/60 backdrop-blur-sm hidden lg:hidden"></div>

        <!-- Sidebar (Dark Blue, Orange & White) -->
        <aside id="app-sidebar"
               class="fixed inset-y-0 left-0 z-40 w-[268px] max-w-[85vw] bg-[#0B1F3A] text-slate-200 flex flex-col border-r border-[#16345C] transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200 ease-out">
            <!-- Brand Block -->
            <div class="px-5 sm:px-6 py-5 border-b border-[#16345C]">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group min-w-0">
                        <x-application-logo theme="light" class="w-9 h-9 rounded-xl shadow-sm shrink-0 transition-transform duration-200 group-hover:scale-105" />
                        <div class="min-w-0">
                            <h1 class="text-base sm:text-lg font-bold text-white tracking-tight leading-tight truncate">CoreLedger</h1>
                            <p class="text-[10px] uppercase tracking-[0.16em] text-[#F97316] font-semibold truncate">Accounting &amp; Payroll</p>
                        </div>
                    </a>

                    <button type="button" onclick="toggleMobileSidebar(false)" aria-label="Close menu"
                            class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-[#132F54] transition cursor-pointer shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @if($user->company)
                    <div class="mt-4 flex items-center gap-2.5 px-3 py-2 rounded-lg bg-[#132F54] border border-[#1E4477]">
                        @if($user->company->logo_url)
                            <img src="{{ $user->company->logo_url }}" alt="{{ $user->company->name }}" class="w-6 h-6 rounded object-contain bg-white p-0.5 shrink-0">
                        @else
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D9480F] shrink-0"></span>
                        @endif
                        <p class="text-xs font-medium text-white truncate" title="{{ $user->company->name }}">
                            {{ $user->company->name }}
                        </p>
                    </div>
                @elseif($user->isSuperAdmin())
                    <div class="mt-4 flex items-center gap-2 px-3 py-2 rounded-lg bg-[#132F54] border border-[#1E4477]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D9480F] shrink-0"></span>
                        <p class="text-xs font-medium text-white truncate">
                            Platform Governance
                        </p>
                    </div>
                @endif
            </div>

            <!-- Navigation -->
            <div class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
                @if($user->isSuperAdmin())
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#F97316]">Platform Control</p>
                        <nav class="space-y-1.5 text-sm">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('dashboard') || request()->routeIs('super-admin.dashboard') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') || request()->routeIs('super-admin.dashboard') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <a href="{{ route('super-admin.companies.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('super-admin.companies.*') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('super-admin.companies.*') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                </svg>
                                <span>Companies</span>
                            </a>

                            <a href="{{ route('super-admin.company-admins.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('super-admin.company-admins.*') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('super-admin.company-admins.*') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                <span>Company Admins</span>
                            </a>
                        </nav>
                    </div>
                @else
                    <div>
                        <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#F97316]">Workspace</p>
                        <nav class="space-y-1.5 text-sm">
                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            @if($user->isAdmin() && $user->hasPermission('users.manage'))
                                <a href="{{ route('users.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('users.*') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('users.*') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                    </svg>
                                    <span>User Management</span>
                                </a>
                            @endif

                            @if($user->isAdmin() && $user->company && $user->hasPermission('company.update'))
                                <a href="{{ route('company.profile.edit') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('company.profile.*') ? 'bg-[#D9480F] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-[#132F54] hover:text-white' }}">
                                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('company.profile.*') ? 'text-white' : 'text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                                    </svg>
                                    <span>Company Settings</span>
                                </a>
                            @endif
                        </nav>
                    </div>
                @endif
            </div>

            <!-- Sidebar Footer: User & Logout Button -->
            <div class="p-4 border-t border-[#16345C] space-y-3">
                @if($user->isSuperAdmin())
                    <a href="{{ route('super-admin.profile.edit') }}" title="Edit Super Admin Profile"
                       class="flex items-center gap-3 px-2 py-1.5 rounded-lg hover:bg-[#132F54] transition">
                        <div class="w-9 h-9 rounded-lg bg-[#D9480F] text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-300 truncate">{{ $user->email }}</p>
                        </div>
                    </a>
                @else
                    <div class="flex items-center gap-3 px-2">
                        <div class="w-9 h-9 rounded-lg bg-[#D9480F] text-white font-bold text-xs flex items-center justify-center shrink-0">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-slate-300 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-semibold text-white bg-[#132F54] hover:bg-[#D9480F] border border-[#1E4477] hover:border-[#D9480F] rounded-lg transition cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-3.5 sm:py-4 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" onclick="toggleMobileSidebar(true)"
                            aria-label="Open menu"
                            class="lg:hidden inline-flex items-center justify-center p-2 rounded-lg border border-slate-300 bg-white text-[#0B1F3A] hover:bg-slate-50 transition cursor-pointer shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h2 class="text-base sm:text-xl font-bold text-[#0B1F3A] tracking-tight truncate">@yield('title', 'Dashboard')</h2>
                        @if($user->company)
                            <p class="text-[11px] sm:text-xs text-slate-500 truncate">{{ $user->company->name }} &middot; CoreLedger Workspace</p>
                        @elseif($user->isSuperAdmin())
                            <p class="text-[11px] sm:text-xs text-slate-500 truncate">Platform Governance &middot; Multi-Company Control</p>
                        @endif
                    </div>
                </div>

                <!-- Right Side: Role Badge + User Dropdown -->
                <div class="flex items-center gap-2.5 sm:gap-3 text-sm shrink-0">
                    <span class="px-2.5 sm:px-3 py-1 rounded-md text-[11px] sm:text-xs font-semibold {{ $roleBadgeClass }}">
                        {{ $user->role }}
                    </span>

                    <!-- User Dropdown -->
                    <div class="relative pl-2.5 border-l border-slate-200">
                        <button id="userMenuButton" type="button"
                                class="flex items-center gap-2.5 rounded-lg p-1 pr-2 hover:bg-slate-100 transition cursor-pointer focus:outline-none">
                            <div class="w-8 h-8 rounded-lg bg-[#0B1F3A] text-white font-bold text-xs flex items-center justify-center">
                                {{ $initials }}
                            </div>
                            <span class="hidden sm:inline font-semibold text-[#0B1F3A]">{{ $user->name }}</span>
                            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div id="userDropdown"
                             class="hidden absolute right-0 mt-2 w-56 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-sm font-semibold text-[#0F172A] truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                            </div>

                            <ul class="p-1.5 text-sm font-medium text-slate-700 space-y-0.5">
                                @if($user->isSuperAdmin())
                                    <li>
                                        <a href="{{ route('super-admin.profile.edit') }}"
                                           class="block px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition">
                                            Edit Profile
                                        </a>
                                    </li>
                                @elseif($user->isAdmin())
                                    @if($user->company && $user->hasPermission('company.update'))
                                        <li>
                                            <a href="{{ route('company.profile.edit') }}"
                                               class="block px-3 py-2 rounded-lg hover:bg-slate-100 hover:text-[#0F172A] transition">
                                                Company Settings
                                            </a>
                                        </li>
                                    @endif
                                @endif

                                <li class="pt-1 mt-1 border-t border-slate-100">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full text-left block px-3 py-2 text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                            Log Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm flex items-center gap-2.5 shadow-xs">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-xl text-sm flex items-center gap-2.5 shadow-xs">
                        <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open && window.innerWidth < 1024);
        }

        // User Dropdown Toggle
        const userMenuButton = document.getElementById('userMenuButton');
        const userDropdown = document.getElementById('userDropdown');

        if (userMenuButton && userDropdown) {
            userMenuButton.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!userDropdown.contains(e.target) && !userMenuButton.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                toggleMobileSidebar(false);
                if (userDropdown) userDropdown.classList.add('hidden');
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.body.classList.remove('overflow-hidden');
                const backdrop = document.getElementById('sidebar-backdrop');
                if (backdrop) backdrop.classList.add('hidden');
            }
        });

        // Verify active session (handles deactivation or session invalidation across open tabs & bfcache)
        (function () {
            const statusUrl = @json(route('session.status'));
            const loginUrl = @json(route('login'));
            let checking = false;

            async function verifySession() {
                if (checking) return;
                checking = true;
                try {
                    const res = await fetch(statusUrl, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });
                    if (res.status === 401 || res.status === 419 || res.redirected) {
                        window.location.replace(loginUrl);
                    }
                } catch (_) {
                    // Ignore transient network errors
                } finally {
                    checking = false;
                }
            }

            window.addEventListener('pageshow', (event) => {
                if (event.persisted) verifySession();
            });
            window.addEventListener('focus', verifySession);
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'visible') verifySession();
            });
            setInterval(() => {
                if (document.visibilityState === 'visible') verifySession();
            }, 15000);
        })();
    </script>

    @include('partials.validation-scripts')
</body>
</html>