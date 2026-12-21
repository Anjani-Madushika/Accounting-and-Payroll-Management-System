<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 bg-[#D9480F] hover:bg-[#B83B0B] active:bg-[#9A3412] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-wider shadow-sm hover:shadow-md focus:outline-none focus:ring-0 focus-visible:outline-none transition-all duration-200 cursor-pointer']) }}>
    {{ $slot }}
</button>
