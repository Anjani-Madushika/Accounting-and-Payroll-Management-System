@extends('layouts.app')

@section('title', 'Super Admin Profile')

@section('content')
<div class="max-w-xl bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-200">
        <h3 class="text-base font-bold text-[#0F172A]">Edit Super Admin Profile</h3>
        <p class="text-xs text-slate-500 mt-1">Update your platform administrator name, email, or password.</p>
    </div>

    <form method="POST" action="{{ route('super-admin.profile.update') }}" class="space-y-5" novalidate>
        @csrf
        @method('PUT')

        <div>
            <label for="sa_profile_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">Full Name</label>
            <input type="text" id="sa_profile_name" name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="100"
                   class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
            @error('name') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sa_profile_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">Email Address</label>
            <input type="email" id="sa_profile_email" name="email" value="{{ old('email', $user->email) }}" required data-validate-email="true"
                   class="w-full px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-800 outline-none">
            <p data-email-feedback="sa_profile_email" class="text-xs mt-1.5 hidden"></p>
            @error('email') <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="border-t border-slate-200 pt-4">
            <p class="text-xs text-slate-500 mb-3">Leave password blank if you do not want to change it.</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @include('partials.password-input', ['name' => 'password', 'id' => 'sa_profile_password', 'label' => 'New Password', 'required' => false, 'autocomplete' => 'new-password'])
                @include('partials.password-input', ['name' => 'password_confirmation', 'id' => 'sa_profile_password_confirmation', 'label' => 'Confirm Password', 'required' => false, 'autocomplete' => 'new-password', 'matchTarget' => 'sa_profile_password'])
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-3 border-t border-slate-200">
            <a href="{{ route('dashboard') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50">Back</a>
            <button type="submit" class="btn-primary px-6 py-2.5 text-white text-sm font-semibold rounded-lg cursor-pointer">Save Changes</button>
        </div>
    </form>
</div>
@endsection
