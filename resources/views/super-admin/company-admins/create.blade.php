@extends('layouts.app')

@section('title', 'Admin Account Creation')

@section('content')
<div class="max-w-2xl bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h3 class="text-base font-bold text-[#0F172A]">Create Company Admin Account</h3>
            <p class="text-xs text-slate-500 mt-1">Assign a primary Company Admin account to a registered company.</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-bold bg-[#D9480F] text-white self-start">
            Role &ndash; Admin
        </span>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700" role="alert">
            <p class="font-semibold text-rose-800">Please fix the highlighted errors below.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('super-admin.company-admins.store') }}" data-no-password-manager="true" autocomplete="off" class="space-y-5" novalidate>
        @csrf

        <div>
            <label for="admin_company_id" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company <span class="text-rose-500">*</span></label>
            <select id="admin_company_id" name="company_id" required class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('company_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                <option value="">— Select Company —</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}" {{ (string) old('company_id', $preselectedCompanyId) === (string) $company->id ? 'selected' : '' }}>
                        {{ $company->name }} ({{ $company->status }})
                    </option>
                @endforeach
            </select>
            @error('company_id') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="admin_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                <input type="text" id="admin_name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100"
                       autocomplete="name"
                       placeholder="Kasun Perera"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                @error('name') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="admin_phone" class="block text-sm font-medium text-[#0F172A] mb-1.5">Phone Number <span class="text-rose-500">*</span></label>
                <input type="tel" id="admin_phone" name="phone" value="{{ old('phone') }}" required maxlength="40"
                       autocomplete="tel"
                       placeholder="+94 77 123 4567"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                @error('phone') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="admin_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">Email <span class="text-rose-500">*</span></label>
                <input type="email" id="admin_email" name="email" value="{{ old('email') }}" required data-validate-email="true"
                       autocomplete="email"
                       placeholder="admin@company.com"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 outline-none">
                <p data-email-feedback="admin_email" class="text-xs mt-1.5 hidden"></p>
                @error('email') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @include('partials.password-input', ['name' => 'password', 'id' => 'create_admin_password', 'label' => 'Password', 'required' => true, 'autocomplete' => 'new-password'])
            @include('partials.password-input', ['name' => 'password_confirmation', 'id' => 'create_admin_password_confirmation', 'label' => 'Confirm Password', 'required' => true, 'autocomplete' => 'new-password', 'matchTarget' => 'create_admin_password'])
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="admin_role_display" class="block text-sm font-medium text-[#0F172A] mb-1.5">Role</label>
                <input type="text" id="admin_role_display" value="Admin (ADMIN)" readonly
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-sm font-semibold text-[#0F172A] outline-none cursor-not-allowed">
            </div>

            <div>
                <label for="admin_status" class="block text-sm font-medium text-[#0F172A] mb-1.5">Account Status</label>
                <select id="admin_status" name="status" class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
                    <option value="ACTIVE" {{ old('status', 'ACTIVE') === 'ACTIVE' ? 'selected' : '' }}>ACTIVE</option>
                    <option value="INACTIVE" {{ old('status') === 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
                </select>
                @error('status') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center gap-3 pt-3 border-t border-slate-200">
            <a href="{{ route('super-admin.company-admins.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50">Cancel</a>
            <button type="submit" class="btn-primary w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 text-white text-sm font-semibold rounded-lg cursor-pointer">Create Admin Account</button>
        </div>
    </form>
</div>
@endsection
