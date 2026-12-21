<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoreLedger — Accounting &amp; Payroll Suite</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #FFFFFF;
            color: #0B1F3A;
        }
        .btn-primary {
            background-color: #D9480F;
        }
        .btn-primary:hover {
            background-color: #B83B0B;
        }
    </style>
</head>
<body class="bg-white text-[#0B1F3A] antialiased overflow-x-hidden">

    @include('partials.public-navbar')

    <!-- Full-Bleed Executive Hero Banner -->
    <section class="relative min-h-[560px] sm:min-h-[620px] lg:min-h-[660px] flex items-center bg-[#0B1F3A] text-white border-b border-[#16345C] overflow-hidden">
        <!-- Full Background Hero Image -->
        <img src="{{ asset('images/landing-office.jpg') }}"
             alt="Finance executives discussing company accounting and payroll in a modern office"
             class="pointer-events-none absolute inset-0 w-full h-full object-cover object-center">

        <!-- Executive Dark Blue Gradient Overlay for Crisp Readability -->
        <div aria-hidden="true"
             class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#0B1F3A]/95 via-[#0B1F3A]/85 to-[#0B1F3A]/45"></div>
        <div aria-hidden="true"
             class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#0B1F3A]/80 via-transparent to-[#0B1F3A]/30"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-8 py-16 sm:py-24">
            <div class="max-w-2xl space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide bg-[#0B1F3A]/75 backdrop-blur-md text-slate-100 border border-white/20">
                    <span class="w-2 h-2 rounded-full bg-[#D9480F]"></span>
                    Multi-Company Accounting &amp; Payroll Suite
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold leading-[1.1] tracking-tight text-white">
                    Precision Accounting &amp; Payroll for
                    <span class="text-[#F97316]">Modern Enterprises</span>
                </h1>

                <p class="text-sm sm:text-lg text-slate-200 leading-relaxed max-w-xl">
                    Unify company ledgers, automate monthly EPF/ETF salary runs, and govern Accountant &amp; HR team permissions inside one structured, company-isolated workspace.
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3.5 pt-2">
                    <a href="{{ route('login') }}"
                       class="btn-primary inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl text-sm font-semibold text-white shadow-lg hover:shadow-xl transition">
                        <span>Sign In to Workspace</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-sm font-semibold text-white bg-white/10 backdrop-blur-md hover:bg-white hover:text-[#0B1F3A] border border-white/25 transition">
                        <span>Create Account</span>
                    </a>
                </div>

                <div class="pt-5 border-t border-white/15 flex flex-wrap items-center gap-x-6 gap-y-2.5 text-xs sm:text-sm text-slate-200">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F97316]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Company-isolated data
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F97316]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Role-based team access
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#F97316]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        EPF / ETF payroll ready
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- Refined Metrics & Governance Bar -->
    <section class="bg-[#F8FAFC] border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200/80">
                <div class="py-6 sm:px-6 first:pl-0">
                    <p class="text-[11px] font-semibold text-[#C2410C] uppercase tracking-[0.14em]">Architecture</p>
                    <p class="text-base font-bold text-[#0B1F3A] mt-1">Company Isolated</p>
                </div>
                <div class="py-6 px-4 sm:px-6">
                    <p class="text-[11px] font-semibold text-[#C2410C] uppercase tracking-[0.14em]">Payroll Engine</p>
                    <p class="text-base font-bold text-[#0B1F3A] mt-1">EPF / ETF Ready</p>
                </div>
                <div class="py-6 sm:px-6">
                    <p class="text-[11px] font-semibold text-[#C2410C] uppercase tracking-[0.14em]">Access Model</p>
                    <p class="text-base font-bold text-[#0B1F3A] mt-1">4 Dedicated Roles</p>
                </div>
                <div class="py-6 px-4 sm:px-6 last:pr-0">
                    <p class="text-[11px] font-semibold text-[#C2410C] uppercase tracking-[0.14em]">Governance</p>
                    <p class="text-base font-bold text-[#0B1F3A] mt-1">Active / Inactive Control</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Editorial Overview Section -->
    <section id="overview" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-6 order-2 lg:order-1">
                    <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-[0_20px_50px_-20px_rgba(11,31,58,0.18)]">
                        <img src="{{ asset('images/accounting-office-hero.jpg') }}"
                             alt="Accounting and HR team reviewing monthly financial reports together"
                             class="w-full h-[260px] sm:h-[360px] object-cover object-center">
                    </div>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2 space-y-6">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#C2410C]">Built for Finance &amp; HR</p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight mt-2">
                            Structured clarity across every department
                        </h2>
                        <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                            Keep ledgers, payroll cycles, and team permissions organized inside clean tenant boundaries without operational friction.
                        </p>
                    </div>

                    <div class="space-y-5 pt-2">
                        <div class="border-l-2 border-[#D9480F] pl-4">
                            <h3 class="text-sm font-bold text-[#0B1F3A]">Dedicated Company Workspaces</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                Each registered company operates in its own isolated tenant scope so staff accounts and financial records never overlap.
                            </p>
                        </div>
                        <div class="border-l-2 border-[#0B1F3A] pl-4">
                            <h3 class="text-sm font-bold text-[#0B1F3A]">Accurate Monthly Payroll &amp; Statutory Runs</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                Standardize salary disbursements, allowances, and EPF/ETF calculations with verifiable audit trails.
                            </p>
                        </div>
                        <div class="border-l-2 border-slate-300 pl-4">
                            <h3 class="text-sm font-bold text-[#0B1F3A]">Instant Staff Access Governance</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                                Company administrators can provision users, adjust roles, reset passwords, and deactivate inactive accounts immediately.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Refined Capabilities Grid -->
    <section id="features" class="py-16 sm:py-24 bg-[#F8FAFC] border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="max-w-2xl mb-12">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#C2410C]">Platform Capabilities</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight mt-2">
                    Everything your finance team needs in one place
                </h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Designed for clarity, accountability, and strict multi-company governance.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#C2410C] border border-orange-200/70 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Automated Payroll</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Streamline monthly salary runs, allowances, deductions, and statutory EPF/ETF calculations accurately.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-[#0B1F3A]/[0.06] text-[#0B1F3A] border border-[#0B1F3A]/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Strict Company Isolation</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Every registered company gets its own isolated workspace so staff and financial records never cross boundaries.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#C2410C] border border-orange-200/70 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Role-Based Permissions</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Assign dedicated roles for Administrators, Accountants, HR staff, and general Users with clear access boundaries.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-[#0B1F3A]/[0.06] text-[#0B1F3A] border border-[#0B1F3A]/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Centralized Team Control</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Company admins can add staff, search accounts, update roles, and reset passwords directly from User Management.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#C2410C] border border-orange-200/70 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Active / Inactive Governance</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Instantly activate or deactivate staff accounts when team responsibilities change—inactive users cannot sign in.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-xs hover:shadow-md hover:border-[#0B1F3A]/25 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-[#0B1F3A]/[0.06] text-[#0B1F3A] border border-[#0B1F3A]/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-[#0B1F3A]">Ledger &amp; Audit Readiness</h3>
                    <p class="text-sm text-slate-600 mt-1.5 leading-relaxed">
                        Keep company accounts clean, traceable, and ready for monthly reconciliation and executive reporting.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roles & Onboarding Section -->
    <section id="roles" class="py-16 sm:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#C2410C]">Structured Access</p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight mt-2">
                        Purpose-built roles for your organization
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                        Administrators oversee organization settings and user permissions, while Accountants, HR officers, and staff work inside clear boundaries.
                    </p>

                    <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/90">
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#0B1F3A] text-white">ADMIN</span>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">Full company profile control, user provisioning, password resets, and status management.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/90">
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-[#D9480F] text-white">ACCOUNTANT</span>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">Dedicated financial workspace access scoped strictly to your company’s operations.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/90">
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-orange-50 text-[#C2410C] border border-orange-200">HR</span>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">Payroll and people-focused operations without access to Admin security settings.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/90">
                            <span class="inline-block px-2.5 py-0.5 rounded-md text-[11px] font-semibold bg-white text-[#0B1F3A] border border-slate-300">USER</span>
                            <p class="text-xs text-slate-600 mt-2.5 leading-relaxed">Standard staff access within your verified organization workspace.</p>
                        </div>
                    </div>
                </div>

                <div id="workflow" class="relative rounded-2xl bg-[#0B1F3A] text-white p-6 sm:p-8 border border-[#16345C] shadow-xl overflow-hidden">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#D9480F]/15 blur-2xl"></div>

                    <div class="relative z-10">
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#F97316]">Quick Onboarding</p>
                        <h3 class="text-xl sm:text-2xl font-bold tracking-tight mt-2">Get started in 3 simple steps</h3>

                        <ol class="mt-6 space-y-5">
                            <li class="flex items-start gap-4">
                                <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 text-[#F97316] font-bold text-sm flex items-center justify-center shrink-0">1</span>
                                <div>
                                    <p class="text-sm font-semibold text-white">Register your company workspace</p>
                                    <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Create your company profile and primary Administrator account in one step.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 text-[#F97316] font-bold text-sm flex items-center justify-center shrink-0">2</span>
                                <div>
                                    <p class="text-sm font-semibold text-white">Invite Accountant &amp; HR members</p>
                                    <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Add team members with specific roles and ACTIVE/INACTIVE controls.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 text-[#F97316] font-bold text-sm flex items-center justify-center shrink-0">3</span>
                                <div>
                                    <p class="text-sm font-semibold text-white">Sign in &amp; run your workspace</p>
                                    <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">Every team member signs in securely to your company’s dedicated CoreLedger portal.</p>
                                </div>
                            </li>
                        </ol>

                        <div class="mt-7 pt-6 border-t border-white/10 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#D9480F] hover:bg-[#B83B0B] transition">
                                Login Now
                            </a>
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-white/10 hover:bg-white hover:text-[#0B1F3A] border border-white/20 transition">
                                Create Account
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Structured Multi-Column Corporate Footer -->
    <footer class="bg-[#0B1F3A] text-slate-300 border-t border-[#16345C]">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 pt-12 pb-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-white/10">
                <!-- Brand & Status -->
                <div class="lg:col-span-4 space-y-3.5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                        <x-application-logo theme="light" class="w-9 h-9 rounded-xl shadow-xs shrink-0 transition-transform duration-200 group-hover:scale-105" />
                        <span class="text-base font-bold text-white tracking-tight">CoreLedger</span>
                    </a>
                    <p class="text-xs text-slate-300 leading-relaxed max-w-xs">
                        Unified multi-company accounting, monthly EPF/ETF payroll runs, and structured team governance.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.06] border border-white/10 text-[11px] font-medium text-white">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D9480F]"></span>
                        <span>Company-Isolated Platform</span>
                    </div>
                </div>

                <!-- Navigation Column -->
                <div class="lg:col-span-2 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Platform</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('home') }}" class="hover:text-[#F97316] transition">Home</a></li>
                        <li><a href="#overview" class="hover:text-[#F97316] transition">Overview</a></li>
                        <li><a href="#features" class="hover:text-[#F97316] transition">Capabilities</a></li>
                        <li><a href="#roles" class="hover:text-[#F97316] transition">Roles &amp; Security</a></li>
                    </ul>
                </div>

                <!-- Workspace Access Column -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Workspace Access</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li><a href="{{ route('login') }}" class="font-medium text-white hover:text-[#F97316] transition">Sign In to Workspace</a></li>
                        <li><a href="{{ route('register') }}" class="font-medium text-[#F97316] hover:text-white transition">Create Account</a></li>
                        <li><a href="#workflow" class="text-slate-300 hover:text-[#F97316] transition">3-Step Onboarding</a></li>
                    </ul>
                </div>

                <!-- Governance & Standards Column -->
                <div class="lg:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-white">Standards</h4>
                    <ul class="space-y-2 text-xs text-slate-300">
                        <li>Multi-Tenant Data Isolation</li>
                        <li>Role-Based Access Control</li>
                        <li>EPF / ETF Payroll Readiness</li>
                        <li>Audit-Ready Financial Ledgers</li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Legal Bar -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} CoreLedger. All rights reserved.</p>
                <div class="flex items-center gap-4 text-[11px]">
                    <span>Encrypted</span>
                    <span>&middot;</span>
                    <span>Role-Based</span>
                    <span>&middot;</span>
                    <span>Audit Ready</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
