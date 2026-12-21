@extends('layouts.app')

@section('title', 'Company Settings')

@section('content')
<div class="max-w-3xl bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
    <div class="mb-6 pb-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h3 class="text-base sm:text-lg font-bold text-[#0F172A]">Company Profile &amp; Settings</h3>
            <p class="text-xs text-slate-500 mt-1">
                Update your organization's logo, contact details, website, and legal display name.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $company->status === 'ACTIVE' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $company->status === 'ACTIVE' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                {{ $company->status }}
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700 flex items-start gap-2.5" role="alert">
            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <p class="font-semibold text-rose-800">Could not update company profile</p>
                <p class="mt-0.5">Please check the highlighted fields below and try again.</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('company.profile.update') }}" enctype="multipart/form-data" class="space-y-6" novalidate>
        @csrf
        @method('PUT')

        <!-- Company Logo Section -->
        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
            <label for="company_logo" class="block text-sm font-medium text-[#0F172A]">Company Logo</label>
            <div class="mt-3 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="w-20 h-20 rounded-xl bg-white border border-slate-300 flex items-center justify-center overflow-hidden shrink-0">
                    @if($company->logo_url)
                        <img id="company-logo-preview" src="{{ $company->logo_url }}" alt="{{ $company->name }} Logo" class="w-full h-full object-contain p-1">
                        <span id="company-logo-initials" class="text-lg font-extrabold text-[#0F172A] hidden">
                            {{ strtoupper(mb_substr($company->name, 0, 2)) }}
                        </span>
                    @else
                        <img id="company-logo-preview" src="" alt="Company Logo Preview" class="w-full h-full object-contain p-1 hidden">
                        <span id="company-logo-initials" class="text-lg font-extrabold text-[#0F172A]">
                            {{ strtoupper(mb_substr($company->name, 0, 2)) }}
                        </span>
                    @endif
                </div>

                <div class="flex-1 min-w-0 space-y-2">
                    <input type="file"
                           id="company_logo"
                           name="logo"
                           accept="image/png,image/jpeg,image/jpg,image/webp"
                           onchange="previewCompanyLogo(this)"
                           class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-white file:text-[#0F172A] hover:file:bg-slate-100 cursor-pointer">
                    <p class="text-[11px] text-slate-500">JPG, JPEG, PNG, or WEBP (Max 2 MB). Recommended square or horizontal logo.</p>

                    @if($company->logo_path)
                        <label for="remove_logo" class="inline-flex items-center gap-2 text-xs text-rose-700 font-medium cursor-pointer pt-1">
                            <input type="checkbox"
                                   id="remove_logo"
                                   name="remove_logo"
                                   value="1"
                                   {{ old('remove_logo') ? 'checked' : '' }}
                                   onchange="toggleRemoveCompanyLogo(this)"
                                   class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                            <span>Remove current logo</span>
                        </label>
                    @endif

                    @error('logo')
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Organization Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="company_name" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company Name</label>
                <input type="text"
                       id="company_name"
                       name="name"
                       value="{{ old('name', $company->name) }}"
                       required
                       minlength="2"
                       maxlength="150"
                       placeholder="Apex Holdings (Pvt) Ltd"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
                @error('name')
                    <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="company_registration_number" class="block text-sm font-medium text-[#0F172A] mb-1.5">Registration Number</label>
                <input type="text"
                       id="company_registration_number"
                       value="{{ $company->registration_number ?? 'Not specified' }}"
                       disabled
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-200 bg-slate-100 text-slate-500 text-sm cursor-not-allowed">
                <p class="text-[11px] text-slate-400 mt-1">Registration number is locked for compliance.</p>
            </div>

            <div>
                <label for="company_email" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company Email</label>
                <input type="email"
                       id="company_email"
                       name="email"
                       value="{{ old('email', $company->email) }}"
                       required
                       placeholder="info@company.com"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
                @error('email')
                    <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="company_phone" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company Contact Number</label>
                <input type="text"
                       id="company_phone"
                       name="phone"
                       value="{{ old('phone', $company->phone) }}"
                       required
                       placeholder="+94 11 234 5678"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
                @error('phone')
                    <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="company_website" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company Website <span class="text-xs font-normal text-slate-400">(Optional)</span></label>
                <input type="url"
                       id="company_website"
                       name="website"
                       value="{{ old('website', $company->website) }}"
                       maxlength="255"
                       placeholder="https://www.company.com"
                       class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('website') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">
                @error('website')
                    <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="company_address" class="block text-sm font-medium text-[#0F172A] mb-1.5">Company Address</label>
                <textarea id="company_address"
                          name="address"
                          rows="2"
                          required
                          minlength="3"
                          maxlength="255"
                          placeholder="No. 45, Galle Road, Colombo 03"
                          class="w-full px-4 py-2.5 rounded-lg border {{ $errors->has('address') ? 'border-rose-400' : 'border-slate-300' }} bg-white text-sm text-slate-800 focus:ring-4 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A] outline-none transition">{{ old('address', $company->address) }}</textarea>
                @error('address')
                    <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('dashboard') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-[#0F172A] transition">
                Back to Dashboard
            </a>
            <button type="submit"
                    class="btn-primary w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 text-white text-sm font-semibold rounded-lg transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
                <span>Save Company Profile</span>
            </button>
        </div>
    </form>
</div>

<script>
    const originalLogoSrc = @json($company->logo_url);

    function previewCompanyLogo(input) {
        const img = document.getElementById('company-logo-preview');
        const initials = document.getElementById('company-logo-initials');
        const removeCheckbox = document.getElementById('remove_logo');

        if (input.files && input.files[0]) {
            if (removeCheckbox) removeCheckbox.checked = false;
            const reader = new FileReader();
            reader.onload = (e) => {
                img.src = e.target.result;
                img.classList.remove('hidden');
                initials.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function toggleRemoveCompanyLogo(checkbox) {
        const img = document.getElementById('company-logo-preview');
        const initials = document.getElementById('company-logo-initials');
        const fileInput = document.getElementById('company_logo');

        if (checkbox.checked) {
            if (fileInput) fileInput.value = '';
            img.classList.add('hidden');
            initials.classList.remove('hidden');
        } else if (originalLogoSrc) {
            img.src = originalLogoSrc;
            img.classList.remove('hidden');
            initials.classList.add('hidden');
        }
    }
</script>
@endsection
