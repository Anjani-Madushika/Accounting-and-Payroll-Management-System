@props(['theme' => 'dark'])

@php
    $isLight = $theme === 'light';
    $primaryStroke = $isLight ? '#0B1F3A' : '#FFFFFF';
    $secondaryStroke = $isLight ? '#64748B' : '#94A3B8';
    $navyGradId = 'cl_navy_' . uniqid();
    $orangeGradId = 'cl_orange_' . uniqid();
@endphp

<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $navyGradId }}" x1="2" y1="2" x2="38" y2="38" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#173A69" />
            <stop offset="100%" stop-color="#091A32" />
        </linearGradient>
        <linearGradient id="{{ $orangeGradId }}" x1="9" y1="9" x2="31" y2="20" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#FB923C" />
            <stop offset="55%" stop-color="#EA580C" />
            <stop offset="100%" stop-color="#C2410C" />
        </linearGradient>
    </defs>

    @if($isLight)
        <rect x="0.5" y="0.5" width="39" height="39" rx="10" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="1" />
    @else
        <rect x="0.5" y="0.5" width="39" height="39" rx="10" fill="url(#{{ $navyGradId }})" stroke="#1E4477" stroke-width="1" />
    @endif

    <!-- Bottom Ledger Plane (Foundation Layer) -->
    <path
        d="M9.5 24.55L19.1 29.18C19.67 29.45 20.33 29.45 20.9 29.18L30.5 24.55"
        stroke="{{ $secondaryStroke }}"
        stroke-width="2.7"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    <!-- Middle Ledger Plane (Core Layer) -->
    <path
        d="M9.5 18.75L19.1 23.38C19.67 23.65 20.33 23.65 20.9 23.38L30.5 18.75"
        stroke="{{ $primaryStroke }}"
        stroke-width="2.7"
        stroke-linecap="round"
        stroke-linejoin="round"
    />

    <!-- Top Active Isometric Ledger Sheet (Burnt Orange Accent) -->
    <path
        fill="url(#{{ $orangeGradId }})"
        d="M18.6 9.6Q20 8.9 21.4 9.6L29.6 13.5Q31 14.2 29.6 14.9L21.4 18.8Q20 19.5 18.6 18.8L10.4 14.9Q9 14.2 10.4 13.5Z"
    />
</svg>
