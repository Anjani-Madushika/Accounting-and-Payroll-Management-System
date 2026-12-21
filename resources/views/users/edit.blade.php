@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="max-w-xl bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-200">
        <h3 class="text-base font-bold text-[#0F172A]">Edit Team Member</h3>
        <p class="text-xs text-slate-500 mt-1">
            Update profile, role assignment, or account status for <strong class="text-[#0F172A]">{{ $user->name }}</strong>.
        </p>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}" data-no-password-manager="true" autocomplete="off" class="space-y-5" novalidate>
        @csrf
        @method('PUT')

        <div>
            <label for="edit_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">Full Name</label>
            <input type="text" id="edit_name" name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="100"
                class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-[#0B1F3A] focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
            @error('name') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="edit_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">Email Address</label>
            <input type="email" id="edit_email" name="email" value="{{ old('email', $user->email) }}" required
                data-validate-email="true"
                class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-[#0B1F3A] focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
            <p data-email-feedback="edit_email" class="text-xs mt-1.5 hidden"></p>
            @error('email') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="edit_role" class="block text-sm font-medium text-[#0F172A] mb-1.5">Role</label>
                <select id="edit_role" name="role" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#1E3A8A]/15 focus:border-[#0F172A] outline-none transition">
                    <option value="ACCOUNTANT" {{ old('role', $user->role) === 'ACCOUNTANT' ? 'selected' : '' }}>ACCOUNTANT</option>
                    <option value="HR" {{ old('role', $user->role) === 'HR' ? 'selected' : '' }}>HR</option>
                    <option value="USER" {{ old('role', $user->role) === 'USER' ? 'selected' : '' }}>USER</option>
                </select>
                @error('role') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="edit_status" class="block text-sm font-medium text-[#0F172A] mb-1.5">Status</label>
                <select id="edit_status" name="status" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#1E3A8A]/15 focus:border-[#0F172A] outline-none transition">
                    <option value="ACTIVE" {{ old('status', $user->status) === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
                    <option value="INACTIVE" {{ old('status', $user->status) === 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
                </select>
                @error('status') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-500 mb-3">Leave password blank if you do not want to change it.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @include('partials.password-input', [
                    'name' => 'password',
                    'id' => 'edit_password',
                    'label' => 'New Password',
                    'required' => false,
                    'autocomplete' => 'new-password',
                ])

                @include('partials.password-input', [
                    'name' => 'password_confirmation',
                    'id' => 'edit_password_confirmation',
                    'label' => 'Confirm Password',
                    'required' => false,
                    'autocomplete' => 'new-password',
                    'matchTarget' => 'edit_password',
                ])
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-3 border-t border-slate-200">
            <a href="{{ route('users.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-[#0F172A] transition">
                Cancel
            </a>
            <button type="submit" class="btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                <span>Update User</span>
            </button>
        </div>
    </form>
</div>
@endsection
