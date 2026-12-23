@php
    $modulos = [
        ['/mantenimiento', 'Mantenimiento', 'Preventivo, correctivo y órdenes de trabajo', false],
        ['/hoja-de-inspeccion', 'Hoja de inspección', 'Check list digital de salidas y llegadas', true],
        ['/llantas', 'Llantas / Neumáticos', 'Desgaste, posiciones y alertas de cambio', false],
        ['/operadores', 'Choferes / Operadores', 'Licencias, documentos y asignaciones', false],
        ['/disponibilidad', 'Panel de disponibilidad', 'Estatus de cada unidad en semáforo', false],
        ['/carta-porte', 'Viajes / Carta Porte', 'Programación, gastos y liquidación', false],
        ['/combustible', 'Combustible', 'Recargas, autoconsumo y rendimiento', false],
        ['/estadisticas', 'Indicadores y reportes', 'Desempeño, presupuesto y causa raíz', false],
        ['/kananfleet-mobile', 'Kananfleet Mobile', 'App para operadores, con o sin señal', false],
    ];
    $enModulos = collect($modulos)->contains(fn ($m) => request()->is(ltrim($m[0], '/')));
    $activo = fn (string $ruta) => request()->is(ltrim($ruta, '/') ?: '/') ? 'kn-activo' : '';
@endphp

