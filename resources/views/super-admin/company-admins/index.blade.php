@extends('layouts.app')

@section('title', 'Company Admins')

@section('content')
<div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3 sm:gap-4 mb-6">
    <form method="GET" action="{{ route('super-admin.company-admins.index') }}" class="flex flex-wrap items-center gap-2.5 w-full xl:w-auto">
        <div class="relative flex-1 sm:flex-initial">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search name, email, phone..."
                class="pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-[#0B1F3A] placeholder:text-slate-400 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none w-full sm:w-64 transition">
        </div>

        <select name="company_id" class="px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
            <option value="">All Companies</option>
            @foreach($companies as $comp)
                <option value="{{ $comp->id }}" {{ (string) request('company_id') === (string) $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
            @endforeach
        </select>

        <select name="status" class="px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
            <option value="">All Statuses</option>
            <option value="ACTIVE" {{ request('status') === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
            <option value="INACTIVE" {{ request('status') === 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
        </select>

        <button type="submit" class="btn-navy inline-flex items-center justify-center px-4 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
            Filter
        </button>

        @if(request()->hasAny(['search', 'company_id', 'status']))
            <a href="{{ route('super-admin.company-admins.index') }}"
               class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F172A] hover:bg-slate-50 transition">
                Clear
            </a>
        @endif
    </form>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
        <a href="{{ route('super-admin.company-admins.edit', auth()->user()) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-[#0F172A] hover:bg-slate-50 text-sm font-semibold transition">
            <span>Edit Super Admin</span>
        </a>
        <a href="{{ route('super-admin.company-admins.create') }}"
           class="btn-primary inline-flex items-center justify-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-lg transition">
            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            <span>Add Company Admin</span>
        </a>
    </div>
</div>

<!-- Mobile Cards -->
<div class="md:hidden space-y-3.5">
    @forelse($admins as $admin)
        @php
            $activeSessions = $sessionCounts[$admin->id] ?? 0;
            $isOwnSuperAdmin = $admin->isSuperAdmin() && $admin->id === auth()->id();
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 space-y-3">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-[#0F172A] truncate">{{ $admin->name }}</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $admin->isSuperAdmin() ? 'bg-[#0B1F3A] text-white' : 'bg-[#D9480F] text-white' }}">{{ $admin->role }}</span>
                    </div>
                    <p class="text-xs text-slate-500 truncate">{{ $admin->email }}</p>
                    @if($admin->phone)<p class="text-[11px] text-slate-400">{{ $admin->phone }}</p>@endif
                    <p class="text-[11px] text-[#B83B0B] font-medium mt-0.5">
                        {{ $admin->isSuperAdmin() ? 'Platform Governance' : ($admin->company?->name ?? 'Unassigned') }}
                    </p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0 {{ $admin->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $admin->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $admin->status }}
                </span>
            </div>

            @if($isOwnSuperAdmin)
                <div class="pt-2 border-t border-slate-100">
                    <a href="{{ route('super-admin.company-admins.edit', $admin) }}" class="block text-center px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] border border-slate-300">Edit Super Admin</a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ route('super-admin.company-admins.edit', $admin) }}" class="text-center px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] border border-slate-300">Edit</a>
                    <button type="button"
                            onclick='openAdminResetModal(@json($admin->id), @json($admin->name), @json($admin->email), @json(route("super-admin.company-admins.reset-password", $admin)))'
                            class="px-3 py-2 rounded-lg text-xs font-semibold bg-white text-[#0F172A] border border-slate-300 cursor-pointer">
                        Reset Password
                    </button>

                    @if($admin->status === 'ACTIVE')
                        <form method="POST" action="{{ route('super-admin.company-admins.deactivate', $admin) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-300 cursor-pointer">Deactivate</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('super-admin.company-admins.activate', $admin) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 cursor-pointer">Activate</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('super-admin.company-admins.destroy', $admin) }}"
                          onsubmit="return confirm('Delete Company Admin {{ $admin->name }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full px-3 py-2 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200 cursor-pointer">Delete</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-sm text-slate-500">No Company Admins found.</div>
    @endforelse
</div>

