{{-- ============================== GALERÍA DEL TERRENO ============================== --}}
@php
    $galeria = [
        ['img' => 'cumbres-aereo.jpg',          't' => 'Vista aérea del terreno delimitado', 'span' => 'lg:col-span-2 lg:row-span-2'],
        ['img' => 'cumbres-aereo-poligono.jpg', 't' => 'Vista cenital del polígono', 'span' => ''],
        ['img' => 'cumbres-aereo-cercano.jpg',  't' => 'El entorno inmediato', 'span' => ''],
        ['img' => 'cumbres-terreno.jpg',        't' => 'El terreno a nivel de calle', 'span' => 'lg:col-span-2'],
    ];
    $lb = collect($galeria)->map(fn ($e) => ['src' => asset('images/' . $e['img']), 't' => $e['t']])->values();
@endphp

<section id="galeria" class="bg-sand-100 py-24 lg:py-32"
    x-data="gallery(@js($lb))"
    @keydown.escape.window="open = false"
    @keydown.arrow-right.window="open && next()"
    @keydown.arrow-left.window="open && prev()">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-wood-500">Galería</p>
            <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">Conoce el terreno y su <span class="accent-italic">entorno</span></h2>
            <p class="mt-4 text-base leading-relaxed text-ink-soft">Vistas aéreas y de calle del predio delimitado dentro de Cumbres de Juárez.</p>
        </div>

        <div class="reveal mt-12 grid auto-rows-[220px] grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($galeria as $g)
                <button type="button" @click="show({{ $loop->index }})"
                    class="group relative overflow-hidden rounded-2xl bg-pine-950 {{ $g['span'] }}">
                    <img src="{{ asset('images/' . $g['img']) }}" alt="{{ $g['t'] }} — Cumbres de Juárez" loading="lazy"
                        class="h-full w-full object-cover transition-transform duration-[1.2s] ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-pine-950/60 via-transparent to-transparent opacity-0 transition-opacity group-hover:opacity-100"></div>
                    <span class="eyebrow absolute bottom-4 left-4 text-[0.6rem] text-sand-50 opacity-0 transition-opacity group-hover:opacity-100">{{ $g['t'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="reveal mt-10">
            <a href="#contacto" onclick="var s = document.getElementById('interes'); if (s) s.value = 'Agendar una visita';"
                class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-center text-[0.7rem] leading-snug text-sand-50 transition-colors hover:bg-wood-400">Agendar visita</a>
        </div>
    </div>

    @include('partials.lightbox')
</section>
