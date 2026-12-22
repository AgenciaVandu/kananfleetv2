{{-- <x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button class="ml-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout> --}}
@extends('layouts.kanan-login')
@section('contenido')
    @push('css')
        <style>
            .bg-kanan { background-color: #004c98; }

            .lg-pagina { min-height: 100vh; padding: 7.5em 1rem 3em; background: #f5f7fa; display: flex; align-items: center; justify-content: center; }
            .lg-tarjeta { width: 100%; max-width: 980px; display: flex; flex-wrap: wrap; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 50px rgba(14, 23, 38, .08); }

            .lg-marca { flex: 1 1 380px; background: #004c98; color: #fff; padding: 3rem 2.5rem; display: flex; flex-direction: column; gap: 2rem; }
            .lg-marca img { width: 170px; height: auto; }
            .lg-marca h1 { font-size: clamp(1.8rem, 2.8vw, 2.4rem); line-height: 1.12; margin: 0 0 .75rem; color: #fff; }
            .lg-marca p { color: #dbe6f3; font-size: 1.02rem; line-height: 1.6; margin: 0; }
            .lg-puntos { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: .9rem; }
            .lg-puntos li { display: flex; gap: .75rem; align-items: flex-start; color: #fff; font-size: 1rem; line-height: 1.45; }
            .lg-puntos svg { flex: none; width: 1.3rem; height: 1.3rem; margin-top: .1rem; }
            .lg-ayuda { margin-top: auto; font-size: .92rem; color: #b9cce3; }
            .lg-ayuda a { color: #fff; text-decoration: underline; }

            .lg-form { flex: 1 1 400px; padding: 3rem 2.75rem; display: flex; flex-direction: column; justify-content: center; }
            .lg-form h2 { font-size: 1.6rem; color: #0e1726; margin: 0 0 .35rem; }
            .lg-form .lg-sub { color: #64748b; margin: 0 0 2rem; font-size: .98rem; }
            .lg-campo { margin-bottom: 1.15rem; }
            .lg-campo label { display: block; font-size: .9rem; color: #334155; margin-bottom: .35rem; }
            .lg-campo .form-control { height: auto; padding: .8rem .95rem; border: 1px solid #cfd8e3; border-radius: 8px; font-size: 1rem; color: #0e1726; }
            .lg-campo .form-control:focus { border-color: #004c98; box-shadow: 0 0 0 3px rgba(0, 76, 152, .15); }
            .lg-clave { position: relative; }
            .lg-clave .form-control { padding-right: 3rem; }
            .lg-ver { position: absolute; right: .35rem; top: 50%; transform: translateY(-50%); width: 2.6rem; height: 2.6rem; border: 0; background: transparent; color: #64748b; display: flex; align-items: center; justify-content: center; border-radius: 6px; }
            .lg-ver:hover { color: #004c98; }
            .lg-ver svg { width: 1.2rem; height: 1.2rem; }
            .lg-fila { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin: .25rem 0 1.75rem; font-size: .92rem; }
            .lg-fila label { display: flex; align-items: center; gap: .5rem; margin: 0; color: #334155; cursor: pointer; }
            .lg-fila input { width: 1.05rem; height: 1.05rem; accent-color: #004c98; }
            .lg-fila a { color: #004c98; }
            .lg-entrar { width: 100%; padding: .95rem 1.5rem; border: 0; border-radius: 8px; background: #004c98; color: #fff; font-size: 1.05rem; transition: background .2s; }
            .lg-entrar:hover { background: #00396f; }
            .lg-entrar:disabled { opacity: .7; cursor: wait; }
            .lg-aviso { border-radius: 8px; padding: .85rem 1rem; margin-bottom: 1.5rem; font-size: .95rem; line-height: 1.45; }
            .lg-aviso-error { border: 1px solid #f3d3b0; background: #fff7ed; color: #9a3412; }
            .lg-aviso-ok { border: 1px solid #b9cce3; background: #eef3fa; color: #004c98; }
            .lg-pie { margin-top: 2rem; text-align: center; color: #94a3b8; font-size: .85rem; }

            @media (max-width: 767px) {
                .lg-pagina { padding-top: 6.5em; align-items: flex-start; }
                .lg-marca, .lg-form { padding: 2rem 1.5rem; }
                .lg-marca { gap: 1.25rem; }
                .lg-puntos, .lg-ayuda { display: none; }
            }
        </style>
    @endpush

    <main class="lg-pagina">
        <div class="lg-tarjeta">

            <aside class="lg-marca">
                <img src="{{ asset('/img/logo-kanan-bco.svg') }}" alt="Kananfleet">
                <div>
                    <h1 class="source-bold">Portal de clientes</h1>
                    <p class="source-regular">Consulte sus órdenes de compra y pague sus partidas en línea de forma segura.</p>
                </div>
                <ul class="lg-puntos source-regular">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" aria-hidden="true"><path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h5"/></svg>
                        Sus órdenes de compra y partidas pendientes en un solo lugar.
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6 15h4"/></svg>
                        Pago con tarjeta en pesos o dólares.
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                        Confirmación de su pago por correo.
                    </li>
                </ul>
                <p class="lg-ayuda source-regular">
                    ¿No tiene acceso? Escríbanos a <a href="mailto:info@administraflotilla.com">info@administraflotilla.com</a>.
                </p>
            </aside>

            <div class="lg-form">
                <h2 class="source-bold">Iniciar sesión</h2>
                <p class="lg-sub source-regular">Ingrese con el correo y la contraseña que le asignó Kananfleet.</p>

                @if ($errors->any())
                    <div class="lg-aviso lg-aviso-error source-regular" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                @session('status')
                    <div class="lg-aviso lg-aviso-ok source-regular" role="status">{{ $value }}</div>
                @endsession

                <form class="form-signin" action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="lg-campo">
                        <label for="lg-email" class="source-bold">Correo electrónico</label>
                        <input type="email" id="lg-email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                    <div class="lg-campo">
                        <label for="lg-password" class="source-bold">Contraseña</label>
                        <div class="lg-clave">
                            <input type="password" id="lg-password" name="password" class="form-control" autocomplete="current-password" required>
                            <button type="button" class="lg-ver" aria-label="Mostrar contraseña" aria-pressed="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="lg-fila source-regular">
                        <label for="lg-recordar">
                            <input type="checkbox" id="lg-recordar" name="remember" @checked(old('remember'))> Recordarme
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">¿Olvidó su contraseña?</a>
                        @endif
                    </div>
                    <button class="lg-entrar source-bold" type="submit">Entrar</button>
                </form>

                <p class="lg-pie source-light">Kananfleet® &copy; {{ date('Y') }}. Todos los derechos reservados.</p>
            </div>

        </div>
    </main>

    @push('scripts')
        <script>
            (function () {
                var form = document.querySelector('.form-signin');
                var ver = document.querySelector('.lg-ver');
                var clave = document.getElementById('lg-password');

                ver.addEventListener('click', function () {
                    var mostrar = clave.type === 'password';
                    clave.type = mostrar ? 'text' : 'password';
                    ver.setAttribute('aria-pressed', mostrar ? 'true' : 'false');
                    ver.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
                });

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    var boton = form.querySelector('.lg-entrar');
                    boton.disabled = true;
                    boton.textContent = 'Entrando…';

                    function enviar(token) {
                        if (token) {
                            var input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'g-recaptcha-response';
                            input.value = token;
                            form.appendChild(input);
                        }
                        form.submit();
                    }

                    if (window.grecaptcha) {
                        grecaptcha.ready(function () {
                            grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'login'}).then(enviar, function () { enviar(null); });
                        });
                    } else {
                        enviar(null);
                    }
                });
            })();
        </script>
    @endpush
@endsection
