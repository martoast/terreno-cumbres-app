{{-- ============================== CTA FINAL ============================== --}}
<section class="grain relative flex min-h-[80svh] items-center overflow-hidden bg-pine-950">
    <div class="absolute inset-0">
        <img src="{{ asset('images/cumbres-terreno.jpg') }}" alt="El terreno en Cumbres de Juárez al atardecer" loading="lazy"
            class="h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-t from-pine-950/90 via-pine-950/45 to-pine-950/55"></div>
    </div>
    <div class="relative mx-auto max-w-3xl px-6 text-center lg:px-10">
        <div class="reveal-group">
            <h2 class="display text-4xl font-light text-sand-50 drop-shadow-[0_2px_24px_rgba(15,27,20,0.6)] sm:text-5xl lg:text-6xl">
                Conoce el potencial de este terreno en <span class="accent-italic">Cumbres de Juárez</span>
            </h2>
            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-sand-100/90 drop-shadow-[0_2px_18px_rgba(15,27,20,0.6)]">
                Solicita información, consulta la documentación técnica y agenda una visita para conocer la propiedad.
            </p>
            <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row sm:items-center">
                <a href="#contacto" class="eyebrow inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Solicitar información</a>
                <a href="#contacto" onclick="var s = document.getElementById('interes'); if (s) s.value = 'Agendar una visita';"
                    class="eyebrow inline-flex items-center justify-center rounded-full border border-sand-50/40 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-sand-50/10">Agendar visita</a>
            </div>
        </div>
    </div>
</section>
