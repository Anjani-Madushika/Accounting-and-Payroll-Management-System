@extends('layouts.app')

@section('title', $company->name)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <a href="{{ route('super-admin.companies.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#0F172A]">
        &larr; Back to Companies
    </a>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('super-admin.company-admins.create', ['company_id' => $company->id]) }}"
           class="btn-primary inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-xs font-semibold text-white transition">
            + Create Admin Account
        </a>
        @if($company->status === 'ACTIVE')
            <form method="POST" action="{{ route('super-admin.companies.deactivate', $company) }}" class="inline">
                @csrf @method('PATCH')
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300 hover:bg-slate-200 cursor-pointer">
                    Deactivate Company
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('super-admin.companies.activate', $company) }}" class="inline">
                @csrf @method('PATCH')
                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 cursor-pointer">
                    Activate Company
                </button>
            </form>
        @endif
        <form method="POST" action="{{ route('super-admin.companies.destroy', $company) }}" class="inline"
              onsubmit="return confirm('Delete {{ $company->name }} and ALL of its users? This action cannot be undone.')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 cursor-pointer">
                Delete Company
            </button>
        </form>
    </div>
</div>

@if($company->admins_count === 0)
    <div class="mb-6 bg-amber-50 border border-amber-200 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <p class="text-sm font-bold text-amber-900">Admin Account Not Created Yet</p>
            <p class="text-xs text-amber-800 mt-0.5">This company does not have a Company Admin yet. Create an Admin account so the company can manage its workspace.</p>
        </div>
        <a href="{{ route('super-admin.company-admins.create', ['company_id' => $company->id]) }}"
           class="btn-primary inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold text-white shrink-0">
            Create Admin Account &rarr;
        </a>
    </div>
@endif

<!-- Company Summary Card -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs mb-6">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
        <div class="flex items-start gap-4">
            <div class="w-16 h-16 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                @if($company->logo_url)
                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }} Logo" class="w-full h-full object-contain">
                @else
                    <span class="text-lg font-extrabold text-[#0F172A]">{{ strtoupper(mb_substr($company->name, 0, 2)) }}</span>
                @endif
            </div>

            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h3 class="text-xl font-bold text-[#0F172A]">{{ $company->name }}</h3>
                    @if($company->registration_number)
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                            Reg: {{ $company->registration_number }}
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $company->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        {{ $company->status }}
                    </span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-xs text-slate-500 pt-1">
                    <p>Email: <strong class="text-slate-700">{{ $company->email ?? '—' }}</strong></p>
                    <p>Contact: <strong class="text-slate-700">{{ $company->phone ?? '—' }}</strong></p>
                    <p class="sm:col-span-2">Address: <strong class="text-slate-700">{{ $company->address ?? '—' }}</strong></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 text-center shrink-0">
            <div class="px-4 py-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                <p class="text-[11px] text-slate-500">Total Users</p>
                <p class="text-lg font-bold text-[#0F172A]">{{ $company->users_count }}</p>
            </div>
            <div class="px-4 py-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                <p class="text-[11px] text-slate-500">Active</p>
                <p class="text-lg font-bold text-emerald-700">{{ $company->active_users_count }}</p>
            </div>
            <div class="px-4 py-2.5 rounded-xl bg-orange-50 border border-orange-200">
                <p class="text-[11px] text-slate-500">Admins</p>
                <p class="text-lg font-bold text-[#B83B0B]">{{ $company->admins_count }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Company Users Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h4 class="text-sm font-bold text-[#0B1F3A]">Company Members &amp; Admins</h4>
        <span class="text-xs text-slate-500">{{ $users->total() }} member(s)</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-[#0B1F3A] text-white uppercase text-[11px] font-semibold tracking-wider">
                <tr>
                    <th class="px-6 py-3">Name</th>
                    <th class="px-6 py-3">Email &amp; Phone</th>
                    <th class="px-6 py-3">Role</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $member)
                <tr class="hover:bg-slate-50/70">
                    <td class="px-6 py-3.5 font-semibold text-[#0F172A]">{{ $member->name }}</td>
                    <td class="px-6 py-3.5 text-slate-600 text-xs">
                        <div>{{ $member->email }}</div>
                        @if($member->phone)<div class="text-slate-400">{{ $member->phone }}</div>@endif
                    </td>
                    <td class="px-6 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-semibold {{ $member->role === 'ADMIN' ? 'bg-[#0B1F3A] text-white' : 'bg-orange-50 text-[#B83B0B] border border-orange-200' }}">
                            {{ $member->role }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $member->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            {{ $member->status }}
                        </span>
                    </td>
                    <td class="px-6 py-3.5 text-right">
                        @if($member->isAdmin())
                            <a href="{{ route('super-admin.company-admins.edit', $member) }}" class="text-xs font-semibold text-[#B83B0B] hover:text-[#0B1F3A] hover:underline">Manage Admin &rarr;</a>
                        @else
                            <span class="text-xs text-slate-400">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-xs text-slate-500">No users belong to this company yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
    @endif
</div>
@endsection
