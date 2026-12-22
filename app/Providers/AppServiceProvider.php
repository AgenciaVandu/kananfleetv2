<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // reCAPTCHA v3: valida el token del formulario con Google.
        // Si no hay llave secreta configurada (por ejemplo en local), no bloquea.
        Validator::extend('recaptcha', function ($attribute, $value) {
            $secret = config('services.recaptcha.secret_key');

            if (! $secret) {
                return true;
            }

            if (! $value) {
                return false;
            }

            try {
                $respuesta = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ])->json();
            } catch (\Throwable $e) {
                report($e);
                return false;
            }

            return (bool) ($respuesta['success'] ?? false);
        }, 'No pudimos verificar que no eres un robot. Intenta de nuevo.');
    }
}
