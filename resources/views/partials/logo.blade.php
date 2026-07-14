{{-- City Inmobiliaria logo + divider + property name (header composition per brief).
     variant 'white' → full version: two-line property name (footer, preloader)
     variant 'auto'  → compact nav version: single-line "Cumbres de Juárez";
                       the white logo flips dark via brightness(0) on solid nav. --}}
@php
    $variant = $variant ?? 'white';
    $auto = $variant === 'auto';
@endphp
<span class="flex items-center gap-3 lg:gap-4 {{ $auto ? 'text-current' : 'text-sand-50' }}" role="img" aria-label="City Inmobiliaria — Terreno Cumbres de Juárez">
    <img
        src="{{ asset('images/logo-city.png') }}"
        alt="City Inmobiliaria"
        class="h-8 w-auto shrink-0 lg:h-9 {{ $auto ? 'transition-all duration-500' : '' }}"
        @if ($auto) :class="navSolid || navOpen ? '[filter:brightness(0)]' : ''" @endif
    >
    <span class="h-8 w-px shrink-0 lg:h-9 {{ $auto ? 'bg-current opacity-25' : 'bg-sand-50/25' }}"></span>
    @if ($auto)
        <span class="display whitespace-nowrap text-[0.72rem] font-light uppercase tracking-[0.12em] lg:text-[0.8rem]">Cumbres de Juárez</span>
    @else
        <span class="flex flex-col leading-none">
            <span class="display whitespace-nowrap text-[0.72rem] font-light uppercase tracking-[0.12em] lg:text-[0.8rem]">Terreno Cumbres de Juárez</span>
            <span class="eyebrow mt-1 whitespace-nowrap text-[0.45rem] tracking-[0.3em] text-wood-400">Paseo Cumbres de Maltrata</span>
        </span>
    @endif
</span>
