@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 sm:gap-4 mb-6">
    <form method="GET" action="{{ route('users.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto">
        <div class="relative flex-1 sm:flex-initial">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </span>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Search name or email..."
                class="pl-10 pr-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-[#0B1F3A] placeholder:text-slate-400 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none w-full sm:w-72 transition">
        </div>
        <div class="flex items-center gap-2">
            <button type="submit" class="btn-navy flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                <span>Search</span>
            </button>
            @if(request('search'))
                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-[#0F172A] hover:bg-slate-50 transition">
                    Clear
                </a>
            @endif
        </div>
    </form>

    <a href="{{ route('users.create') }}"
       class="btn-primary w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-lg transition shrink-0">
        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        <span>Add New User</span>
    </a>
</div>

<!-- Mobile User Cards (< md) -->
<div class="md:hidden space-y-3.5">
    @forelse($users as $user)
        @php
            $roleClass = $user->role === 'ADMIN'
                ? 'bg-[#0B1F3A] text-white border border-[#0B1F3A]'
                : ($user->role === 'ACCOUNTANT'
                    ? 'bg-[#D9480F] text-white border border-[#B83B0B]'
                    : ($user->role === 'HR'
                        ? 'bg-orange-50 text-[#B83B0B] border border-orange-200'
                        : 'bg-white text-slate-700 border border-slate-300'));
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-4 space-y-3.5">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-[#0F172A] truncate">{{ $user->name }}</h3>
                    <p class="text-xs text-slate-500 truncate mt-0.5">{{ $user->email }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold shrink-0
                    {{ $user->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                    {{ $user->status }}
                </span>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-[11px] font-medium text-slate-500">Role</span>
                <span class="px-2.5 py-0.5 rounded-md text-[11px] font-semibold {{ $roleClass }}">
                    {{ $user->role }}
                </span>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                @if($user->isAdmin())
                    <span class="col-span-2 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-medium bg-slate-50 text-slate-500 border border-slate-200">
                        Managed by Super Admin
                    </span>
                @else
                    <a href="{{ route('users.edit', $user) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] hover:bg-slate-200 border border-slate-300 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                        </svg>
                        <span>Edit</span>
                    </a>

                    <button type="button"
                        onclick='openResetPasswordModal(@json($user->id), @json($user->name), @json($user->email), @json(route("users.reset-password", $user)))'
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-white text-[#0F172A] hover:bg-slate-50 border border-slate-300 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-[#D9480F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                        </svg>
                        <span>Reset Password</span>
                    </button>

                    @if($user->status === 'ACTIVE')
                        <form method="POST" action="{{ route('users.deactivate', $user) }}" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold transition cursor-pointer bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300">
                                Deactivate
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('users.activate', $user) }}" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold transition cursor-pointer bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                                Activate
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('users.destroy', $user) }}" class="w-full"
                          onsubmit="return confirm('Are you sure you want to delete this user?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                            Delete
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 px-6 py-10 text-center text-sm text-slate-500">
            No users found in your company.
        </div>
    @endforelse
</div>

<!-- Desktop Table (>= md) -->
<div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead class="bg-[#0B1F3A] text-white uppercase text-[11px] font-semibold tracking-wider border-b border-[#16345C]">
                <tr>
                    <th class="px-6 py-3.5">Name</th>
                    <th class="px-6 py-3.5">Email</th>
                    <th class="px-6 py-3.5">Role</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 font-semibold text-[#0F172A]">{{ $user->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-1 rounded-md text-xs font-semibold
                            {{ $user->role === 'ADMIN' ? 'bg-[#0B1F3A] text-white border border-[#0B1F3A]' : ($user->role === 'ACCOUNTANT' ? 'bg-[#D9480F] text-white border border-[#B83B0B]' : ($user->role === 'HR' ? 'bg-orange-50 text-[#B83B0B] border border-orange-200' : 'bg-white text-slate-700 border border-slate-300')) }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold
                            {{ $user->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $user->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($user->isAdmin())
                            <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium bg-slate-50 text-slate-500 border border-slate-200">
                                Managed by Super Admin
                            </span>
                        @else
                            <div class="inline-flex items-center justify-end gap-2 flex-wrap">
                                <a href="{{ route('users.edit', $user) }}"
                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-[#0F172A] hover:bg-slate-200 border border-slate-300 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>

                                <button type="button"
                                    onclick='openResetPasswordModal(@json($user->id), @json($user->name), @json($user->email), @json(route("users.reset-password", $user)))'
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-[#0F172A] hover:bg-slate-50 border border-slate-300 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-[#D9480F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                                    </svg>
                                    <span>Reset Password</span>
                                </button>

                                @if($user->status === 'ACTIVE')
                                    <form method="POST" action="{{ route('users.deactivate', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300">
                                            Deactivate
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('users.activate', $user) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200">
                                            Activate
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 transition cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No users found in your company.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5">
    {{ $users->links() }}
</div>

@php
    $reopenResetModal = $errors->any() && old('reset_user_id');
@endphp

<!-- Reset Password Modal -->
<div id="reset-password-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="reset-modal-title"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 {{ $reopenResetModal ? '' : 'hidden' }}">
    <!-- Backdrop -->
    <div onclick="closeResetPasswordModal()" class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm transition-opacity"></div>

    <!-- Modal Card -->
    <div class="relative z-10 w-full max-w-md max-h-[90vh] overflow-y-auto bg-white rounded-2xl border border-slate-200 shadow-2xl">
        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b-2 border-[#D9480F] flex items-start justify-between gap-4 bg-[#0B1F3A] text-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-[#132F54] text-[#D9480F] border border-[#1E4477] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                    </svg>
                </div>
                <div>
                    <h3 id="reset-modal-title" class="text-base font-bold text-white">Reset User Password</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Set a new password for this account.</p>
                </div>
            </div>
            <button type="button" onclick="closeResetPasswordModal()" aria-label="Close modal"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="reset-password-form"
              method="POST"
              action="{{ $reopenResetModal ? route('users.reset-password', old('reset_user_id')) : '' }}"
              data-no-password-manager="true"
              autocomplete="off"
              class="p-5 sm:p-6 space-y-5" novalidate>
            @csrf
            @method('PATCH')

            <input type="hidden" name="reset_user_id" id="reset_user_id" value="{{ old('reset_user_id') }}">
            <input type="hidden" name="reset_user_name" id="reset_user_name_input" value="{{ old('reset_user_name') }}">
            <input type="hidden" name="reset_user_email" id="reset_user_email_input" value="{{ old('reset_user_email') }}">

            <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-200 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p id="reset-modal-user-name" class="text-sm font-bold text-[#0F172A] truncate">{{ old('reset_user_name') }}</p>
                    <p id="reset-modal-user-email" class="text-xs text-slate-500 truncate">{{ old('reset_user_email') }}</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-white text-[#0F172A] border border-slate-200 shrink-0">
                    Password Reset
                </span>
            </div>

            @include('partials.password-input', [
                'name' => 'password',
                'id' => 'reset_password',
                'label' => 'New Password',
                'required' => true,
                'autocomplete' => 'one-time-code',
                'withLeadingIcon' => true,
            ])

            @include('partials.password-input', [
                'name' => 'password_confirmation',
                'id' => 'reset_password_confirmation',
                'label' => 'Confirm New Password',
                'required' => true,
                'autocomplete' => 'one-time-code',
                'matchTarget' => 'reset_password',
                'withLeadingIcon' => true,
            ])

            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 sm:gap-3 pt-3 border-t border-slate-200">
                <button type="button" onclick="closeResetPasswordModal()"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-[#0F172A] transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Update Password</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function resetModalPasswordField(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.value = '';
        input.type = 'password';
        input.setCustomValidity('');

        const toggleBtn = document.querySelector(`[data-toggle-password="${inputId}"]`);
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-label', 'Show password');
            toggleBtn.setAttribute('title', 'Show password');
            const hiddenEye = toggleBtn.querySelector('[data-eye-hidden]');
            const visibleEye = toggleBtn.querySelector('[data-eye-visible]');
            if (hiddenEye && visibleEye) {
                hiddenEye.classList.remove('hidden');
                visibleEye.classList.add('hidden');
            }
        }

        const matchFeedback = document.querySelector(`[data-match-feedback="${inputId}"]`);
        if (matchFeedback) {
            matchFeedback.classList.add('hidden');
            matchFeedback.textContent = '';
        }
    }

    function openResetPasswordModal(userId, userName, userEmail, actionUrl) {
        const modal = document.getElementById('reset-password-modal');
        const form = document.getElementById('reset-password-form');
        if (!modal || !form) return;

        form.action = actionUrl;
        document.getElementById('reset_user_id').value = userId;
        document.getElementById('reset_user_name_input').value = userName;
        document.getElementById('reset_user_email_input').value = userEmail;
        document.getElementById('reset-modal-user-name').textContent = userName;
        document.getElementById('reset-modal-user-email').textContent = userEmail;

        resetModalPasswordField('reset_password');
        resetModalPasswordField('reset_password_confirmation');

        modal.querySelectorAll('p.text-rose-500, p.text-red-500').forEach((el) => el.remove());

        modal.classList.remove('hidden');
        setTimeout(() => {
            document.getElementById('reset_password')?.focus();
        }, 50);
    }

    function closeResetPasswordModal() {
        const modal = document.getElementById('reset-password-modal');
        if (!modal) return;
        modal.classList.add('hidden');
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeResetPasswordModal();
        }
    });
</script>
@endsection
