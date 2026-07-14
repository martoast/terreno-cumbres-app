{{-- ============================== MEDIDAS DEL TERRENO ============================== --}}
@php
    // Documentación visual disponible para el visor (botón "Consultar plano y documentación").
    // TODO: agregar el plano oficial / documentos cuando el cliente los entregue.
    $docs = [
        ['src' => asset('images/cumbres-aereo-poligono.jpg'), 't' => 'Vista aérea con el polígono delimitado — representación ilustrativa'],
        ['src' => asset('images/cumbres-aereo.jpg'), 't' => 'Vista aérea del predio y su entorno'],
        ['src' => asset('images/cumbres-terreno.jpg'), 't' => 'El terreno a nivel de calle'],
    ];
@endphp

<section id="medidas" class="bg-sand-100 py-24 lg:py-32"
    x-data="gallery(@js(collect($docs)))"
    @keydown.escape.window="open = false"
    @keydown.arrow-right.window="open && next()"
    @keydown.arrow-left.window="open && prev()">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-wood-500">Dimensiones</p>
            <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">1,027 m² con una geometría definida por el <span class="accent-italic">terreno</span></h2>
        </div>

        <div class="mt-14 grid items-center gap-12 lg:grid-cols-5 lg:gap-16">
            {{-- Diagrama del polígono (ilustrativo, medidas reales en cotas) --}}
            <div class="reveal lg:col-span-3">
                <div class="rounded-3xl bg-white p-6 shadow-lg shadow-ink/5 ring-1 ring-ink/5 sm:p-10">
                    <svg viewBox="0 0 880 320" role="img" aria-label="Diagrama ilustrativo del polígono del terreno con sus medidas" class="w-full">
                        {{-- polígono --}}
                        <polygon points="90,80 698,60 780,214 90,234"
                            class="fill-pine-500/10 stroke-pine-700" stroke-width="2" stroke-linejoin="round"/>
                        {{-- vértices --}}
                        @foreach ([[90,80],[698,60],[780,214],[90,234]] as $p)
                            <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4" class="fill-pine-700"/>
                        @endforeach
                        {{-- superficie --}}
                        <text x="420" y="150" text-anchor="middle" class="fill-ink" style="font-size:26px; font-weight:300; font-family: ui-serif, Georgia, serif;">1,027 m²</text>
                        <text x="420" y="175" text-anchor="middle" class="fill-ink/50" style="font-size:12px; letter-spacing:0.18em; text-transform:uppercase;">Superficie total</text>
                        {{-- cotas --}}
                        <line x1="70" y1="80" x2="70" y2="234" class="stroke-ink/30" stroke-width="1"/>
                        <text x="58" y="162" text-anchor="middle" transform="rotate(-90 58 162)" class="fill-ink/70" style="font-size:13px;">Frente · 15.39 m</text>
                        <line x1="90" y1="52" x2="698" y2="34" class="stroke-ink/30" stroke-width="1"/>
                        <text x="394" y="34" text-anchor="middle" class="fill-ink/70" style="font-size:13px;">Lateral izquierdo · 60.97 m</text>
                        <line x1="90" y1="262" x2="780" y2="242" class="stroke-ink/30" stroke-width="1"/>
                        <text x="435" y="282" text-anchor="middle" class="fill-ink/70" style="font-size:13px;">Lateral derecho · 69.64 m</text>
                        <line x1="812" y1="60" x2="822" y2="214" class="stroke-ink/30" stroke-width="1"/>
                        <text x="838" y="140" text-anchor="middle" transform="rotate(84 838 140)" class="fill-ink/70" style="font-size:13px;">Fondo · 16.00 m</text>
                    </svg>
                    <p class="mt-4 text-center text-[0.7rem] leading-relaxed text-ink-soft/70">Representación ilustrativa de las dimensiones. Consultar documentación oficial.</p>
                </div>
            </div>

            {{-- Tabla de medidas + CTA --}}
            <div class="reveal-group lg:col-span-2">
                <dl class="divide-y divide-ink/10">
                    @foreach ([
                        ['l' => 'Frente', 'v' => '15.39 m'],
                        ['l' => 'Lateral izquierdo', 'v' => '60.97 m'],
                        ['l' => 'Lateral derecho', 'v' => '69.64 m'],
                        ['l' => 'Fondo', 'v' => '16.00 m'],
                        ['l' => 'Superficie total', 'v' => '1,027 m²'],
                    ] as $m)
                        <div class="flex items-baseline justify-between py-4">
                            <dt class="eyebrow text-[0.6rem] text-ink-soft">{{ $m['l'] }}</dt>
                            <dd class="display text-2xl font-light text-ink">{{ $m['v'] }}</dd>
                        </div>
                    @endforeach
                </dl>
                <button type="button" @click="show(0)" id="cta-plano"
                    class="eyebrow mt-8 inline-flex items-center justify-center rounded-full bg-ink px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-500">Consultar plano y documentación</button>
                <p class="mt-4 text-xs leading-relaxed text-ink-soft/70">No es posible subdividir la propiedad. Medidas sujetas a confirmación en la documentación oficial.</p>
            </div>
        </div>
    </div>

    @include('partials.lightbox')
</section>
