@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $currentUser = auth()->user();
@endphp

<!-- Executive Welcome Banner (Dark Blue, Orange & White) -->
<section class="rounded-2xl bg-white text-[#0B1F3A] p-6 sm:p-8 border border-slate-200 shadow-sm">
    @if(!$company && !$currentUser->isSuperAdmin())
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 sm:gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-orange-50 text-[#0B1F3A] border border-orange-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D9480F]"></span>
                        CoreLedger Suite
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                        Pending Company Assignment
                    </span>
                </div>

                <h3 class="text-xl sm:text-3xl font-bold tracking-tight text-[#0B1F3A]">
                    Welcome, {{ $currentUser->name }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    ඔබේ ගිණුම තවම කිසිම company එකකට සම්බන්ධ කර නැත. Administrator කෙනෙකු හරහා company එකකට assign කරගන්න.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Awaiting Assignment</span>
                </span>
            </div>
        </div>
    @else
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 sm:gap-6">
            <div class="space-y-3 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-orange-50 text-[#0B1F3A] border border-orange-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#D9480F]"></span>
                        CoreLedger Suite
                    </span>
                    @if($company)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#0B1F3A] text-white">
                            {{ $company->name }}
                        </span>
                    @endif
                </div>

                <h3 class="text-xl sm:text-3xl font-bold tracking-tight text-[#0B1F3A]">
                    Welcome back, {{ $currentUser->name }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    You are signed in as <strong class="text-[#0B1F3A]">{{ $currentUser->role }}</strong> with
                    <span class="inline-flex items-center gap-1 font-semibold text-[#C2410C]">{{ $currentUser->status }}</span>
                    workspace status.
                    @if($currentUser->isAdmin())
                        Monitor team access, review active staff accounts, and oversee your organization's workspace from one calm hub.
                    @else
                        Your accounting and payroll workspace is ready and scoped securely to your organization.
                    @endif
                </p>
            </div>

            @if(!$currentUser->isAdmin())
                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-xs font-semibold bg-orange-50 text-[#0B1F3A] border border-orange-200">
                        <svg class="w-4 h-4 text-[#D9480F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span>Verified Staff Session</span>
                    </span>
                </div>
            @endif
        </div>
    @endif
</section>
@endsection
