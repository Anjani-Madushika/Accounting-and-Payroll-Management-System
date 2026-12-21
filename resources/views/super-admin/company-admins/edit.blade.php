@extends('layouts.app')

@php
    $isSuperAdmin = $user->isSuperAdmin();
@endphp

@section('title', $isSuperAdmin ? 'Edit Super Admin' : 'Edit Company Admin')

@section('content')
<div class="max-w-2xl bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-base font-bold text-[#0F172A]">
                {{ $isSuperAdmin ? 'Edit Super Admin' : 'Edit Company Admin' }} &mdash; {{ $user->name }}
            </h3>
            <p class="text-xs text-slate-500 mt-1">
                {{ $isSuperAdmin
                    ? 'Update your Super Admin profile, phone number, or password.'
                    : 'Update profile, phone number, assigned company, account status, or password.' }}
            </p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold {{ $isSuperAdmin ? 'bg-[#0B1F3A]' : 'bg-[#D9480F]' }} text-white self-start">
            {{ $isSuperAdmin ? 'Role – Super Admin' : 'Role – Admin' }}
        </span>
    </div>

    <form method="POST" action="{{ route('super-admin.company-admins.update', $user) }}" @if(!$isSuperAdmin) data-no-password-manager="true" autocomplete="off" @endif class="space-y-5" novalidate>
        @csrf
        @method('PUT')

        @if(!$isSuperAdmin)
            <div>
                <label for="edit_admin_company_id" class="block text-sm font-medium text-[#0F172A] mb-1.5">Assigned Company <span class="text-rose-500">*</span></label>
                <select id="edit_admin_company_id" name="company_id" required class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
                    <option value="">— Select Company —</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ (string) old('company_id', $user->company_id) === (string) $company->id ? 'selected' : '' }}>
                            {{ $company->name }} ({{ $company->status }})
                        </option>
                    @endforeach
                </select>
                @error('company_id') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="edit_admin_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                <input type="text" id="edit_admin_name" name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="100"
                       autocomplete="name"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                @error('name') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="edit_admin_phone" class="block text-sm font-medium text-[#0F172A] mb-1.5">
                    Phone Number @if(!$isSuperAdmin)<span class="text-rose-500">*</span>@endif
                </label>
                <input type="tel" id="edit_admin_phone" name="phone" value="{{ old('phone', $user->phone) }}"
                       {{ $isSuperAdmin ? '' : 'required' }} maxlength="40"
                       autocomplete="tel"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                @error('phone') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="edit_admin_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">Email <span class="text-rose-500">*</span></label>
                <input type="email" id="edit_admin_email" name="email" value="{{ old('email', $user->email) }}" required data-validate-email="true"
                       autocomplete="email"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                <p data-email-feedback="edit_admin_email" class="text-xs mt-1.5 hidden"></p>
                @error('email') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-[#0F172A] mb-1.5">Role</label>
                <input type="text" value="{{ $isSuperAdmin ? 'Super Admin (SUPER_ADMIN)' : 'Admin (ADMIN)' }}" readonly
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-sm font-semibold text-[#0F172A] outline-none cursor-not-allowed">
            </div>

            <div>
                <label for="edit_admin_status" class="block text-sm font-medium text-[#0F172A] mb-1.5">Status</label>
                @if($isSuperAdmin)
                    <input type="hidden" name="status" value="ACTIVE">
                    <input type="text" value="ACTIVE" readonly
                           class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-sm font-semibold text-[#0F172A] outline-none cursor-not-allowed">
                @else
                    <select id="edit_admin_status" name="status" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
                        <option value="ACTIVE" {{ old('status', $user->status) === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
                        <option value="INACTIVE" {{ old('status', $user->status) === 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
                    </select>
                @endif
                @error('status') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-500 mb-3">Leave password blank if you do not want to change it.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @include('partials.password-input', ['name' => 'password', 'id' => 'edit_admin_password', 'label' => 'New Password', 'required' => false, 'autocomplete' => 'new-password'])
                @include('partials.password-input', ['name' => 'password_confirmation', 'id' => 'edit_admin_password_confirmation', 'label' => 'Confirm Password', 'required' => false, 'autocomplete' => 'new-password', 'matchTarget' => 'edit_admin_password'])
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-3 border-t border-slate-200">
            <a href="{{ route('super-admin.company-admins.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="btn-primary w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 text-white text-sm font-semibold rounded-lg cursor-pointer">
                {{ $isSuperAdmin ? 'Update Super Admin' : 'Update Company Admin' }}
            </button>
        </div>
    </form>
</div>
@endsection
