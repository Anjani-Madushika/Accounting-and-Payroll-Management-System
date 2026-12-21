@php
    $inputId = $id ?? $name;
    $isRequired = $required ?? true;
    $matchTarget = $matchTarget ?? null;
    $autocomplete = $autocomplete ?? 'off';
    $placeholder = $placeholder ?? '••••••••';
    $withLeadingIcon = $withLeadingIcon ?? false;
@endphp

<div>
    <label for="{{ $inputId }}" class="block text-sm font-medium text-[#0F172A] mb-1.5">{{ $label }}</label>
    <div class="relative">
        @if($withLeadingIcon)
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
            </span>
        @endif

        <input
            type="password"
            id="{{ $inputId }}"
            name="{{ $name }}"
            data-password-field="true"
            autocomplete="{{ $autocomplete }}"
            data-lpignore="true"
            data-1p-ignore="true"
            placeholder="{{ $placeholder }}"
            {{ $isRequired ? 'required' : '' }}
            class="w-full {{ $withLeadingIcon ? 'pl-10' : 'px-4' }} pr-11 py-2.5 rounded-lg border {{ $errors->has($name) ? 'border-rose-400 focus:ring-rose-500/20 focus:border-rose-500' : 'border-slate-300 focus:ring-[#D9480F]/20 focus:border-[#0B1F3A]' }} bg-white focus:ring-4 outline-none text-sm text-[#0B1F3A] placeholder:text-slate-400 transition"
        >

        <button
            type="button"
            data-toggle-password="{{ $inputId }}"
            aria-label="Show password"
            title="Show password"
            class="absolute inset-y-1.5 right-1.5 flex items-center px-2.5 rounded-md text-slate-400 hover:text-[#D9480F] hover:bg-orange-50 focus:outline-none transition cursor-pointer"
        >
            {{-- Slashed eye icon (default: password is hidden) --}}
            <svg data-eye-hidden class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
            </svg>
            {{-- Open eye icon (when password is visible) --}}
            <svg data-eye-visible class="w-[18px] h-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </button>
    </div>

    @error($name)
        <p class="text-rose-600 text-xs font-medium mt-1.5">{{ $message }}</p>
    @enderror
</div>
