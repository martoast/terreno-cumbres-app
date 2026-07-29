{{-- ============================== ANTEPROYECTO ARQUITECTÓNICO ============================== --}}
@php
    $renders = [
        ['img' => 'cumbres-render-fachada.jpg',  't' => 'Fachada principal — render ilustrativo', 'span' => 'lg:col-span-2 lg:row-span-2'],
        ['img' => 'cumbres-render-alberca.jpg',  't' => 'Terraza y alberca — render ilustrativo', 'span' => 'lg:col-span-2'],
        ['img' => 'cumbres-render-sala.jpg',     't' => 'Estancia principal — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-patio.jpg',    't' => 'Patio y fachada interior — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-terraza.jpg',  't' => 'Terraza cubierta — render ilustrativo', 'span' => 'lg:col-span-2'],
        ['img' => 'cumbres-render-cocina.jpg',   't' => 'Cocina — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-escalera.jpg', 't' => 'Doble altura y escalera — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-jardin.jpg',   't' => 'Jardín posterior — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-nocturno.jpg', 't' => 'Vista nocturna — render ilustrativo', 'span' => ''],
        ['img' => 'cumbres-render-deck.jpg',     't' => 'Deck y espejo de agua — render ilustrativo', 'span' => 'lg:col-span-2'],
    ];
    $lb = collect($renders)->map(fn ($e) => ['src' => asset('images/' . $e['img']), 't' => $e['t']])->values();
@endphp

<section id="anteproyecto" class="bg-sand-50 py-24 lg:py-32"
    x-data="gallery(@js($lb))"
    @keydown.escape.window="open = false"
    @keydown.arrow-right.window="open && next()"
    @keydown.arrow-left.window="open && prev()">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-wood-500">Anteproyecto</p>
            <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">Una visión inicial del potencial de la <span class="accent-italic">propiedad</span></h2>
            <p class="mt-6 text-lg leading-relaxed text-ink-soft">
                La propiedad cuenta con un anteproyecto arquitectónico desarrollado a partir de las características del predio y respaldado por información geotécnica con detalle de curvas de nivel.
            </p>
            <p class="mt-4 text-base leading-relaxed text-ink-soft">
                Este material permite visualizar una posible propuesta residencial y sirve como punto de partida para analizar alternativas de diseño, distribución e integración con el terreno.
            </p>
        </div>

        <div class="reveal mt-12 grid auto-rows-[200px] grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($renders as $r)
                <button type="button" @click="show({{ $loop->index }})"
                    class="group relative overflow-hidden rounded-2xl bg-pine-950 {{ $r['span'] }}">
                    <img src="{{ asset('images/' . $r['img']) }}" alt="{{ $r['t'] }}" loading="lazy"
                        class="h-full w-full object-cover transition-transform duration-[1.2s] ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-pine-950/60 via-transparent to-transparent opacity-0 transition-opacity group-hover:opacity-100"></div>
                    <span class="eyebrow absolute bottom-4 left-4 pr-4 text-left text-[0.55rem] text-sand-50 opacity-0 transition-opacity group-hover:opacity-100">{{ $r['t'] }}</span>
                    <span class="absolute right-3 top-3 rounded-full bg-pine-950/60 px-3 py-1 text-[0.55rem] font-medium uppercase tracking-wider text-sand-50 backdrop-blur-sm">Render</span>
                </button>
            @endforeach
        </div>

        <p class="reveal mt-8 max-w-3xl text-sm leading-relaxed text-ink-soft/80">
            El anteproyecto se presenta como una propuesta conceptual y puede requerir modificaciones, validaciones, permisos, proyecto ejecutivo y estudios complementarios antes de su construcción.
        </p>

        <div class="reveal mt-8 flex flex-col gap-3 sm:flex-row">
            <button type="button" @click="show(0)" id="cta-anteproyecto"
                class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Ver anteproyecto</button>
            <a href="#contacto" id="cta-archivos"
                onclick="var s = document.getElementById('interes'); if (s) s.value = 'Solicitar documentación';"
                class="eyebrow inline-flex items-center justify-center rounded-full border border-ink/20 px-8 py-4 text-[0.7rem] text-ink transition-colors hover:border-ink hover:bg-ink hover:text-sand-50">Solicitar archivos técnicos</a>
        </div>
    </div>

    @include('partials.lightbox')
</section>
