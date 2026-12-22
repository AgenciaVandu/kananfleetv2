# Kananfleet

Sitio de Kananfleet (administraflotilla.com): páginas públicas, terminal de pagos para clientes (Stripe y Openpay) y panel de administración.

Laravel 12 · PHP 8.3 · Livewire 3 · Jetstream 5 · Vite.

## Instalar en local

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run build
```

Con Valet: `valet isolate php@8.3` y `valet link kananfleet`.

## Publicar en el servidor

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
```

Los archivos compilados de Vite (`public/build`) van en el repositorio, así que el servidor no necesita Node.

## Variables importantes del `.env`

- `STRIPE_KEY`, `STRIPE_SECRET`: llaves de Stripe.
- `MERCHANT_ID`, `PRIVATE_KEY`, `PUBLIC_KEY`, `COUNTRY_CODE`: Openpay.
- `RECAPTCHA_SITE_KEY`, `RECAPTCHA_SECRET_KEY`: reCAPTCHA v3 del formulario de contacto.
- `BANXICO_TOKEN`: token de la API del Banco de México para el tipo de cambio.
