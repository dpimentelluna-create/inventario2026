@extends('layouts.app')

@section('title', 'Manual del Usuario | Inventario 2026')
@section('template_title', 'Manual del Usuario')

@php
    // Numeración correlativa de figuras (igual que en el DOCX/PDF).
    $nCaptura = 0;
    $meta = $manual['meta'] ?? [];
    $capitulos = $manual['capitulos'] ?? [];
    $apartadosModulo = $manual['apartados_modulo'] ?? [];
    $f = fn ($t) => \App\Http\Controllers\ManualController::formato($t);
    $idMod = fn ($id) => 'mod-' . str_replace('.', '-', $id);
@endphp

@section('content')
<div class="manual-web">

    {{-- CABECERA --}}
    <header class="man-hero">
        <div class="man-hero-texto">
            <span class="man-etiqueta">{{ $meta['institucion'] ?? 'I.E. 88021 Alfonso Ugarte' }}</span>
            <h1>{{ $meta['titulo'] ?? 'MANUAL DEL USUARIO' }}</h1>
            <p>{{ $meta['sistema'] ?? '' }}</p>
            <small>
                {{ $meta['area'] ?? '' }}
                @if (! empty($meta['version'])) · Versión {{ $meta['version'] }} @endif
                @if (! empty($meta['fecha'])) · {{ $meta['fecha'] }} @endif
            </small>
        </div>
        <div class="man-hero-acciones">
            @if ($hayPdf)
                <a href="{{ route('manual.pdf') }}" target="_blank" rel="noopener" class="btn btn-warning">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Abrir PDF
                </a>
                {{-- <a href="{{ route('manual.pdf', ['descargar' => 1]) }}" class="btn btn-outline-light">
                    <i class="bi bi-download me-1"></i> Descargar PDF
                </a> --}}
            @else
                <span class="badge text-bg-secondary">PDF no disponible</span>
            @endif
        </div>
    </header>

    @if (! empty($manual['error']))
        <div class="alert alert-danger mt-3">{{ $manual['error'] }}</div>
    @else
    <div class="man-cuerpo">

        {{-- NAVEGACIÓN --}}
        <nav class="man-nav" aria-label="Índice del manual">
            <button class="btn man-nav-toggle d-lg-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#manIndice"
                    aria-expanded="false" aria-controls="manIndice">
                <i class="bi bi-list-ul me-1"></i> Índice del manual
            </button>

            <div class="collapse d-lg-block" id="manIndice">
                <div class="man-nav-caja">
                    <input type="search" id="manBuscar" class="form-control form-control-sm mb-2"
                           placeholder="Buscar en el índice…" aria-label="Buscar en el índice">
                    <ul class="man-nav-lista" id="manNavLista">
                        @foreach ($capitulos as $cap)
                            <li class="man-nav-cap">
                                <a href="#cap-{{ $cap['id'] }}" data-spy="cap-{{ $cap['id'] }}">
                                    <span class="man-nav-num">{{ $cap['id'] }}</span> {{ $cap['titulo'] }}
                                </a>
                                @if (! empty($cap['secciones']))
                                    <ul>
                                        @foreach ($cap['secciones'] as $i => $sec)
                                            <li><a href="#sec-{{ $cap['id'] }}-{{ $i + 1 }}" data-spy="sec-{{ $cap['id'] }}-{{ $i + 1 }}">{{ $cap['id'] }}.{{ $i + 1 }} {{ $sec['titulo'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                                @if (! empty($cap['modulos']))
                                    <ul>
                                        @foreach ($cap['modulos'] as $mod)
                                            <li><a href="#{{ $idMod($mod['id']) }}" data-spy="{{ $idMod($mod['id']) }}">{{ $mod['id'] }} {{ $mod['nombre'] }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                    <p class="man-nav-vacio d-none" id="manNavVacio">Sin resultados.</p>
                </div>
            </div>
        </nav>

        {{-- CONTENIDO --}}
        <article class="man-contenido">
            @foreach ($capitulos as $cap)
                <section class="man-cap" id="cap-{{ $cap['id'] }}">
                    <h2 class="man-h2"><span>{{ $cap['id'] }}</span> {{ $cap['titulo'] }}</h2>

                    @if (! empty($cap['intro']))
                        <p>{!! $f($cap['intro']) !!}</p>
                    @endif

                    @foreach ($cap['bloques'] ?? [] as $bloque)
                        @php $nCaptura += (($bloque['t'] ?? '') === 'captura') ? 1 : 0; @endphp
                        @include('manual.partials.bloque', ['bloque' => $bloque, 'nCaptura' => $nCaptura])
                    @endforeach

                    @foreach ($cap['secciones'] ?? [] as $i => $sec)
                        <section class="man-sec" id="sec-{{ $cap['id'] }}-{{ $i + 1 }}">
                            <h3 class="man-h3">{{ $cap['id'] }}.{{ $i + 1 }} {{ $sec['titulo'] }}</h3>
                            @foreach ($sec['bloques'] ?? [] as $bloque)
                                @php $nCaptura += (($bloque['t'] ?? '') === 'captura') ? 1 : 0; @endphp
                                @include('manual.partials.bloque', ['bloque' => $bloque, 'nCaptura' => $nCaptura])
                            @endforeach
                        </section>
                    @endforeach

                    @if (! empty($cap['modulos']))
                        <div class="table-responsive">
                            <table class="table man-tabla">
                                <thead><tr><th scope="col">N.º</th><th scope="col">Módulo (nombre del menú)</th></tr></thead>
                                <tbody>
                                    @foreach ($cap['modulos'] as $mod)
                                        <tr>
                                            <th scope="row">{{ $mod['id'] }}</th>
                                            <td><a href="#{{ $idMod($mod['id']) }}">{{ $mod['nombre'] }}</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @foreach ($cap['modulos'] as $mod)
                            <section class="man-modulo" id="{{ $idMod($mod['id']) }}">
                                <div class="man-modulo-banda">
                                    <span class="man-modulo-num">{{ $mod['id'] }}</span>
                                    <div>
                                        <h3>{{ mb_strtoupper($mod['nombre']) }}</h3>
                                        <small>Módulo del sistema · {{ $meta['sistema'] ?? '' }}</small>
                                    </div>
                                </div>

                                <div class="man-modulo-atajos">
                                    @foreach ($apartadosModulo as $k => $titulo)
                                        <a href="#{{ $idMod($mod['id']) }}-a{{ $k + 1 }}">{{ $k + 1 }}. {{ $titulo }}</a>
                                    @endforeach
                                </div>

                                @foreach ($apartadosModulo as $k => $titulo)
                                    <section class="man-apartado" id="{{ $idMod($mod['id']) }}-a{{ $k + 1 }}">
                                        <h4 class="man-h4"><span>{{ $k + 1 }}</span> {{ $titulo }}</h4>
                                        @foreach (($mod['apartados'][$k] ?? []) as $bloque)
                                            @php $nCaptura += (($bloque['t'] ?? '') === 'captura') ? 1 : 0; @endphp
                                            @include('manual.partials.bloque', ['bloque' => $bloque, 'nCaptura' => $nCaptura])
                                        @endforeach
                                    </section>
                                @endforeach
                            </section>
                        @endforeach
                    @endif
                </section>
            @endforeach
        </article>
    </div>
    @endif

    <a href="#" class="man-arriba" id="manArriba" aria-label="Volver arriba"><i class="bi bi-arrow-up"></i></a>
</div>

<style>
    .manual-web { max-width: 1280px; margin: 0 auto; color: var(--ink, #1E2A44); }
    .man-hero { display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between;
        background: linear-gradient(135deg, #0F1E4D, #1B3A8A); color: #fff; border-radius: 14px;
        border-left: 6px solid #F5B82E; padding: 22px 26px; box-shadow: 0 4px 14px rgba(20,39,95,.12); }
    .man-etiqueta { font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #F5B82E; }
    .man-hero h1 { margin: 4px 0 2px; font-size: 1.8rem; font-weight: 800; letter-spacing: .02em; color: #fff; }
    .man-hero p { margin: 0; color: #C3D2F3; font-size: 1.05rem; }
    .man-hero small { color: #9DB5EC; }
    .man-hero-acciones { display: flex; flex-wrap: wrap; gap: 8px; }
    .man-hero-acciones .btn { font-weight: 600; }
    .man-hero-acciones .btn-warning { background: #F5B82E; border-color: #F5B82E; color: #0F1E4D; }
    .man-hero-acciones .btn-warning:hover { background: #D99A0B; border-color: #D99A0B; color: #fff; }

    .man-cuerpo { display: grid; grid-template-columns: 300px minmax(0, 1fr); gap: 20px; margin-top: 18px; align-items: start; }
    .man-nav { position: sticky; top: 12px; max-height: calc(100vh - 24px); }
    .man-nav-caja { background: #fff; border: 1px solid #E3E8F2; border-radius: 12px; padding: 12px;
        max-height: calc(100vh - 40px); overflow-y: auto; box-shadow: 0 1px 2px rgba(20,39,95,.06); }
    .man-nav-toggle { width: 100%; background: #1B3A8A; color: #fff; font-weight: 600; }
    .man-nav-toggle:hover { background: #14275F; color: #fff; }
    .man-nav-lista, .man-nav-lista ul { list-style: none; margin: 0; padding: 0; }
    .man-nav-lista ul { margin: 2px 0 8px 14px; border-left: 2px solid #E1E9FA; }
    .man-nav-lista a { display: block; padding: 4px 8px; font-size: .9rem; color: #1E2A44; text-decoration: none; border-radius: 6px; }
    .man-nav-lista a:hover { background: #F1F5FD; color: #14275F; }
    .man-nav-lista a.activo { background: #E1E9FA; color: #14275F; font-weight: 700; }
    .man-nav-cap > a { font-weight: 700; color: #14275F; margin-top: 4px; }
    .man-nav-num { display: inline-block; min-width: 20px; color: #D99A0B; font-weight: 800; }
    .man-nav-vacio { font-size: .85rem; color: #64748B; margin: 6px 4px 0; }

    .man-contenido { background: #fff; border: 1px solid #E3E8F2; border-radius: 12px; padding: 28px 32px;
        box-shadow: 0 1px 2px rgba(20,39,95,.06); min-width: 0; line-height: 1.6; }
    .man-cap { margin-bottom: 36px; scroll-margin-top: 14px; }
    .man-h2 { font-size: 1.6rem; font-weight: 800; color: #14275F; padding-bottom: 8px; margin: 0 0 14px; border-bottom: 3px solid #F5B82E; }
    .man-h2 span { color: #2B54C4; margin-right: 6px; }
    .man-sec { scroll-margin-top: 14px; margin-top: 18px; }
    .man-h3 { font-size: 1.2rem; font-weight: 700; color: #1B3A8A; margin: 0 0 8px; }
    .man-sub { font-size: 1rem; font-weight: 700; color: #1B3A8A; margin: 18px 0 6px; }

    .man-lista { padding-left: 1.3rem; }
    .man-lista li { margin-bottom: 5px; }
    .man-lista li::marker { color: #2B54C4; font-weight: 700; }

    .man-tabla { margin: 10px 0 16px; font-size: .93rem; border-color: #E3E8F2; }
    .man-tabla thead th { background: #1B3A8A; color: #fff; font-weight: 600; border-color: #1B3A8A; }
    .man-tabla tbody th { font-weight: 700; color: #14275F; width: 32%; }
    .man-tabla tbody tr:nth-child(even) > * { background: #F1F5FD; }

    .man-nota { display: flex; flex-direction: column; gap: 2px; margin: 12px 0; padding: 10px 14px; border-radius: 8px; border-left: 5px solid; }
    .man-nota-importante { background: #FFF3D3; border-color: #F5B82E; }
    .man-nota-consejo { background: #E1E9FA; border-color: #2B54C4; }
    .man-nota strong { font-size: .8rem; text-transform: uppercase; letter-spacing: .06em; }
    .man-nota-importante strong { color: #8A5A00; }
    .man-nota-consejo strong { color: #1B3A8A; }

    .man-figura { margin: 14px 0; text-align: center; }
    .man-figura img { border: 1px solid #E3E8F2; border-radius: 8px; box-shadow: 0 2px 8px rgba(20,39,95,.1); }
    .man-figura figcaption { font-size: .85rem; color: #64748B; margin-top: 6px; }
    .man-figura figcaption strong { color: #1B3A8A; }
    .man-captura-pendiente { display: flex; align-items: center; justify-content: center; gap: 12px; text-align: left;
        border: 2px dashed #9DB5EC; background: #FAFBFE; color: #64748B; border-radius: 10px; padding: 16px 20px; font-style: italic; }
    .man-captura-pendiente i { font-size: 1.6rem; color: #9DB5EC; }
    .man-captura-pendiente small { display: block; }

    .man-modulo { margin-top: 34px; padding-top: 4px; scroll-margin-top: 14px; }
    .man-modulo-banda { display: flex; align-items: center; gap: 14px; background: #E1E9FA; color: #1B3A8A;
        border-left: 6px solid #F5B82E; border-radius: 10px; padding: 14px 20px; }
    .man-modulo-banda h3 { margin: 0; font-size: 1.35rem; font-weight: 800; letter-spacing: .03em; color: #1B3A8A; }
    .man-modulo-banda small { color: #9DB5EC; }
    .man-modulo-num { font-size: 1.5rem; font-weight: 800; color: #1B3A8A; }
    .man-modulo-atajos { display: flex; flex-wrap: wrap; gap: 6px; margin: 10px 0 4px; }
    .man-modulo-atajos a { font-size: .8rem; padding: 3px 10px; border-radius: 999px; background: #E1E9FA; color: #14275F; text-decoration: none; }
    .man-modulo-atajos a:hover { background: #C3D2F3; }
    .man-apartado { margin-top: 16px; scroll-margin-top: 14px; }
    .man-h4 { font-size: 1.1rem; font-weight: 700; color: #14275F; border-bottom: 1px solid #E3E8F2; padding-bottom: 4px; margin-bottom: 8px; }
    .man-h4 span { display: inline-block; min-width: 24px; height: 24px; line-height: 24px; text-align: center; margin-right: 6px;
        background: #1B3A8A; color: #fff; border-radius: 50%; font-size: .8rem; }

    .man-arriba { position: fixed; right: 18px; bottom: 18px; width: 42px; height: 42px; display: none; align-items: center; justify-content: center;
        background: #1B3A8A; color: #fff; border-radius: 50%; box-shadow: 0 4px 14px rgba(20,39,95,.3); text-decoration: none; z-index: 50; }
    .man-arriba.visible { display: flex; }
    .man-arriba:hover { background: #F5B82E; color: #0F1E4D; }

    @media (max-width: 991.98px) {
        .man-cuerpo { grid-template-columns: 1fr; }
        .man-nav { position: static; max-height: none; }
        .man-nav-caja { max-height: 60vh; margin-top: 8px; }
        .man-contenido { padding: 18px 16px; }
        .man-hero h1 { font-size: 1.4rem; }
        .man-tabla tbody th { width: auto; }
    }
    @media print {
        .man-nav, .man-hero-acciones, .man-arriba, .man-modulo-atajos { display: none !important; }
        .man-cuerpo { display: block; }
        .man-contenido { border: 0; box-shadow: none; padding: 0; }
    }
</style>
@endsection

@push('scripts')
<script>
(function () {
    // Filtro del índice.
    var buscar = document.getElementById('manBuscar');
    var lista = document.getElementById('manNavLista');
    var vacio = document.getElementById('manNavVacio');
    if (buscar && lista) {
        buscar.addEventListener('input', function () {
            var q = buscar.value.trim().toLowerCase(), alguno = false;
            lista.querySelectorAll('li').forEach(function (li) { li.style.display = ''; });
            if (q) {
                lista.querySelectorAll('li:not(.man-nav-cap)').forEach(function (li) {
                    li.style.display = li.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
                });
                lista.querySelectorAll('.man-nav-cap').forEach(function (cap) {
                    var titulo = cap.querySelector(':scope > a').textContent.toLowerCase();
                    var hijos = Array.prototype.filter.call(cap.querySelectorAll('li'), function (li) { return li.style.display !== 'none'; });
                    var visible = titulo.indexOf(q) > -1 || hijos.length > 0;
                    if (titulo.indexOf(q) > -1) cap.querySelectorAll('li').forEach(function (li) { li.style.display = ''; });
                    cap.style.display = visible ? '' : 'none';
                    alguno = alguno || visible;
                });
            } else { alguno = true; }
            if (vacio) vacio.classList.toggle('d-none', alguno);
        });
    }

    // Resalta en el índice la sección que se está leyendo.
    var enlaces = {};
    document.querySelectorAll('[data-spy]').forEach(function (a) { enlaces[a.getAttribute('data-spy')] = a; });
    var ids = Object.keys(enlaces);
    if ('IntersectionObserver' in window && ids.length) {
        var visibles = {};
        var obs = new IntersectionObserver(function (entradas) {
            entradas.forEach(function (e) { visibles[e.target.id] = e.isIntersecting; });
            var primero = ids.find(function (id) { return visibles[id]; });
            if (primero) {
                Object.values(enlaces).forEach(function (a) { a.classList.remove('activo'); });
                enlaces[primero].classList.add('activo');
            }
        }, { rootMargin: '0px 0px -70% 0px' });
        ids.forEach(function (id) { var el = document.getElementById(id); if (el) obs.observe(el); });
    }

    // En pantallas pequeñas, el índice se cierra al elegir una sección.
    var panel = document.getElementById('manIndice');
    if (panel && window.bootstrap) {
        panel.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                if (window.innerWidth < 992) { bootstrap.Collapse.getOrCreateInstance(panel).hide(); }
            });
        });
    }

    // Botón «volver arriba».
    var arriba = document.getElementById('manArriba');
    if (arriba) {
        window.addEventListener('scroll', function () { arriba.classList.toggle('visible', window.scrollY > 600); }, { passive: true });
        arriba.addEventListener('click', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
    }
})();
</script>
@endpush
