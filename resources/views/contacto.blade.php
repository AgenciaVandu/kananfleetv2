@extends('layouts.kanan')
@section('contenido')
    @push('css')
        <style>
            .bg-kanan { background-color: #004c98; }

            #contact-page { padding: 8.5em 0 6em; background: #f5f7fa; }
            .ct-tarjeta { display: flex; flex-wrap: wrap; background: #fff; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 50px rgba(14, 23, 38, .08); }

            /* Columna de información */
            .ct-info { flex: 1 1 360px; background: #004c98; color: #fff; padding: 3rem 2.5rem; display: flex; flex-direction: column; gap: 2rem; }
            .ct-eyebrow { font-size: .85rem; letter-spacing: .12em; text-transform: uppercase; color: #b9cce3; margin-bottom: .75rem; }
            .ct-titulo { font-size: clamp(1.9rem, 3vw, 2.6rem); line-height: 1.1; margin: 0 0 1rem; color: #fff; }
            .ct-texto { font-size: 1.05rem; line-height: 1.6; color: #dbe6f3; margin: 0; }
            .ct-datos { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1.25rem; }
            .ct-dato { display: flex; gap: 1rem; align-items: flex-start; }
            .ct-dato-icono { flex: none; width: 2.75rem; height: 2.75rem; border-radius: 10px; background: rgba(255, 255, 255, .12); display: flex; align-items: center; justify-content: center; }
            .ct-dato-icono svg { width: 1.3rem; height: 1.3rem; }
            .ct-dato small { display: block; font-size: .8rem; letter-spacing: .06em; text-transform: uppercase; color: #b9cce3; margin-bottom: .15rem; }
            .ct-dato a, .ct-dato span { color: #fff; font-size: 1.02rem; line-height: 1.45; text-decoration: none; }
            .ct-dato a:hover { text-decoration: underline; }
            .ct-redes { display: flex; gap: .75rem; margin-top: auto; }
            .ct-redes a { width: 2.75rem; height: 2.75rem; border-radius: 50%; border: 1px solid rgba(255, 255, 255, .35); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; transition: background .2s; }
            .ct-redes a:hover { background: rgba(255, 255, 255, .15); color: #fff; }

            /* Formulario */
            .ct-form { flex: 2 1 520px; padding: 3rem 2.5rem; }
            .ct-form h2 { font-size: 1.5rem; color: #0e1726; margin: 0 0 .35rem; }
            .ct-form .ct-ayuda { color: #64748b; margin: 0 0 2rem; font-size: .95rem; }
            .ct-campos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.1rem 1.25rem; }
            .ct-completo { grid-column: 1 / -1; }
            .ct-form label { font-size: .9rem; color: #334155; margin-bottom: .35rem; display: block; }
            .ct-form label .req { color: #004c98; }
            .ct-form .form-control { height: auto; padding: .75rem .9rem; border: 1px solid #cfd8e3; border-radius: 8px; font-size: 1rem; color: #0e1726; transition: border-color .2s, box-shadow .2s; }
            .ct-form .form-control:focus { border-color: #004c98; box-shadow: 0 0 0 3px rgba(0, 76, 152, .15); }
            .ct-form .form-control.is-invalid { border-color: #b45309; }
            .ct-form .invalid-feedback { color: #b45309; }

            .ct-productos { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
            .ct-producto { position: relative; margin: 0; cursor: pointer; }
            .ct-producto input { position: absolute; opacity: 0; }
            .ct-producto span { display: flex; align-items: center; gap: .75rem; padding: .9rem 1rem; border: 1px solid #cfd8e3; border-radius: 8px; font-size: .98rem; color: #0e1726; transition: border-color .2s, background .2s; }
            .ct-producto span::before { content: ""; flex: none; width: 1.1rem; height: 1.1rem; border-radius: 50%; border: 2px solid #94a3b8; transition: border .2s; }
            .ct-producto input:checked + span { border-color: #004c98; background: #eef3fa; }
            .ct-producto input:checked + span::before { border: 5px solid #004c98; }
            .ct-producto input:focus-visible + span { box-shadow: 0 0 0 3px rgba(0, 76, 152, .25); }

            .ct-form .ct-politica { display: flex; gap: .75rem; align-items: flex-start; font-size: .85rem; line-height: 1.5; color: #64748b; }
            .ct-politica input { margin-top: .2rem; width: 1.05rem; height: 1.05rem; flex: none; accent-color: #004c98; }
            .ct-politica a { color: #004c98; text-decoration: underline; }

            .ct-enviar { margin-top: 1.75rem; width: 100%; padding: .95rem 1.5rem; border: 0; border-radius: 8px; background: #91a435; color: #fff; font-size: 1.05rem; letter-spacing: .02em; transition: background .2s; }
            .ct-enviar:hover { background: #7d8e2c; }
            .ct-enviar:disabled { opacity: .7; cursor: wait; }

            .ct-errores { border: 1px solid #f3d3b0; background: #fff7ed; color: #9a3412; border-radius: 8px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; font-size: .95rem; }
            .ct-errores ul { margin: .4rem 0 0; padding-left: 1.1rem; }

            @media (max-width: 767px) {
                #contact-page { padding-top: 7em; }
                .ct-info, .ct-form { padding: 2rem 1.5rem; }
                .ct-campos, .ct-productos { grid-template-columns: 1fr; }
            }
        </style>
    @endpush

    <section id="contact-page">
        <div class="container">
            <div class="ct-tarjeta">

                <aside class="ct-info">
                    <div>
                        <div class="ct-eyebrow source-bold">Contacto</div>
                        <h1 class="ct-titulo source-bold">Hablemos de su flotilla</h1>
                        <p class="ct-texto source-regular">
                            Cuéntenos cómo opera su flota y le mostramos Kananfleet en una demostración personalizada sin costo.
                        </p>
                    </div>

                    <ul class="ct-datos source-regular">
                        <li class="ct-dato">
                            <span class="ct-dato-icono" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.5c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
                            </span>
                            <div>
                                <small class="source-bold">Teléfono y WhatsApp</small>
                                <a href="https://api.whatsapp.com/send/?phone=5219992005672" target="_blank" rel="noopener">+52 1 999 200 5672</a>
                            </div>
                        </li>
                        <li class="ct-dato">
                            <span class="ct-dato-icono" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            </span>
                            <div>
                                <small class="source-bold">Correo</small>
                                <a href="mailto:info@administraflotilla.com">info@administraflotilla.com</a>
                            </div>
                        </li>
                        <li class="ct-dato">
                            <span class="ct-dato-icono" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            </span>
                            <div>
                                <small class="source-bold">Oficina</small>
                                <span>Calle 67-a No. 293 int. 1 x 128 y 128-b, Col. Bosques del Poniente, C.P. 97246, Mérida, Yucatán.</span>
                            </div>
                        </li>
                    </ul>

                    <div class="ct-redes">
                        <a href="https://www.linkedin.com/showcase/kananfleet/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.facebook.com/Kananfleet" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/kananfleet" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </aside>

                <div class="ct-form info-1">
                    <h2 class="source-bold">Solicite su demostración</h2>
                    <p class="ct-ayuda source-regular">Los campos marcados con <span style="color:#004c98">*</span> son obligatorios.</p>

                    @if ($errors->any())
                        <div class="ct-errores source-regular" role="alert">
                            <strong class="source-bold">Revise lo siguiente:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sendemail') }}" method="POST" novalidate>
                        @csrf
                        <input type="text" name="fax" style="display:none !important" tabindex="-1" autocomplete="off">
                        <input type="hidden" name="started_at" value="{{ now()->timestamp }}">

                        <div class="ct-campos">
                            <div>
                                <label for="ct-nombre" class="source-bold">Nombre(s) <span class="req">*</span></label>
                                <input type="text" id="ct-nombre" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" autocomplete="given-name" required>
                            </div>
                            <div>
                                <label for="ct-apellidos" class="source-bold">Apellidos <span class="req">*</span></label>
                                <input type="text" id="ct-apellidos" class="form-control @error('lastname') is-invalid @enderror" name="lastname" value="{{ old('lastname') }}" autocomplete="family-name" required>
                            </div>
                            <div>
                                <label for="ct-correo" class="source-bold">Correo electrónico <span class="req">*</span></label>
                                <input type="email" id="ct-correo" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" required>
                            </div>
                            <div>
                                <label for="ct-telefono" class="source-bold">Teléfono <span class="req">*</span></label>
                                <input type="tel" id="ct-telefono" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" autocomplete="tel" required>
                            </div>
                            <div>
                                <label for="ct-empresa" class="source-bold">Empresa <span class="req">*</span></label>
                                <input type="text" id="ct-empresa" class="form-control @error('bussines') is-invalid @enderror" name="bussines" value="{{ old('bussines') }}" autocomplete="organization" required>
                            </div>
                            <div>
                                <label for="ct-ciudad" class="source-bold">Ciudad <span class="req">*</span></label>
                                <input type="text" id="ct-ciudad" class="form-control @error('city') is-invalid @enderror" name="city" value="{{ old('city') }}" placeholder="Mérida" autocomplete="address-level2" required>
                            </div>
                            <div class="ct-completo">
                                <label for="ct-web" class="source-bold">Página web</label>
                                <input type="text" id="ct-web" class="form-control" name="web" value="{{ old('web') }}" placeholder="www.suempresa.com" autocomplete="url">
                            </div>

                            <fieldset class="ct-completo" style="border:0; padding:0; margin:0;">
                                <legend class="source-bold" style="font-size:.9rem; color:#334155; margin-bottom:.35rem;">¿Qué producto le interesa? <span class="req" style="color:#004c98">*</span></legend>
                                <div class="ct-productos">
                                    <label class="ct-producto">
                                        <input type="radio" name="option" value="Kananfleet Web" @checked(old('option', 'Kananfleet Web') === 'Kananfleet Web')>
                                        <span class="source-semibold">Kananfleet Web</span>
                                    </label>
                                    <label class="ct-producto">
                                        <input type="radio" name="option" value="Addon Kananfleet para SAPB1" @checked(old('option') === 'Addon Kananfleet para SAPB1')>
                                        <span class="source-semibold">Addon Kananfleet para SAP B1</span>
                                    </label>
                                </div>
                            </fieldset>

                            <label class="ct-politica ct-completo source-regular" for="ct-politica">
                                <input type="checkbox" name="policy" id="ct-politica" @checked(old('policy')) required>
                                <span>
                                    Acepto que Kananfleet use mis datos únicamente para contactarme y enviarme información relacionada con esta solicitud.
                                    Sus datos están protegidos conforme a la Ley de Protección de Datos Personales.
                                    <a href="/politica-de-privacidad" target="_blank">Aviso de privacidad</a>.
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="ct-enviar source-bold">Enviar solicitud</button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.querySelector('.info-1 form').addEventListener('submit', function(e) {
            e.preventDefault();
            var form = e.target;

            // Validación del navegador antes de pedir el token de reCAPTCHA
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            var boton = form.querySelector('.ct-enviar');
            boton.disabled = true;
            boton.textContent = 'Enviando…';

            grecaptcha.ready(function() {
                grecaptcha.execute('{{ config('services.recaptcha.site_key') }}', {action: 'contact'}).then(function(token) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'g-recaptcha-response';
                    input.value = token;
                    form.appendChild(input);
                    form.submit();
                });
            });
        });
    </script>
@endsection
