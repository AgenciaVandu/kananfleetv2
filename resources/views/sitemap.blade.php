{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($paginas as $ruta => $pagina)
    <url>
        <loc>{{ url($ruta) }}</loc>
        <changefreq>monthly</changefreq>
        <priority>{{ $pagina['prioridad'] ?? '0.8' }}</priority>
    </url>
@endforeach
</urlset>