<style>
    .kn-nav { position: fixed; top: 0; left: 0; right: 0; z-index: 1030; padding: 16px 24px 0; font-family: 'Source Sans Pro', 'Source Sans 3', system-ui, sans-serif; pointer-events: none; }
    .kn-nav * { box-sizing: border-box; }
    .kn-caja { position: relative; max-width: 1440px; margin: 0 auto; pointer-events: auto; }
    .kn-barra { height: 64px; display: flex; align-items: center; gap: 20px; padding: 0 8px 0 22px; border-radius: 14px; border: 1px solid #dde3ea; background: rgba(255, 255, 255, .94); box-shadow: 0 8px 24px rgba(14, 23, 38, .08); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); transition: background .25s, border-color .25s, box-shadow .25s; }
    .kn-logo { display: flex; flex: none; }
    .kn-logo img { height: 34px; width: auto; display: block; }
    .kn-logo .kn-logo-claro { display: none; }
    .kn-menu { display: flex; align-items: center; margin: 0 auto; list-style: none; padding: 0; }
    .kn-menu > li { position: static; }
    .kn-enlace { display: flex; align-items: center; gap: 6px; padding: 10px 14px; border-radius: 9px; border: 0; background: transparent; font: inherit; font-size: 16px; font-weight: 600; color: #0e1726; text-decoration: none; cursor: pointer; transition: background .15s, color .15s; white-space: nowrap; }
    .kn-enlace:hover { background: #eef3fa; color: #0e1726; text-decoration: none; }
    .kn-enlace.kn-activo { color: #004c98; }
    .kn-enlace svg { width: 12px; height: 12px; transition: transform .2s; }
    .kn-enlace[aria-expanded="true"] svg { transform: rotate(180deg); }
    .kn-cert { font-size: 11px; font-weight: 700; letter-spacing: .06em; color: #0b3a6f; background: #f0b323; border-radius: 4px; padding: 2px 6px; }
    .kn-derecha { display: flex; align-items: center; gap: 4px; flex: none; }
    .kn-portal { padding: 10px 12px; border-radius: 9px; font-size: 15px; font-weight: 500; color: #475569; text-decoration: none; white-space: nowrap; }
    .kn-portal:hover { background: #eef3fa; color: #0e1726; text-decoration: none; }
    .kn-demo { height: 46px; display: flex; align-items: center; gap: 12px; padding: 0 6px 0 18px; border-radius: 9px; background: #91a435; color: #0e1726; font-size: 16px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: background .15s; }
    .kn-demo:hover { background: #a3b73f; color: #0e1726; text-decoration: none; }
    .kn-demo-flecha { width: 34px; height: 34px; border-radius: 6px; background: #004c98; display: flex; align-items: center; justify-content: center; }
    .kn-demo svg { width: 16px; height: 16px; }
    .kn-hamburguesa { display: none; width: 44px; height: 44px; border: 0; border-radius: 9px; background: #eef3fa; align-items: center; justify-content: center; cursor: pointer; }
    .kn-hamburguesa svg { width: 20px; height: 20px; stroke: #0e1726; }

    /* Panel de módulos */
    .kn-panel { position: absolute; left: 0; right: 0; top: 72px; display: none; border-radius: 14px; border: 1px solid #dde3ea; background: #fff; box-shadow: 0 18px 40px rgba(14, 23, 38, .14); overflow: hidden; }
    .kn-panel.kn-abierto { display: flex; }
    .kn-panel-lista { flex: 1; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .kn-panel-lista a { display: block; padding: 18px 22px; border-right: 1px solid #eef1f5; border-bottom: 1px solid #eef1f5; color: #0e1726; text-decoration: none; transition: background .15s; }
    .kn-panel-lista a:hover, .kn-panel-lista a.kn-activo { background: #eef3fa; text-decoration: none; }
    .kn-panel-lista b { display: flex; align-items: center; gap: 8px; font-size: 16px; }
    .kn-panel-lista small { display: block; margin-top: 4px; font-size: 14px; color: #64748b; }
    .kn-nuevo { font-size: 10px; letter-spacing: .06em; color: #0e1726; background: #91a435; border-radius: 4px; padding: 2px 6px; }
    .kn-panel-lado { width: 300px; padding: 22px 24px; border-left: 1px solid #eef1f5; background: #f5f7fa; display: flex; flex-direction: column; justify-content: space-between; gap: 18px; }
    .kn-panel-lado p { margin: 0; font-size: 14px; color: #64748b; }
    .kn-panel-lado strong { font-size: 21px; line-height: 1.3; color: #0e1726; }
    .kn-panel-lado a { font-size: 16px; font-weight: 700; color: #004c98; }

    /* Sobre un header oscuro (inicio y módulos), mientras no se baja */
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-barra { background: rgba(6, 28, 56, .55); border-color: rgba(255, 255, 255, .18); box-shadow: none; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-enlace { color: #fff; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-enlace:hover,
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-enlace[aria-expanded="true"] { background: rgba(255, 255, 255, .12); }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-portal { color: #dbe6f3; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-portal:hover { background: rgba(255, 255, 255, .12); color: #fff; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-logo-oscuro { display: none; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-logo-claro { display: block; }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-hamburguesa { background: rgba(255, 255, 255, .12); }
    body:has(header.hm, #b-index, #carouselExampleControls) .kn-nav:not(.kn-bajado) .kn-hamburguesa svg { stroke: #fff; }

    /* Menú de celular */
    .kn-movil { display: none; }
    @media (max-width: 1199px) {
        .kn-menu, .kn-portal, .kn-panel { display: none !important; }
        .kn-hamburguesa { display: flex; }
        .kn-barra { justify-content: space-between; }
        .kn-demo { height: 42px; padding: 0 14px; font-size: 15px; }
        .kn-demo-flecha, .kn-demo-largo { display: none !important; }
    }
    @media (min-width: 1200px) { .kn-demo-corto { display: none; } }
    @media (max-width: 575px) { .kn-nav { padding: 12px 12px 0; } .kn-barra { height: 58px; padding: 0 6px 0 16px; } .kn-logo img { height: 28px; } }

    .kn-movil.kn-abierto { display: flex; position: fixed; inset: 0; z-index: 1040; flex-direction: column; background: #061c38; color: #fff; overflow-y: auto; }
    .kn-movil-cabeza { margin: 12px; height: 58px; display: flex; align-items: center; justify-content: space-between; padding: 0 6px 0 16px; border: 1px solid rgba(255, 255, 255, .18); border-radius: 12px; flex: none; }
    .kn-movil-cabeza img { height: 28px; }
    .kn-movil-cerrar { width: 44px; height: 44px; border: 0; border-radius: 8px; background: rgba(255, 255, 255, .1); display: flex; align-items: center; justify-content: center; cursor: pointer; }
    .kn-movil-lista { padding: 8px 24px; display: flex; flex-direction: column; }
    .kn-movil-lista > a, .kn-movil-lista > button { display: flex; justify-content: space-between; align-items: center; padding: 13px 0; border: 0; border-bottom: 1px solid rgba(255, 255, 255, .1); background: transparent; color: #fff; font: inherit; font-size: 20px; font-weight: 600; text-align: left; text-decoration: none; cursor: pointer; }
    .kn-movil-lista > a:hover { color: #fff; text-decoration: none; }
    .kn-movil-lista .kn-activo { color: #8fb3dd; }
    .kn-movil-lista > button svg { transition: transform .2s; }
    .kn-movil-lista > button[aria-expanded="true"] svg { transform: rotate(180deg); }
    .kn-movil-modulos { display: none; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 2px 16px; padding: 4px 0 12px; border-bottom: 1px solid rgba(255, 255, 255, .1); }
    .kn-movil-modulos.kn-abierto { display: grid; }
    .kn-movil-modulos a { padding: 7px 0; font-size: 15px; font-weight: 500; color: #b9cce3; text-decoration: none; }
    .kn-movil-modulos a:hover { color: #fff; text-decoration: none; }
    .kn-movil-portal { font-size: 17px !important; font-weight: 500 !important; color: #b9cce3 !important; border-bottom: 0 !important; }
    .kn-movil-pie { margin-top: auto; padding: 16px 24px 24px; }
    .kn-movil-pie a { display: block; text-align: center; padding: 15px; border-radius: 10px; background: #91a435; color: #0e1726; font-size: 17px; font-weight: 700; text-decoration: none; }

    @media (prefers-reduced-motion: reduce) { .kn-barra, .kn-enlace, .kn-enlace svg { transition: none; } }
</style>

<nav class="kn-nav" aria-label="Principal">
    <div class="kn-caja">
        <div class="kn-barra">
            <a class="kn-logo" href="/" aria-label="Kananfleet, inicio">
                <img class="kn-logo-oscuro" src="{{ asset('/img/logo-kanan.svg') }}" alt="Kananfleet">
                <img class="kn-logo-claro" src="{{ asset('/img/logo-kanan-bco.svg') }}" alt="Kananfleet">
            </a>

            <ul class="kn-menu">
                <li><a class="kn-enlace {{ $activo('/') }}" href="/">Inicio</a></li>
                <li>
                    <button type="button" class="kn-enlace {{ $enModulos ? 'kn-activo' : '' }}" aria-expanded="false" aria-controls="kn-panel-modulos" data-kn-modulos>
                        Módulos
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                </li>
                <li><a class="kn-enlace {{ $activo('/sectores') }}" href="/sectores">Sectores</a></li>
                <li><a class="kn-enlace {{ $activo('/sap') }}" href="/sap">SAP Business One <span class="kn-cert">CERTIFICADO</span></a></li>
                <li><a class="kn-enlace {{ $activo('/empresa') }}" href="/empresa">Empresa</a></li>
                <li><a class="kn-enlace {{ $activo('/preguntas-frecuentes') }}" href="/preguntas-frecuentes">FAQ</a></li>
            </ul>

            <div class="kn-derecha">
                <a class="kn-portal" href="/orders">Portal de clientes</a>
                <a class="kn-demo" href="/contacto">
                    <span class="kn-demo-largo">Solicitar demo</span><b class="kn-demo-corto">Demo</b>
                    <span class="kn-demo-flecha" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                </a>
                <button type="button" class="kn-hamburguesa" aria-label="Abrir menú" aria-expanded="false" aria-controls="kn-movil" data-kn-abrir>
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>

        <div class="kn-panel" id="kn-panel-modulos">
            <div class="kn-panel-lista">
                @foreach ($modulos as [$ruta, $nombre, $resumen, $nuevo])
                    <a href="{{ $ruta }}" class="{{ $activo($ruta) }}">
                        <b>{{ $nombre }} @if ($nuevo)<span class="kn-nuevo">NUEVO</span>@endif</b>
                        <small>{{ $resumen }}</small>
                    </a>
                @endforeach
            </div>
            <div class="kn-panel-lado">
                <p>¿No sabe por dónde empezar?</p>
                <strong>Le mostramos los módulos que necesita su flotilla en una demostración sin costo.</strong>
                <a href="/contacto">Agendar demo →</a>
            </div>
        </div>
    </div>
</nav>

<div class="kn-movil" id="kn-movil" role="dialog" aria-modal="true" aria-label="Menú">
    <div class="kn-movil-cabeza">
        <img src="{{ asset('/img/logo-kanan-bco.svg') }}" alt="Kananfleet">
        <button type="button" class="kn-movil-cerrar" aria-label="Cerrar menú" data-kn-cerrar>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>
    <div class="kn-movil-lista">
        <a href="/" class="{{ $activo('/') }}">Inicio</a>
        <button type="button" aria-expanded="{{ $enModulos ? 'true' : 'false' }}" data-kn-movil-modulos>
            Módulos <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="kn-movil-modulos {{ $enModulos ? 'kn-abierto' : '' }}">
            @foreach ($modulos as [$ruta, $nombre])
                <a href="{{ $ruta }}" class="{{ $activo($ruta) }}">{{ $nombre }}</a>
            @endforeach
        </div>
        <a href="/sectores" class="{{ $activo('/sectores') }}">Sectores</a>
        <a href="/sap" class="{{ $activo('/sap') }}">SAP Business One</a>
        <a href="/empresa" class="{{ $activo('/empresa') }}">Empresa</a>
        <a href="/preguntas-frecuentes" class="{{ $activo('/preguntas-frecuentes') }}">FAQ</a>
        <a href="/orders" class="kn-movil-portal">Portal de clientes</a>
    </div>
    <div class="kn-movil-pie">
        <a href="/contacto">Solicitar demo</a>
    </div>
</div>

<script>
    (function () {
        var nav = document.querySelector('.kn-nav');
        var boton = nav.querySelector('[data-kn-modulos]');
        var panel = document.getElementById('kn-panel-modulos');
        var movil = document.getElementById('kn-movil');
        var abrirMovil = nav.querySelector('[data-kn-abrir]');
        var cerrarMovil = movil.querySelector('[data-kn-cerrar]');
        var botonModulosMovil = movil.querySelector('[data-kn-movil-modulos]');
        var listaModulosMovil = movil.querySelector('.kn-movil-modulos');
        var temporizador;

        function alBajar() { nav.classList.toggle('kn-bajado', window.scrollY > 40); }
        alBajar();
        window.addEventListener('scroll', alBajar, { passive: true });

        function panelAbierto(abierto) {
            panel.classList.toggle('kn-abierto', abierto);
            boton.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        }
        boton.addEventListener('click', function () { panelAbierto(boton.getAttribute('aria-expanded') !== 'true'); });
        [boton, panel].forEach(function (el) {
            el.addEventListener('mouseenter', function () { clearTimeout(temporizador); panelAbierto(true); });
            el.addEventListener('mouseleave', function () { temporizador = setTimeout(function () { panelAbierto(false); }, 180); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { panelAbierto(false); menuMovil(false); }
        });
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target)) { panelAbierto(false); }
        });

        function menuMovil(abierto) {
            movil.classList.toggle('kn-abierto', abierto);
            abrirMovil.setAttribute('aria-expanded', abierto ? 'true' : 'false');
            document.body.style.overflow = abierto ? 'hidden' : '';
            if (abierto) { cerrarMovil.focus(); } else { abrirMovil.focus({ preventScroll: true }); }
        }
        abrirMovil.addEventListener('click', function () { menuMovil(true); });
        cerrarMovil.addEventListener('click', function () { menuMovil(false); });
        botonModulosMovil.addEventListener('click', function () {
            var abierto = !listaModulosMovil.classList.contains('kn-abierto');
            listaModulosMovil.classList.toggle('kn-abierto', abierto);
            botonModulosMovil.setAttribute('aria-expanded', abierto ? 'true' : 'false');
        });
    })();
</script>
