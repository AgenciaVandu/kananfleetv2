@php
    $seo = \App\Support\Seo::para(request()->path());
    $titulo = trim($__env->yieldContent('titulo')) ?: $seo['titulo'];
    $descripcion = trim($__env->yieldContent('descripcion')) ?: $seo['descripcion'];
    $canonica = url(request()->path() === '/' ? '/' : '/'.request()->path());
    $imagen = url(\App\Support\Seo::IMAGEN);
    $raiz = url('/');

    $grafo = [
        [
            '@type' => 'Organization',
            '@id' => $raiz.'/#organizacion',
            'name' => 'Kananfleet',
            'url' => $raiz,
            'logo' => url('/img/logo-kanan.svg'),
            'description' => \App\Support\Seo::DESCRIPCION_GENERAL,
            'email' => 'info@administraflotilla.com',
            'telephone' => '+52 1 999 200 5672',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Calle 67-a No. 293 int. 1 x 128 y 128-b, Col. Bosques del Poniente',
                'postalCode' => '97246',
                'addressLocality' => 'Mérida',
                'addressRegion' => 'Yucatán',
                'addressCountry' => 'MX',
            ],
            'parentOrganization' => ['@type' => 'Organization', 'name' => 'Grupo Etecno'],
            'sameAs' => [
                'https://www.linkedin.com/showcase/kananfleet/',
                'https://www.facebook.com/Kananfleet',
                'https://www.instagram.com/kananfleet',
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $raiz.'/#sitio',
            'url' => $raiz,
            'name' => 'Kananfleet',
            'inLanguage' => 'es-MX',
            'publisher' => ['@id' => $raiz.'/#organizacion'],
        ],
        [
            '@type' => 'SoftwareApplication',
            '@id' => $raiz.'/#software',
            'name' => 'Kananfleet',
            'applicationCategory' => 'BusinessApplication',
            'applicationSubCategory' => 'Software de gestión de flotillas (TMS)',
            'operatingSystem' => 'Web, Android',
            'description' => \App\Support\Seo::DESCRIPCION_GENERAL,
            'url' => $raiz,
            'publisher' => ['@id' => $raiz.'/#organizacion'],
            'featureList' => [
                'Mantenimiento preventivo y correctivo con órdenes de trabajo',
                'Hoja de inspección y check list digital',
                'Control de llantas y neumáticos',
                'Gestión de operadores y choferes',
                'Panel de disponibilidad de vehículos y activos',
                'Viajes, gastos de viaje y Carta Porte',
                'Control y rendimiento de combustible',
                'Indicadores de desempeño y reportes',
                'App móvil para operadores con modo sin conexión',
                'Integración certificada con SAP Business One',
            ],
        ],
        [
            '@type' => 'WebPage',
            '@id' => $canonica.'#pagina',
            'url' => $canonica,
            'name' => $titulo,
            'description' => $descripcion,
            'inLanguage' => 'es-MX',
            'isPartOf' => ['@id' => $raiz.'/#sitio'],
            'about' => ['@id' => $raiz.'/#software'],
            'primaryImageOfPage' => $imagen,
        ],
    ];

    if ($seo['miga']) {
        $grafo[] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => $raiz.'/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $seo['miga'], 'item' => $canonica],
            ],
        ];
    }

    $jsonLd = json_encode(['@context' => 'https://schema.org', '@graph' => $grafo], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
@endphp
    <title>{{ $titulo }}</title>
    <meta name="description" content="{{ $descripcion }}">
    @if ($seo['indexar'])
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    @else
    <meta name="robots" content="noindex, follow">
    @endif
    <link rel="canonical" href="{{ $canonica }}">
    <link rel="alternate" type="text/plain" title="Resumen para modelos de lenguaje" href="{{ url('/llms.txt') }}">
    <meta name="theme-color" content="#004c98">
    <meta name="author" content="Kananfleet">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Kananfleet">
    <meta property="og:locale" content="es_MX">
    <meta property="og:title" content="{{ $titulo }}">
    <meta property="og:description" content="{{ $descripcion }}">
    <meta property="og:url" content="{{ $canonica }}">
    <meta property="og:image" content="{{ $imagen }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Kananfleet, software para administrar flotillas y activos">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $titulo }}">
    <meta name="twitter:description" content="{{ $descripcion }}">
    <meta name="twitter:image" content="{{ $imagen }}">

    @if ($seo['indexar'])
    <script type="application/ld+json">{!! $jsonLd !!}</script>
    @endif
