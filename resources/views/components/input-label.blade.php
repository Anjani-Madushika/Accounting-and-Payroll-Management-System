@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-xs text-[#0B1F3A] tracking-wide']) }}>
    {{ $value ?? $slot }}
</label>
