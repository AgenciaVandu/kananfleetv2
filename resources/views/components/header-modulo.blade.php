@props([
    'fondo',
    'titulo',
    'texto',
    'imagen',
    'boton' => 'SOLICITAR DEMO',
    'enlace' => '/contacto',
])

<header class="hm {{ $fondo }}">
    <div class="container">
        <div class="row hm-fila">
            <div class="col-lg-5 col-md-12 hm-texto">
                <h1 class="hm-titulo source-bold">{!! $titulo !!}</h1>
                <p class="hm-parrafo source-regular">{{ $texto }}</p>
                <a href="{{ $enlace }}" class="btn btn-outline-light source-black hm-boton">{{ $boton }}</a>
            </div>
            <div class="col-lg-7 col-md-12 hm-imagen">
                <img src="{{ asset($imagen) }}" class="img-fluid" alt="{{ strip_tags($titulo) }}">
            </div>
        </div>
    </div>
</header>
