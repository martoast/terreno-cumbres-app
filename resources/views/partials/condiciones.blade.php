{{-- ============================== CONDICIONES PRINCIPALES ============================== --}}
<section id="condiciones" class="bg-sand-100 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="reveal-group max-w-2xl">
            <p class="eyebrow text-wood-500">Información de la propiedad</p>
            <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">Datos importantes antes de solicitar una <span class="accent-italic">visita</span></h2>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['t' => 'Uso', 'd' => 'Habitacional unifamiliar.'],
                ['t' => 'Superficie', 'd' => '1,027 m².'],
                ['t' => 'Estado', 'd' => 'Listo para escriturar.'],
                ['t' => 'Construcción', 'd' => 'Propiedad preparada para continuar con la planeación de un proyecto, sujeto a permisos y validaciones aplicables.'],
                ['t' => 'Subdivisión', 'd' => 'No es posible subdividir.'],
                ['t' => 'Documentación técnica', 'd' => 'Anteproyecto arquitectónico, estudio geotécnico y detalle de curvas de nivel.'],
            ] as $c)
                <div class="reveal rounded-3xl bg-white p-8 shadow-lg shadow-ink/5 ring-1 ring-ink/5">
                    <p class="eyebrow text-[0.6rem] text-wood-500">{{ $c['t'] }}</p>
                    <p class="mt-4 text-base leading-relaxed text-ink">{{ $c['d'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="reveal mt-10 text-center">
            <a href="#contacto" id="cta-precio"
                onclick="var s = document.getElementById('interes'); if (s) s.value = 'Conocer el precio';"
                class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Consultar precio y condiciones</a>
            <p class="mt-4 text-xs text-ink-soft/70">Precio y condiciones sujetos a confirmación con el equipo comercial.</p>
        </div>
    </div>
</section>
