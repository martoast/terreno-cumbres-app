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
        <div class="absolute inset-0 bg-gradient-to-t from-pine-950/85 via-pine-950/20 to-pine-950/30"></div>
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
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row sm:items-center">
            <a href="#contacto" class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Solicitar información</a>
            <a href="#terreno" class="eyebrow inline-flex items-center justify-center rounded-full border border-sand-50/40 px-8 py-4 text-[0.7rem] text-sand-50 backdrop-blur-[2px] transition-colors hover:bg-sand-50/10">Conocer el terreno</a>
        </div>
        {{-- Datos destacados --}}
        <dl class="mx-auto mt-10 grid max-w-3xl grid-cols-2 gap-x-6 gap-y-4 border-t border-sand-50/20 pt-6 sm:grid-cols-4">
            @foreach ([
                ['n' => '1,027 m²', 'l' => 'Superficie'],
                ['n' => 'Unifamiliar', 'l' => 'Uso habitacional'],
                ['n' => 'Escriturable', 'l' => 'Listo para escriturar'],
                ['n' => 'Anteproyecto', 'l' => 'Arquitectónico'],
            ] as $stat)
                <div class="text-center">
                    <dt class="display text-lg font-light text-sand-50 drop-shadow-[0_1px_10px_rgba(15,27,20,0.8)] sm:text-xl">{{ $stat['n'] }}</dt>
                    <dd class="eyebrow mt-1 text-[0.5rem] text-sand-100/80">{{ $stat['l'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
