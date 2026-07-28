{{-- Logo de City Inmobiliaria (único, sin el wordmark de Cumbres de Juárez).
     variant 'auto' → versión del nav: el logo blanco se vuelve oscuro con
                      brightness(0) cuando el nav pasa a fondo sólido. --}}
@php
    $variant = $variant ?? 'white';
    $auto = $variant === 'auto';
@endphp
<span class="flex items-center {{ $auto ? 'text-current' : 'text-sand-50' }}" role="img" aria-label="City Inmobiliaria">
    <img
        src="{{ asset('images/logo-city.png') }}"
        alt="City Inmobiliaria"
        class="h-8 w-auto shrink-0 lg:h-9 {{ $auto ? 'transition-all duration-500' : '' }}"
        @if ($auto) :class="navSolid || navOpen ? '[filter:brightness(0)]' : ''" @endif
    >
</span>
