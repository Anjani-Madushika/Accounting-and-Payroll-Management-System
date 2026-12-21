@extends('layouts.app')

@section('title', 'Companies Management')

@section('content')
<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 sm:gap-4 mb-6">
    <form method="GET" action="{{ route('super-admin.companies.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full lg:w-auto">
        <div class="relative flex-1 sm:flex-initial">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search company name, reg no, email..."
                class="pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-[#0B1F3A] placeholder:text-slate-400 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none w-full sm:w-72 transition">
        </div>

        <select name="status" class="px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-[#0B1F3A] focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none">
            <option value="">All Statuses</option>
            <option value="ACTIVE" {{ request('status') === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
            <option value="INACTIVE" {{ request('status') === 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 sm:flex-initial inline-flex items-center justify-center px-4 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('super-admin.companies.index') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F172A] hover:bg-slate-50 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Mobile Cards -->
<div class="md:hidden space-y-3.5">
    @forelse($companies as $company)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                        @if($company->logo_url)
                            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain">
                        @else
                            <span class="text-xs font-bold text-[#0F172A]">{{ strtoupper(mb_substr($company->name, 0, 2)) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <a href="{{ route('super-admin.companies.show', $company) }}" class="text-sm font-bold text-[#0F172A] hover:text-[#1E3A8A] truncate block">{{ $company->name }}</a>
                        <p class="text-[11px] text-slate-500 truncate">{{ $company->registration_number ?? 'No Reg No' }} &middot; {{ $company->email ?? 'No email' }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 {{ $company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $company->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $company->status }}
                </span>
            </div>

            <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-xs">
                <div><span class="text-slate-400 block">Users</span><strong>{{ $company->users_count }}</strong></div>
                <div><span class="text-slate-400 block">Active</span><strong>{{ $company->active_users_count }}</strong></div>
                <div><span class="text-slate-400 block">Admins</span><strong>{{ $company->admins_count }}</strong></div>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                <a href="{{ route('super-admin.companies.show', $company) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-[#0B1F3A] border border-slate-300">View</a>
                <a href="{{ route('super-admin.company-admins.create', ['company_id' => $company->id]) }}" class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold bg-[#D9480F] text-white">+ Add Admin</a>

                @if($company->status === 'ACTIVE')
                    <form method="POST" action="{{ route('super-admin.companies.deactivate', $company) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300 cursor-pointer">Deactivate</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('super-admin.companies.activate', $company) }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-pointer">Activate</button>
                    </form>
                @endif

                <form method="POST" action="{{ route('super-admin.companies.destroy', $company) }}" onsubmit="return confirm('Delete this company and ALL its users? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 cursor-pointer">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">No companies found.</div>
    @endforelse
</div>

<!-- Desktop Table -->
<div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-[#0B1F3A] text-white uppercase text-[11px] font-semibold tracking-wider border-b border-[#16345C]">
                <tr>
                    <th class="px-6 py-3.5">Company</th>
                    <th class="px-6 py-3.5">Contact</th>
                    <th class="px-6 py-3.5">Users / Admins</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($companies as $company)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                @if($company->logo_url)
                                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain">
                                @else
                                    <span class="text-xs font-bold text-[#0F172A]">{{ strtoupper(mb_substr($company->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('super-admin.companies.show', $company) }}" class="font-semibold text-[#0B1F3A] hover:text-[#B83B0B]">
                                    {{ $company->name }}
                                </a>
                                <p class="text-xs text-slate-400">
                                    {{ $company->registration_number ? 'Reg: ' . $company->registration_number . ' · ' : '' }}Created {{ $company->created_at?->format('Y-m-d') }}
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-slate-600 text-xs">
                        <div>{{ $company->email ?? '—' }}</div>
                        @if($company->phone)<div class="text-slate-400">{{ $company->phone }}</div>@endif
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-700">
                        <span class="font-semibold text-[#0F172A]">{{ $company->users_count }}</span> total
                        <span class="text-slate-400">({{ $company->active_users_count }} active, {{ $company->admins_count }} admin)</span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $company->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $company->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="inline-flex items-center justify-end gap-2 flex-wrap">
                            <a href="{{ route('super-admin.companies.show', $company) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-[#0B1F3A] hover:bg-slate-50 border border-slate-300 transition">
                                View
                            </a>
                            <a href="{{ route('super-admin.company-admins.create', ['company_id' => $company->id]) }}"
                               class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#D9480F] text-white hover:bg-[#B83B0B] transition">
                                + Add Admin
                            </a>
                            @if($company->status === 'ACTIVE')
                                <form method="POST" action="{{ route('super-admin.companies.deactivate', $company) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition cursor-pointer">
                                        Deactivate
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('super-admin.companies.activate', $company) }}" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition cursor-pointer">
                                        Activate
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('super-admin.companies.destroy', $company) }}" class="inline"
                                  onsubmit="return confirm('Delete {{ $company->name }} and ALL of its users? This action cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No companies match your filter.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $companies->links() }}</div>
@endsection
