{{-- ============================== HERO ============================== --}}
<section id="inicio" class="grain relative flex min-h-svh items-end justify-center overflow-hidden bg-pine-950">
    {{-- Backdrop: vista aérea del terreno delimitado --}}
    <div class="absolute inset-0">
        <picture>
            <source media="(min-width: 1024px)" srcset="{{ asset('images/cumbres-aereo.jpg') }}">
            <img
                src="{{ asset('images/cumbres-aereo-movil.jpg') }}"
                alt="Vista aérea del terreno delimitado en Cumbres de Juárez, Tijuana"
                class="kenburns h-full w-full object-cover object-center"
                fetchpriority="high"
            >
        </picture>
        <div class="absolute inset-0 bg-pine-950/30"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-pine-950/90 via-pine-950/45 to-pine-950/30"></div>
    </div>

    {{-- Copy --}}
    <div class="reveal-group is-revealed relative z-10 mx-auto w-full max-w-5xl px-6 pb-28 text-center sm:pb-16">
        {{-- Título principal grande + subtítulo (reemplazan el eyebrow anterior) --}}
        <p class="display text-5xl font-light uppercase leading-[1.02] tracking-[0.04em] text-sand-50 drop-shadow-[0_2px_28px_rgba(2,22,55,0.75)] sm:text-6xl lg:text-7xl">
            Cumbres de Juárez
        </p>
        <p class="eyebrow mt-5 text-[0.72rem] text-sand-50/90 drop-shadow-[0_2px_12px_rgba(2,22,55,0.9)]">
            Terreno con anteproyecto incluido
        </p>
        <h1 class="display mt-6 text-4xl font-light leading-[1.08] text-sand-50 drop-shadow-[0_2px_28px_rgba(15,27,20,0.7)] sm:text-5xl lg:text-6xl">
            1,027 m² para desarrollar una residencia con <span class="accent-italic">identidad propia</span>
        </h1>
    </div>
</section>
