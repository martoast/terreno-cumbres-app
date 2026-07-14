{{-- ============================== UBICACIÓN ============================== --}}
<section id="ubicacion" class="bg-sand-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            {{-- Text --}}
            <div class="reveal-group">
                <p class="eyebrow text-wood-500">Ubicación</p>
                <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">En Cumbres de Juárez, <span class="accent-italic">Tijuana</span></h2>
                <p class="mt-4 text-base leading-relaxed text-wood-600">Paseo Cumbres de Maltrata, Cumbres de Juárez, C.P. 22046, Tijuana, Baja California.</p>
                <p class="mt-6 text-lg leading-relaxed text-ink-soft">
                    La propiedad se encuentra en una zona de carácter residencial dentro de Cumbres de Juárez, con conexión hacia distintos puntos de Tijuana.
                </p>
                <a href="https://maps.google.com/?q=Paseo+Cumbres+de+Maltrata,+Cumbres+de+Ju%C3%A1rez,+22046+Tijuana,+B.C." target="_blank" rel="noopener" id="cta-mapa"
                    class="eyebrow mt-9 inline-flex items-center justify-center rounded-full bg-wood-500 px-8 py-4 text-[0.7rem] text-sand-50 transition-colors hover:bg-wood-400">Ver ubicación en mapa</a>
            </div>

            {{-- Map (satelital) sobre imagen aérea de respaldo --}}
            <div class="reveal relative overflow-hidden rounded-3xl shadow-xl shadow-ink/10 ring-1 ring-ink/10">
                <img src="{{ asset('images/cumbres-aereo-poligono.jpg') }}" alt="" aria-hidden="true" loading="lazy"
                    class="absolute inset-0 h-full w-full object-cover">
                <iframe
                    title="Mapa satelital — Paseo Cumbres de Maltrata, Cumbres de Juárez, Tijuana"
                    src="https://maps.google.com/maps?q=Paseo%20Cumbres%20de%20Maltrata%2C%20Cumbres%20de%20Ju%C3%A1rez%2C%2022046%20Tijuana%2C%20B.C.&t=k&z=16&ie=UTF8&iwloc=&output=embed"
                    class="relative aspect-[4/3] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>
