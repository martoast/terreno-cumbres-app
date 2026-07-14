# Terreno Cumbres de Juárez — Landing Page

## Qué es
Landing one-pager para un **terreno residencial único de 1,027 m²** en
Paseo Cumbres de Maltrata, Cumbres de Juárez, C.P. 22046, Tijuana.
Uso habitacional unifamiliar, listo para escriturar, NO subdividible.
Con anteproyecto arquitectónico + estudio geotécnico + curvas de nivel.
Comercializa **City Inmobiliaria** (logo oficial en nav/respaldo/footer).

Cliente: Ricardo. Cuarto sitio de la familia (Riviera → Costa Real → Vento → este).
Blueprint estructural: `docs/landing-page-structure.md` · proceso: `docs/new-landing-playbook.md`.
Skin propia: verde profundo (`pine-*`), arena/beige (`sand-*`), madera (`wood-*`).

## Medidas (confirmadas)
Frente 15.39 m · Lat. izq. 60.97 m · Lat. der. 69.64 m · Fondo 16.00 m · 1,027 m².
Diagrama SVG ilustrativo en `partials/medidas.blade.php` (cotas reales, disclaimer).

## Stack / deploy
Igual que los hermanos: Laravel Blade + Tailwind v4 + Alpine; export con
`./build-static.sh`; Netlify site `terreno-cumbres-juarez` (team Fullstack Bolt);
CI push-a-main → deploy (~1.5 min). Netlify Forms `name="asesoria"`.

## Secciones
hero (aérea) → intro/terreno → video → protagonista (foto atardecer) → medidas
(diagrama SVG + visor) → anteproyecto (bento renders + lightbox, TODOS etiquetados
"render ilustrativo") → info-técnica (dark, 4 tarjetas) → condiciones (6 tarjetas) →
aspiracional → ubicación (mapa satelital) → galería del terreno → contacto →
respaldo City → brokers → cta-final

## Regla clave del brief
No inventar: precio, financiamiento, tiempos de traslado, niveles permitidos,
coeficientes, fechas ni permisos. Todo CTA comercial dice "Consultar".
Los renders del anteproyecto siempre llevan la etiqueta "Render" y la aclaración
de propuesta conceptual.

## Desarrollo local
```bash
composer install && npm install
php artisan serve   # ?nopreload salta el preloader (sin porcentaje, per brief)
```
