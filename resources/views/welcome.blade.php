<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión de Inventario Tecnológico - I.E. 88021 Alfonso Ugarte</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/escudo.png') }}">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Colores institucionales (variables compartidas con todo el sistema) -->
    <link rel="stylesheet" href="{{ asset('css/tema-institucional.css') }}?v={{ @filemtime(public_path('css/tema-institucional.css')) }}">

    <style>
        /* Portada institucional: los colores salen de public/css/tema-institucional.css */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background:
                radial-gradient(circle at 85% 8%, rgba(245, 184, 46, .16), transparent 34%),
                radial-gradient(circle at 8% 70%, rgba(43, 84, 196, .12), transparent 38%),
                linear-gradient(180deg, #FFFFFF 0%, var(--brand-50) 100%);
            color: var(--ink);
        }

        /* ---------- Barra superior ---------- */
        .topbar {
            position: sticky; top: 0; z-index: 10;
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
            padding: 12px clamp(18px, 5vw, 64px);
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--line);
            box-shadow: 0 2px 12px rgba(20, 39, 95, .06);
        }
        .institution { display: flex; align-items: center; gap: 14px; min-width: 0; }
        .institution img {
            height: 54px; width: auto; flex: none;
            filter: drop-shadow(0 2px 4px rgba(20, 39, 95, .25));
        }
        .institution-text { display: flex; flex-direction: column; line-height: 1.15; min-width: 0; }
        .institution-text strong {
            font-size: clamp(.95rem, 2.2vw, 1.15rem);
            font-weight: 800; letter-spacing: .03em; color: var(--brand-900);
        }
        .institution-text span {
            margin-top: 3px; padding-top: 3px;
            border-top: 2px solid var(--gold-500);
            font-size: .78rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--muted);
            align-self: flex-start;
        }
        .topbar-right { display: flex; align-items: center; gap: 14px; flex: none; }
        .btn-topbar { padding: 9px 20px; font-size: .9rem; white-space: nowrap; }
        .area-label {
            padding: 8px 16px; border-radius: 999px;
            background: var(--brand-50); border: 1px solid var(--brand-200);
            color: var(--brand-800);
            font-size: .72rem; font-weight: 800; letter-spacing: .05em; text-align: center;
        }

        /* ---------- Presentación ---------- */
        .hero {
            flex: 1;
            display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 48px;
            padding: clamp(32px, 6vw, 72px) clamp(18px, 5vw, 64px);
            max-width: 1280px; width: 100%; margin: 0 auto;
        }
        .tag {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 7px 16px; border-radius: 999px;
            background: var(--gold-100); color: #7A4B00;
            border: 1px solid rgba(245, 184, 46, .55);
            font-size: .78rem; font-weight: 800; letter-spacing: .06em;
            margin-bottom: 22px;
        }
        .hero h1 {
            font-size: clamp(2.3rem, 5.4vw, 3.9rem);
            font-weight: 800; line-height: 1.08; letter-spacing: -.01em;
            color: var(--brand-900); margin-bottom: 20px;
        }
        .hero h1 span {
            background: linear-gradient(120deg, var(--brand-600), var(--brand-800));
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .hero-description {
            max-width: 560px; font-size: 1.08rem; line-height: 1.7; color: var(--muted);
            margin-bottom: 30px;
        }
        .buttons { display: flex; flex-wrap: wrap; gap: 14px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px 26px; border-radius: 12px;
            font-weight: 800; font-size: .92rem; letter-spacing: .03em; text-decoration: none;
            transition: transform .15s, box-shadow .15s, background .15s, border-color .15s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary {
            color: #fff; border: 0;
            background: linear-gradient(135deg, var(--brand-600), var(--brand-800));
            box-shadow: 0 10px 24px rgba(43, 84, 196, .30);
        }
        .btn-primary:hover { box-shadow: 0 14px 30px rgba(43, 84, 196, .38); color: #fff; }
        .btn-secondary {
            color: var(--brand-700); background: #fff;
            border: 1.5px solid var(--brand-300);
        }
        .btn-secondary:hover { background: var(--brand-50); border-color: var(--brand-600); color: var(--brand-800); }
        .btn:focus-visible { outline: 3px solid var(--gold-500); outline-offset: 3px; }

        /* ---------- Escudo ---------- */
        .visual { position: relative; display: flex; justify-content: center; }
        .circle { position: absolute; border-radius: 50%; pointer-events: none; }
        .circle-one { width: 380px; height: 380px; top: -30px; right: 0; background: rgba(43, 84, 196, .08); }
        .circle-two { width: 220px; height: 220px; bottom: -20px; left: 6%; border: 3px solid rgba(245, 184, 46, .55); }
        .logo-card {
            position: relative; z-index: 1; width: min(100%, 440px);
            text-align: center; padding: 38px 30px 32px;
            background: #fff; border: 1px solid var(--line); border-radius: 26px;
            box-shadow: 0 22px 54px rgba(20, 39, 95, .16);
        }
        .logo-card::before {
            content: ""; position: absolute; left: 30px; right: 30px; top: 0; height: 5px;
            border-radius: 0 0 6px 6px;
            background: linear-gradient(90deg, var(--brand-800), var(--gold-500), var(--red-500));
        }
        .logo-colegio img {
            width: min(66%, 230px); height: auto;
            filter: drop-shadow(0 10px 18px rgba(20, 39, 95, .28));
        }
        .logo-card h2 {
            margin-top: 22px; font-size: 1.2rem; font-weight: 800; letter-spacing: .04em;
            color: var(--brand-900);
        }
        .logo-card p { margin-top: 8px; font-size: .78rem; font-weight: 700; letter-spacing: .06em; line-height: 1.6; color: var(--muted); }

        /* ---------- Módulos ---------- */
        .modules {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;
            max-width: 1280px; width: 100%; margin: 0 auto;
            padding: 8px clamp(18px, 5vw, 64px) 56px;
        }
        .module {
            background: #fff; border: 1px solid var(--line); border-top: 4px solid var(--brand-600);
            border-radius: 16px; padding: 26px 22px;
            box-shadow: var(--shadow-sm);
            transition: transform .2s, box-shadow .2s;
        }
        .module:nth-child(2) { border-top-color: var(--gold-500); }
        .module:nth-child(3) { border-top-color: var(--info-500); }
        .module:nth-child(4) { border-top-color: var(--red-500); }
        .module:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); }
        .module-icon {
            width: 48px; height: 48px; display: grid; place-items: center;
            border-radius: 12px; margin-bottom: 16px; font-size: 1.25rem;
            background: var(--brand-100); color: var(--brand-700);
        }
        .module:nth-child(2) .module-icon { background: var(--gold-100); color: #9A6400; }
        .module:nth-child(3) .module-icon { background: var(--info-100); color: #1E86B9; }
        .module:nth-child(4) .module-icon { background: var(--red-100); color: var(--red-600); }
        .module h3 { font-size: 1rem; font-weight: 800; letter-spacing: .05em; color: var(--brand-900); margin-bottom: 8px; }
        .module p { font-size: .92rem; line-height: 1.6; color: var(--muted); }

        /* ---------- Pie ---------- */
        footer {
            display: flex; flex-wrap: wrap; justify-content: space-between; gap: 8px 24px;
            padding: 20px clamp(18px, 5vw, 64px);
            background: linear-gradient(90deg, var(--brand-800), var(--brand-900));
            border-top: 4px solid var(--gold-500);
            color: rgba(255, 255, 255, .88); font-size: .82rem;
        }

        /* ---------- Pantallas pequeñas ---------- */
        @media (max-width: 960px) {
            .hero { grid-template-columns: 1fr; gap: 36px; text-align: center; }
            .hero-description { margin-left: auto; margin-right: auto; }
            .buttons { justify-content: center; }
            .visual { order: -1; }
            .circle-one { width: 280px; height: 280px; right: 8%; }
        }
        @media (max-width: 640px) {
            .area-label { display: none; }
            .institution img { height: 46px; }
            .logo-card { padding: 30px 20px 26px; }
            .btn { width: 100%; }
            .btn-topbar { width: auto; padding: 8px 14px; font-size: .8rem; }
            footer { flex-direction: column; text-align: center; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .btn, .module { transition: none; }
        }
    </style>
</head>

<body>

    {{-- BARRA SUPERIOR: escudo + identidad institucional --}}
    <header class="topbar">
        <div class="institution">
            <img src="{{ asset('logo/escudo.png') }}" alt="Escudo de la I.E. 88021 Alfonso Ugarte">
            <div class="institution-text">
                <strong>IE. 88021 ALFONSO UGARTE</strong>
                <span>Institución Educativa</span>
            </div>
        </div>

        <div class="topbar-right">
            <div class="area-label">
                COORDINACIÓN EN INNOVACIÓN Y SOPORTE TECNOLÓGICO
            </div>
            {{-- Botón de acceso (derecha de la barra): /home con sesión, login para invitados --}}
            @auth
                <a href="{{ url('/home') }}" class="btn btn-primary btn-topbar">
                    <i class="fas fa-gauge"></i> Ir al sistema
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-topbar">
                    <i class="fas fa-right-to-bracket"></i> Iniciar sesión
                </a>
            @endauth
        </div>
    </header>

    {{-- PRESENTACIÓN --}}
    <main class="hero">
        <div class="hero-content">
            <div class="tag">
                <i class="fas fa-laptop-code"></i> SISTEMA INSTITUCIONAL
            </div>

            <h1>
                Gestión de <br>
                <span>Equipos</span>
                y Préstamos
            </h1>

            <p class="hero-description">
                Sistema web desarrollado para facilitar el registro, control y seguimiento de los equipos tecnológicos utilizados dentro de la institución educativa.
            </p>

            <div class="buttons">
                @auth
                    <a href="{{ url('/home') }}" class="btn btn-primary">
                        <span>Ir al Panel Principal</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        INGRESAR AL SISTEMA <i class="fas fa-arrow-right"></i>
                    </a>
                @endauth
                <a href="#modulos" class="btn btn-secondary">
                    CONOCER EL SISTEMA
                </a>
            </div>
        </div>

        {{-- ESCUDO INSTITUCIONAL --}}
        <div class="visual">
            <div class="circle circle-one"></div>
            <div class="circle circle-two"></div>

            <div class="logo-card">
                <div class="logo-colegio">
                    <img src="{{ asset('logo/escudo.png') }}" alt="Escudo de la I.E. 88021 Alfonso Ugarte">
                </div>

                <h2>IE. 88021 ALFONSO UGARTE</h2>

                <p>
                    COORDINACIÓN EN INNOVACIÓN Y <br>
                    SOPORTE TECNOLÓGICO
                </p>
            </div>
        </div>
    </main>

    {{-- MÓDULOS --}}
    <section class="modules" id="modulos">
        <div class="module">
            <div class="module-icon"><i class="fas fa-laptop"></i></div>
            <h3>EQUIPOS</h3>
            <p>Registro y administración de los equipos tecnológicos de la institución.</p>
        </div>

        <div class="module">
            <div class="module-icon"><i class="fas fa-clipboard-list"></i></div>
            <h3>PRÉSTAMOS</h3>
            <p>Control de préstamos, responsables, fechas y devoluciones.</p>
        </div>

        <div class="module">
            <div class="module-icon"><i class="fas fa-headphones"></i></div>
            <h3>ACCESORIOS</h3>
            <p>Gestión de accesorios asociados a cada dispositivo.</p>
        </div>

        <div class="module">
            <div class="module-icon"><i class="fas fa-chart-pie"></i></div>
            <h3>CONTROL</h3>
            <p>Información organizada para facilitar la gestión técnica.</p>
        </div>
    </section>

    <footer>
        <div>I.E. 88021 Alfonso Ugarte — Área de Innovación y Soporte Tecnológico © 2026</div>
        <div>Sistema de Gestión de Inventario</div>
    </footer>
</body>

</html>
