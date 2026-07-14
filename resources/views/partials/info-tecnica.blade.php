{{-- ============================== INFORMACIÓN TÉCNICA ============================== --}}
<section id="info-tecnica" class="bg-pine-950 py-24 text-sand-50 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-wood-300">Información técnica</p>
            <h2 class="display mt-5 text-4xl font-light sm:text-5xl">Información para comprender mejor las condiciones del <span class="accent-italic">predio</span></h2>
            <p class="mt-5 text-lg leading-relaxed text-sand-100/80">
                El anteproyecto se encuentra respaldado por un estudio geotécnico que incluye información sobre las condiciones del terreno y el detalle de sus curvas de nivel. Esta documentación aporta información relevante para el análisis arquitectónico y estructural de una futura propuesta de construcción.
            </p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['t' => 'Estudio geotécnico', 'd' => 'Información técnica disponible sobre las condiciones del terreno.', 'icon' => 'M12 3v3m0 12v3m9-9h-3M6 12H3m14.5-6.5-2 2m-7 7-2 2m11 0-2-2m-7-7-2-2M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z'],
                ['t' => 'Curvas de nivel', 'd' => 'Representación de las variaciones de altura dentro del predio.', 'icon' => 'M3 17c3-2 6-2 9 0s6 2 9 0M3 12c3-2 6-2 9 0s6 2 9 0M3 7c3-2 6-2 9 0s6 2 9 0'],
                ['t' => 'Anteproyecto arquitectónico', 'd' => 'Propuesta conceptual desarrollada para la propiedad.', 'icon' => 'M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6'],
                ['t' => 'Documentación', 'd' => 'Información disponible para continuar con el análisis y proceso de compra.', 'icon' => 'M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM14 3v5h5M9 13h6M9 17h6'],
            ] as $card)
                <div class="reveal rounded-3xl border border-sand-50/15 bg-sand-50/[0.04] p-8 backdrop-blur-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full border border-wood-300/40 text-wood-300">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $card['icon'] }}"/></svg>
                    </span>
                    <h3 class="display mt-5 text-xl font-light text-sand-50">{{ $card['t'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-sand-100/75">{{ $card['d'] }}</p>
                </div>
            @endforeach
        </div>

        <p class="reveal mt-8 text-center text-xs leading-relaxed text-sand-200/45">
            La documentación disponible no sustituye permisos, proyecto ejecutivo, cálculos estructurales, estudios complementarios ni validaciones de las autoridades correspondientes.
        </p>
        <div class="reveal mt-8 text-center">
            <a href="#contacto" id="cta-documentacion-2"
                onclick="var s = document.getElementById('interes'); if (s) s.value = 'Solicitar documentación';"
                class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Solicitar documentación disponible</a>
        </div>
    </div>
</section>
