<?php

namespace App\Support;

/**
 * Títulos, descripciones y reglas de indexación de cada página pública.
 * Se usa en el <head> (partials/seo), en /sitemap.xml y como referencia de /llms.txt.
 */
class Seo
{
    public const SITIO = 'Kananfleet';

    public const IMAGEN = '/img/og-kananfleet.jpg';

    public const DESCRIPCION_GENERAL = 'Software web y móvil para administrar flotillas vehiculares, maquinaria y activos: mantenimiento, llantas, combustible, operadores, viajes y Carta Porte. Versión certificada para SAP Business One.';

    /**
     * Páginas públicas que se indexan. La clave es la ruta.
     */
    public static function paginas(): array
    {
        return [
            '/' => [
                'titulo' => 'Kananfleet® | Software para administrar flotillas y activos',
                'descripcion' => 'Administre su flotilla vehicular, maquinaria y activos en un solo sistema: mantenimiento, llantas, combustible, operadores, viajes y Carta Porte. Integrado a SAP B1.',
                'prioridad' => '1.0',
            ],
            '/mantenimiento' => [
                'titulo' => 'Software de mantenimiento de flotillas | Kananfleet®',
                'descripcion' => 'Programe mantenimientos preventivos por distancia, tiempo u horas, gestione órdenes de trabajo, refacciones y talleres, y mida costos y causa raíz.',
                'miga' => 'Mantenimiento',
            ],
            '/hoja-de-inspeccion' => [
                'titulo' => 'Hoja de inspección y check list digital | Kananfleet®',
                'descripcion' => 'Registre de forma digital la salida y llegada de sus unidades: llantas, puntos de control, documentación, chasis y firmas digitales.',
                'miga' => 'Hoja de inspección',
            ],
            '/llantas' => [
                'titulo' => 'Control de llantas y neumáticos para flotillas | Kananfleet®',
                'descripcion' => 'Visualice las llantas por eje, controle su desgaste con semáforo de colores, programe cambios y conozca la inversión total en neumáticos.',
                'miga' => 'Llantas',
            ],
            '/operadores' => [
                'titulo' => 'Gestión de operadores y choferes | Kananfleet®',
                'descripcion' => 'Expediente de cada chofer, control de licencias y vencimientos, documentación, infracciones y asignación de vehículos, con app móvil para operadores.',
                'miga' => 'Operadores',
            ],
            '/disponibilidad' => [
                'titulo' => 'Panel de disponibilidad de flotilla | Kananfleet®',
                'descripcion' => 'Conozca el estatus de cada vehículo o activo en semáforo de colores: disponible, en mantenimiento, con incidencia o en viaje, por empresa y sucursal.',
                'miga' => 'Panel de disponibilidad',
            ],
            '/carta-porte' => [
                'titulo' => 'Viajes y Carta Porte para transportistas | Kananfleet®',
                'descripcion' => 'Programe viajes, asigne unidad y chofer, controle gastos de viaje, genere la Carta Porte con su complemento y la liquidación de cada viaje.',
                'miga' => 'Viajes y Carta Porte',
            ],
            '/combustible' => [
                'titulo' => 'Control de combustible para flotillas | Kananfleet®',
                'descripcion' => 'Registre recargas desde web o móvil con foto del ticket y ubicación, controle el autoconsumo y mida el rendimiento de combustible por unidad.',
                'miga' => 'Combustible',
            ],
            '/estadisticas' => [
                'titulo' => 'Indicadores y reportes de flotilla | Kananfleet®',
                'descripcion' => 'Indicadores de disponibilidad, eficiencia, presupuesto, viajes y causa raíz de mantenimiento, con reportes programables por día, semana o mes.',
                'miga' => 'Indicadores y reportes',
            ],
            '/kananfleet-mobile' => [
                'titulo' => 'Kananfleet Mobile: app para choferes y operadores',
                'descripcion' => 'App incluida con Kananfleet que funciona en línea y sin conexión: recargas de combustible, incidencias, órdenes de mantenimiento, viajes y evidencia fotográfica.',
                'miga' => 'Kananfleet Mobile',
            ],
            '/sap' => [
                'titulo' => 'Addon Kananfleet para SAP Business One | Certificado por SAP',
                'descripcion' => 'Addon certificado por SAP e integrado a SAP Business One para administrar vehículos, maquinaria y activos dentro de su ERP.',
                'prioridad' => '0.9',
            ],
            '/sectores' => [
                'titulo' => 'Soluciones por sector: transporte, comercio, industria | Kananfleet®',
                'descripcion' => 'Kananfleet se adapta a empresas de transporte, comercio, industria, agropecuario y servicios que operan flotillas o maquinaria propia.',
            ],
            '/empresa' => [
                'titulo' => 'Quiénes somos: Grupo Etecno | Kananfleet®',
                'descripcion' => 'Kananfleet® es una tecnología de Grupo Etecno, empresa 100% mexicana de Mérida, Yucatán, con más de 15 años de experiencia en gestión de flotillas.',
            ],
            '/aliados' => [
                'titulo' => 'Red de aliados y distribuidores | Kananfleet®',
                'descripcion' => 'Forme parte de la red de alianzas de Kananfleet: esquema de negocio, programa de recompensas y apoyo para generar oportunidades.',
                'prioridad' => '0.5',
            ],
            '/preguntas-frecuentes' => [
                'titulo' => 'Preguntas frecuentes sobre Kananfleet y sistemas TMS',
                'descripcion' => 'Qué es Kananfleet, cuánto puede ahorrar, cuánto tarda la implementación, integración con SAP, GPS y otros ERP, y qué empresas lo usan.',
                'prioridad' => '0.8',
            ],
            '/contacto' => [
                'titulo' => 'Contacto y demostración sin costo | Kananfleet®',
                'descripcion' => 'Solicite una demostración personalizada de Kananfleet. Teléfono y WhatsApp +52 1 999 200 5672, correo info@administraflotilla.com.',
                'prioridad' => '0.7',
            ],
            '/politica-de-privacidad' => [
                'titulo' => 'Política de privacidad | Kananfleet®',
                'descripcion' => 'Aviso de privacidad de Kananfleet conforme a la Ley Federal de Protección de Datos Personales.',
                'prioridad' => '0.2',
            ],
        ];
    }

    /**
     * Páginas que existen pero no deben aparecer en buscadores.
     */
    public const NO_INDEXAR = [
        '/landing',
        '/gracias-por-contactarnos',
        '/login',
        '/register',
        '/forgot-password',
        '/error-de-pago',
        '/gracias-por-tu-pago',
    ];

    public static function para(string $ruta): array
    {
        $ruta = '/'.ltrim($ruta, '/');
        $pagina = static::paginas()[$ruta] ?? [];

        return [
            'titulo' => $pagina['titulo'] ?? 'Kananfleet® | Software para administrar flotillas y activos',
            'descripcion' => $pagina['descripcion'] ?? static::DESCRIPCION_GENERAL,
            'miga' => $pagina['miga'] ?? null,
            'indexar' => isset(static::paginas()[$ruta]) && ! in_array($ruta, static::NO_INDEXAR, true),
        ];
    }
}
