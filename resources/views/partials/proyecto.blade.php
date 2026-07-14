{{-- ============================== INTRODUCCIÓN A LA PROPIEDAD ============================== --}}
<section id="terreno" class="bg-sand-50 py-24 lg:py-32">
    <div class="mx-auto max-w-7xl px-6 lg:px-10">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            {{-- Text --}}
            <div class="reveal-group">
                <p class="eyebrow text-wood-500">Terreno en Cumbres de Juárez</p>
                <h2 class="display mt-5 text-4xl font-light text-ink sm:text-5xl">Una propiedad amplia para desarrollar un <span class="accent-italic">proyecto residencial</span></h2>
                <p class="mt-6 text-lg leading-relaxed text-ink-soft">
                    Ubicado sobre Paseo Cumbres de Maltrata, este terreno cuenta con una superficie total de 1,027 m² y uso habitacional unifamiliar.
                </p>
                <p class="mt-4 text-base leading-relaxed text-ink-soft">
                    La propiedad incluye un anteproyecto arquitectónico respaldado por un estudio geotécnico con detalle de curvas de nivel, aportando información técnica relevante para analizar y planear una futura construcción.
                </p>

                <dl class="mt-10 grid grid-cols-2 gap-x-6 gap-y-5 sm:grid-cols-4">
                    @foreach ([
                        ['n' => '1,027', 'l' => 'm² de superficie'],
                        ['n' => '15.39', 'l' => 'm de frente'],
                        ['n' => '16.00', 'l' => 'm de fondo'],
                        ['n' => 'Unifamiliar', 'l' => 'Uso habitacional'],
                    ] as $stat)
                        <div>
                            <dt class="display text-3xl font-light text-ink sm:text-4xl">{{ $stat['n'] }}</dt>
                            <dd class="eyebrow mt-1 text-[0.55rem] text-ink-soft">{{ $stat['l'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <ul class="mt-8 flex flex-wrap gap-2.5">
                    @foreach (['Listo para escriturar', 'Anteproyecto arquitectónico', 'Estudio geotécnico', 'Curvas de nivel'] as $tag)
                        <li class="rounded-full bg-pine-500/10 px-4 py-2 text-xs font-medium text-pine-700">{{ $tag }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Imagen: vista aérea cenital con el polígono delimitado --}}
            <div class="reveal overflow-hidden rounded-3xl shadow-xl shadow-ink/10">
                <img src="{{ asset('images/cumbres-aereo-poligono.jpg') }}" alt="Vista aérea cenital del terreno delimitado en Cumbres de Juárez" loading="lazy"
                    class="aspect-[4/3] w-full object-cover">
            </div>
        </div>
    </div>
</section>