<!-- Desktop Table -->
<div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-[#0B1F3A] text-white uppercase text-[11px] font-semibold tracking-wider border-b border-[#16345C]">
                <tr>
                    <th class="px-6 py-3.5">Administrator</th>
                    <th class="px-6 py-3.5">Assigned Company</th>
                    <th class="px-6 py-3.5">Role</th>
                    <th class="px-6 py-3.5">Sessions</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($admins as $admin)
                @php
                    $activeSessions = $sessionCounts[$admin->id] ?? 0;
                    $isOwnSuperAdmin = $admin->isSuperAdmin() && $admin->id === auth()->id();
                @endphp
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-semibold text-[#0F172A]">{{ $admin->name }}</div>
                        <div class="text-xs text-slate-500">{{ $admin->email }}</div>
                        @if($admin->phone)
                            <div class="text-[11px] text-slate-400">{{ $admin->phone }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs">
                        @if($admin->isSuperAdmin())
                            <span class="text-slate-600 font-medium">Platform Governance</span>
                        @elseif($admin->company)
                            <a href="{{ route('super-admin.companies.show', $admin->company) }}" class="font-semibold text-[#0B1F3A] hover:text-[#B83B0B] hover:underline">
                                {{ $admin->company->name }}
                            </a>
                            <span class="ml-1.5 px-2 py-0.5 rounded text-[10px] font-semibold {{ $admin->company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                {{ $admin->company->status }}
                            </span>
                        @else
                            <span class="text-slate-400 italic">Unassigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $admin->isSuperAdmin() ? 'bg-[#0B1F3A] text-white' : 'bg-[#D9480F] text-white' }}">
                            {{ $admin->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs text-slate-600">
                        <span class="font-semibold text-[#0F172A]">{{ $activeSessions }}</span> active
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $admin->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $admin->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $admin->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($isOwnSuperAdmin)
                            <div class="inline-flex items-center justify-end gap-1.5">
                                <a href="{{ route('super-admin.company-admins.edit', $admin) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] hover:bg-slate-200 border border-slate-300 transition">
                                    Edit Super Admin
                                </a>
                            </div>
                        @else
                            <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                <a href="{{ route('super-admin.company-admins.edit', $admin) }}"
                                   class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] hover:bg-slate-200 border border-slate-300 transition">
                                    Edit
                                </a>

                                <button type="button"
                                    onclick='openAdminResetModal(@json($admin->id), @json($admin->name), @json($admin->email), @json(route("super-admin.company-admins.reset-password", $admin)))'
                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-[#0F172A] hover:bg-slate-50 border border-slate-300 transition cursor-pointer">
                                    Reset Password
                                </button>

                                @if($admin->status === 'ACTIVE')
                                    <form method="POST" action="{{ route('super-admin.company-admins.deactivate', $admin) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition cursor-pointer">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('super-admin.company-admins.activate', $admin) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition cursor-pointer">
                                            Activate
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('super-admin.company-admins.destroy', $admin) }}" class="inline"
                                      onsubmit="return confirm('Delete Company Admin {{ $admin->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No Company Admins found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">{{ $admins->links() }}</div>

@php
    $reopenResetModal = $errors->any() && old('reset_user_id');
@endphp

<!-- Reset Password Modal -->
<div id="admin-reset-modal" role="dialog" aria-modal="true" class="fixed inset-0 z-50 flex items-center justify-center p-4 {{ $reopenResetModal ? '' : 'hidden' }}">
    <div onclick="closeAdminResetModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm"></div>
    <div class="relative z-10 w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-[#0B1F3A] text-white flex items-center justify-between border-b-2 border-[#D9480F]">
            <div>
                <h3 class="text-base font-bold">Reset Company Admin Password</h3>
                <p class="text-xs text-slate-300">Set a new password and sign out active sessions.</p>
            </div>
            <button type="button" onclick="closeAdminResetModal()" class="p-1.5 rounded-lg text-slate-400 hover:text-white cursor-pointer">&times;</button>
        </div>
        <form id="admin-reset-form" method="POST" action="{{ $reopenResetModal ? route('super-admin.company-admins.reset-password', old('reset_user_id')) : '' }}" data-no-password-manager="true" autocomplete="off" class="p-6 space-y-4" novalidate>
            @csrf @method('PATCH')
            <input type="hidden" name="reset_user_id" id="admin_reset_user_id" value="{{ old('reset_user_id') }}">
            <input type="hidden" name="reset_user_name" id="admin_reset_user_name_input" value="{{ old('reset_user_name') }}">
            <input type="hidden" name="reset_user_email" id="admin_reset_user_email_input" value="{{ old('reset_user_email') }}">

            <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-200">
                <p id="admin-reset-name" class="text-sm font-bold text-[#0F172A]">{{ old('reset_user_name') }}</p>
                <p id="admin-reset-email" class="text-xs text-slate-500">{{ old('reset_user_email') }}</p>
            </div>

            @include('partials.password-input', ['name' => 'password', 'id' => 'admin_reset_password', 'label' => 'New Password', 'required' => true, 'autocomplete' => 'one-time-code'])
            @include('partials.password-input', ['name' => 'password_confirmation', 'id' => 'admin_reset_password_confirmation', 'label' => 'Confirm New Password', 'required' => true, 'autocomplete' => 'one-time-code', 'matchTarget' => 'admin_reset_password'])

            <div class="flex justify-end gap-2.5 pt-2 border-t border-slate-200">
                <button type="button" onclick="closeAdminResetModal()" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-600 cursor-pointer">Cancel</button>
                <button type="submit" class="btn-primary px-5 py-2 text-white text-sm font-semibold rounded-lg cursor-pointer">Update Password</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAdminResetModal(userId, userName, userEmail, actionUrl) {
        const modal = document.getElementById('admin-reset-modal');
        const form = document.getElementById('admin-reset-form');
        form.action = actionUrl;
        document.getElementById('admin_reset_user_id').value = userId;
        document.getElementById('admin_reset_user_name_input').value = userName;
        document.getElementById('admin_reset_user_email_input').value = userEmail;
        document.getElementById('admin-reset-name').textContent = userName;
        document.getElementById('admin-reset-email').textContent = userEmail;
        ['admin_reset_password', 'admin_reset_password_confirmation'].forEach((id) => {
            const input = document.getElementById(id);
            if (input) {
                input.value = '';
                input.type = 'password';
            }
        });
        modal.classList.remove('hidden');
        setTimeout(() => {
            document.getElementById('admin_reset_password')?.focus();
        }, 50);
    }
    function closeAdminResetModal() {
        document.getElementById('admin-reset-modal')?.classList.add('hidden');
    }
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeAdminResetModal();
    });
</script>
@endsection
