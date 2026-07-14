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
        <p class="eyebrow text-[0.7rem] text-sand-50 drop-shadow-[0_2px_12px_rgba(15,27,20,0.9)]">
            Terreno residencial en Cumbres de Juárez
        </p>
        <h1 class="display mt-4 text-4xl font-light leading-[1.08] text-sand-50 drop-shadow-[0_2px_28px_rgba(15,27,20,0.7)] sm:text-5xl lg:text-6xl">
            1,027 m² para desarrollar una residencia con <span class="accent-italic">identidad propia</span>
        </h1>
        <p class="mx-auto mt-5 max-w-xl text-sm leading-relaxed text-sand-100/90 drop-shadow-[0_2px_16px_rgba(15,27,20,0.8)] sm:text-base">
            Terreno de uso habitacional unifamiliar en Paseo Cumbres de Maltrata, con anteproyecto arquitectónico, estudio geotécnico y detalle de curvas de nivel.
        </p>
    </div>
</section>
