@extends('layouts.app')

@section('content')

<style>
    /* Pantalla de inicio de sesión - colores definidos en public/css/tema-institucional.css */
    .login-page {
        position: fixed;
        inset: 0;
        overflow-y: auto;
        z-index: 999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
        background:
            radial-gradient(circle at 12% 18%, rgba(245, 184, 46, .20), transparent 32%),
            radial-gradient(circle at 88% 85%, rgba(43, 84, 196, .18), transparent 36%),
            linear-gradient(135deg, var(--brand-50) 0%, var(--brand-100) 100%);
    }
    .login-wrapper { width: 100%; max-width: 980px; }
    .login-card {
        background: var(--surface);
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 18px 50px rgba(20, 39, 95, .18);
    }

    /* Panel izquierdo */
    .login-info {
        background: linear-gradient(160deg, var(--brand-700) 0%, var(--brand-900) 100%);
        color: #fff;
        min-height: 560px;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 40px 32px;
        position: relative;
        overflow: hidden;
    }
    .login-info::before, .login-info::after {
        content: "";
        position: absolute;
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, .10);
    }
    .login-info::before { width: 240px; height: 240px; top: -80px; right: -80px; }
    .login-info::after  { width: 200px; height: 200px; bottom: -70px; left: -70px; border-color: rgba(245, 184, 46, .35); }
    .logo-colegio {
        width: 128px; height: 128px;
        background: #fff;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 24px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .25), 0 0 0 5px rgba(245, 184, 46, .55);
        overflow: hidden;
        position: relative; z-index: 2;
    }
    .logo-colegio img { width: 88%; height: 88%; object-fit: contain; }
    .logo-placeholder { color: var(--brand-600); font-size: 48px; }
    .login-info h2 { color: #fff; font-weight: 800; font-size: 26px; margin-bottom: 8px; position: relative; z-index: 2; letter-spacing: .02em; }
    .login-info h5 { color: #fff; font-weight: 400; opacity: .92; margin-bottom: 26px; position: relative; z-index: 2; line-height: 1.5; }
    .area-badge {
        background: rgba(255, 255, 255, .12);
        border: 1px solid rgba(245, 184, 46, .55);
        border-radius: 30px;
        padding: 10px 18px;
        font-size: 12px; font-weight: 700; letter-spacing: .03em;
        position: relative; z-index: 2;
    }
    .area-badge i { color: var(--gold-500); }

    /* Panel derecho */
    .login-form {
        padding: 52px;
        min-height: 560px;
        display: flex; flex-direction: column; justify-content: center;
        background: var(--surface);
    }
    .login-form h3 { font-weight: 800; color: var(--brand-900); margin-bottom: 4px; }
    .login-subtitle { color: var(--muted); margin-bottom: 26px; }
    .login-form .form-label { font-size: 12px; letter-spacing: .05em; }
    .login-form .form-control { padding: 12px 14px; }

    .btn-login {
        width: 100%;
        border: 0;
        border-radius: 10px;
        padding: 13px;
        font-weight: 800;
        letter-spacing: .03em;
        color: #fff;
        background: linear-gradient(135deg, var(--brand-600), var(--brand-800));
        box-shadow: 0 8px 20px rgba(43, 84, 196, .28);
        transition: transform .15s, box-shadow .15s, filter .15s;
    }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 12px 26px rgba(43, 84, 196, .34); filter: brightness(1.05); }
    .btn-login:active { transform: translateY(0); }

    .enlace-suave { color: var(--brand-600); text-decoration: none; font-weight: 600; }
    .enlace-suave:hover { color: var(--brand-800); text-decoration: underline; }

    .registro-separador {
        display: flex; align-items: center; gap: 12px;
        margin: 22px 0 14px; color: #94A3B8; font-size: 12px; font-weight: 700;
    }
    .registro-separador::before, .registro-separador::after { content: ""; flex: 1; height: 1px; background: var(--line); }
    .btn-registrar {
        display: block; text-align: center; text-decoration: none;
        border: 1.5px solid var(--brand-300); border-radius: 10px;
        padding: 11px; font-weight: 700; font-size: 14px;
        color: var(--brand-700); background: var(--surface);
        transition: background .15s, border-color .15s;
    }
    .btn-registrar:hover { background: var(--brand-50); border-color: var(--brand-600); color: var(--brand-800); }
    .volver { text-align: center; margin-top: 20px; }
    .volver a { color: var(--muted); text-decoration: none; font-size: 14px; }
    .volver a:hover { color: var(--brand-700); }

    @media (max-width: 767.98px) {
        .login-info { min-height: auto; padding: 28px 20px; }
        .logo-colegio { width: 96px; height: 96px; margin-bottom: 14px; }
        .login-form { padding: 30px 24px; min-height: auto; }
    }
</style>

<div class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="row g-0">

                {{-- ================================================= --}}
                {{-- PANEL IZQUIERDO --}}
                {{-- ================================================= --}}
                <div class="col-md-5">
                    <div class="login-info">
                        {{-- LOGO DEL COLEGIO --}}
                        <div class="logo-colegio">
                            <img src="{{ asset('logo/escudo.png') }}"
                                 alt="Logo del colegio"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="bi bi-building logo-placeholder" style="display:none;"></i>
                        </div>

                        <h2>SISTEMA DE GESTIÓN</h2>
                        <h5>
                            Control y administración<br>
                            de equipos tecnológicos
                        </h5>

                        <div class="area-badge">
                            <i class="bi bi-cpu me-1"></i>
                            COORDINACIÓN DE INNOVACIÓN Y SOPORTE TECNOLÓGICO
                        </div>
                    </div>
                </div>

                {{-- ================================================= --}}
                {{-- PANEL DERECHO --}}
                {{-- ================================================= --}}
                <div class="col-md-7">
                    <div class="login-form">
                        <div>
                            <h3>Bienvenido</h3>
                            <p class="login-subtitle">
                                Ingresa a tu cuenta para continuar.
                            </p>

                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                {{-- CORREO --}}
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        CORREO ELECTRÓNICO
                                    </label>
                                    <input
                                        id="email"
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        autofocus
                                        placeholder="Ingrese su correo electrónico"
                                    >
                                    @error('email')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>

                                {{-- CONTRASEÑA --}}
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        CONTRASEÑA
                                    </label>
                                    <input
                                        id="password"
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Ingrese su contraseña"
                                    >
                                    @error('password')
                                        <div class="invalid-feedback">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @enderror
                                </div>

                                {{-- RECORDAR --}}
                                <div class="form-check mb-4">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="remember"
                                        id="remember"
                                        {{ old('remember') ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="remember">
                                        Recordarme
                                    </label>
                                </div>

                                {{-- INGRESAR --}}
                                <button type="submit" class="btn-login">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>
                                    INGRESAR AL SISTEMA
                                </button>

                                {{-- RECUPERAR CONTRASEÑA --}}
                                @if (Route::has('password.request'))
                                    <div class="text-center mt-3">
                                        <a
                                            href="{{ route('password.request') }}"
                                            class="enlace-suave small"
                                        >
                                            ¿Olvidaste tu contraseña?
                                        </a>
                                    </div>
                                @endif

                                {{-- REGISTRO --}}
                                @if (Route::has('register'))
                                    <div class="registro-separador">
                                        O
                                    </div>

                                    <a
                                        href="{{ route('register') }}"
                                        class="btn-registrar"
                                    >
                                        <i class="bi bi-person-plus me-2"></i>
                                        CREAR NUEVA CUENTA
                                    </a>
                                @endif

                                {{-- VOLVER --}}
                                <div class="volver">
                                    <a href="{{ url('/') }}">
                                        <i class="bi bi-arrow-left"></i>
                                        Volver a la portada
                                    </a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        window.location.href = @json(url('/'));
    });
</script>
@endsection
