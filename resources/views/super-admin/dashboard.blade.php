@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<!-- 4 Core KPI Summary Cards -->
<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
    <!-- Total Companies -->
    <a href="{{ route('super-admin.companies.index') }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-[#D9480F] transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Companies</span>
            <span class="w-9 h-9 rounded-lg bg-[#0B1F3A] text-[#D9480F] flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
                </svg>
            </span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-3">{{ $totalCompanies }}</p>
        <p class="text-xs text-slate-500 mt-1">All registered companies</p>
    </a>

    <!-- Active Companies -->
    <a href="{{ route('super-admin.companies.index', ['status' => 'ACTIVE']) }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-emerald-300 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Companies</span>
            <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 mt-3">{{ $activeCompanies }}</p>
        <p class="text-xs text-slate-500 mt-1">Currently active companies</p>
    </a>

    <!-- Suspended Companies -->
    <a href="{{ route('super-admin.companies.index', ['status' => 'INACTIVE']) }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-rose-300 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Suspended Companies</span>
            <span class="w-9 h-9 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
            </span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold text-rose-700 mt-3">{{ $suspendedCompanies }}</p>
        <p class="text-xs text-slate-500 mt-1">Temporarily deactivated companies</p>
    </a>

    <!-- Total Company Admins -->
    <a href="{{ route('super-admin.company-admins.index') }}"
       class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs hover:border-[#D9480F] transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Company Admins</span>
            <span class="w-9 h-9 rounded-lg bg-orange-50 text-[#B83B0B] border border-orange-200 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                </svg>
            </span>
        </div>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] mt-3">{{ $totalCompanyAdmins }}</p>
        <p class="text-xs text-slate-500 mt-1">Primary admins across all companies</p>
    </a>
</section>

<!-- Quick Actions & Recent Companies (Add Company / Add Admin) -->
<section class="mt-6 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-sm font-bold text-[#0B1F3A]">Registered Companies &amp; Admin Provisioning</h3>
            <p class="text-xs text-slate-500 mt-0.5">Activate or deactivate registered companies, delete companies, or assign Admin accounts.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('super-admin.companies.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0B1F3A] hover:bg-slate-50 transition">
                View All Companies
            </a>
            <a href="{{ route('super-admin.company-admins.create') }}"
               class="btn-primary inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white transition">
                + Add Company Admin
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-[#0B1F3A] text-white uppercase text-[11px] font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-3">Company</th>
                    <th class="px-6 py-3">Reg. Number</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Admins</th>
                    <th class="px-6 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentCompanies as $company)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                    @if($company->logo_url)
                                        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain">
                                    @else
                                        <span class="text-[11px] font-bold text-[#0F172A]">{{ strtoupper(mb_substr($company->name, 0, 2)) }}</span>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('super-admin.companies.show', $company) }}" class="font-semibold text-[#0B1F3A] hover:text-[#B83B0B]">
                                        {{ $company->name }}
                                    </a>
                                    <p class="text-[11px] text-slate-400">{{ $company->email ?? '—' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-xs text-slate-600">{{ $company->registration_number ?? '—' }}</td>
                        <td class="px-6 py-3.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                {{ $company->status }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-xs">
                            @if($company->admins_count === 0)
                                <span class="text-amber-700 font-semibold">No Admin Yet</span>
                            @else
                                <span class="font-semibold text-[#0F172A]">{{ $company->admins_count }}</span> Admin(s)
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <div class="inline-flex items-center gap-2">
                                @if($company->status === 'ACTIVE')
                                    <form method="POST" action="{{ route('super-admin.companies.deactivate', $company) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300 hover:bg-slate-200 transition cursor-pointer">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('super-admin.companies.activate', $company) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition cursor-pointer">
                                            Activate
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('super-admin.company-admins.create', ['company_id' => $company->id]) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#D9480F] text-white hover:bg-[#B83B0B] transition">
                                    + Add Admin
                                </a>
                                <a href="{{ route('super-admin.companies.show', $company) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-[#0B1F3A] hover:bg-slate-50 transition">
                                    View
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-xs text-slate-500">
                            No companies registered yet. Companies submitted through the public registration page will appear here for activation.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
