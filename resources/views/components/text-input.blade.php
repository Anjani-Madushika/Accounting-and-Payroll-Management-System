@props(['disabled' => false])

@php
    $customClass = $attributes->get('class', '');
    $hasLeftPadding = preg_match('/\b(p|px|pl)-/', $customClass) === 1;
    $hasRightPadding = preg_match('/\b(p|px|pr)-/', $customClass) === 1;
    $hasVerticalPadding = preg_match('/\b(p|py|pt|pb)-/', $customClass) === 1;
    $defaultPadding = trim(
        ($hasLeftPadding ? '' : 'pl-3.5') . ' ' .
        ($hasRightPadding ? '' : 'pr-3.5') . ' ' .
        ($hasVerticalPadding ? '' : 'py-2.5')
    );
@endphp

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border border-slate-300 bg-white text-[#0B1F3A] placeholder:text-slate-400 focus:bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#D9480F]/20 focus:outline-none rounded-xl shadow-xs text-sm transition ' . $defaultPadding]) }}>
