@props(['disabled' => false, 'id' => null])

@php
    $customClass = $attributes->get('class', '');
    $hasHorizontalPadding = preg_match('/\b(p|px|pl)-/', $customClass) === 1;
    $hasVerticalPadding = preg_match('/\b(p|py|pt|pb)-/', $customClass) === 1;
    $defaultPadding = trim(($hasHorizontalPadding ? '' : 'pl-3.5') . ' ' . ($hasVerticalPadding ? '' : 'py-2.5') . ' pr-11');
@endphp

<div x-data="{ show: false }" class="relative mt-1.5">
    <input
        @disabled($disabled)
        :type="show ? 'text' : 'password'"
        type="password"
        @if($id) id="{{ $id }}" @endif
        {{ $attributes->merge(['class' => 'border border-slate-300 bg-white text-[#0B1F3A] placeholder:text-slate-400 focus:bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#D9480F]/20 focus:outline-none rounded-xl shadow-xs text-sm transition block w-full ' . $defaultPadding]) }}
    >

    <button
        type="button"
        @click="show = !show"
        @if($id) data-toggle-password="{{ $id }}" @endif
        :aria-label="show ? 'Hide password' : 'Show password'"
        :title="show ? 'Hide password' : 'Show password'"
        aria-label="Show password"
        title="Show password"
        class="absolute inset-y-1.5 right-1.5 flex items-center px-2.5 rounded-lg text-slate-400 hover:text-[#D9480F] hover:bg-orange-50 focus:outline-none focus:ring-0 transition cursor-pointer"
    >
        {{-- Slashed eye icon (default: password is hidden) --}}
        <svg :class="{ 'hidden': show }" data-eye-hidden class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
        </svg>
        {{-- Open eye icon (when password is visible) --}}
        <svg :class="{ 'hidden': !show }" data-eye-visible class="w-[18px] h-[18px] hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
    </button>
</div>
