@extends('layouts.kanan')
@section('contenido')
    @push('css')
        <style>
            .bg-kanan { background-color: #004c98; }

            #faq { padding: 9em 0 6em; background: #f5f7fa; }
            .faq-eyebrow { color: #004c98; font-size: .85rem; letter-spacing: .12em; text-transform: uppercase; margin-bottom: .75rem; }
            .faq-titulo { font-size: clamp(2rem, 3.4vw, 2.9rem); line-height: 1.1; color: #0e1726; margin-bottom: 1rem; }
            .faq-intro { font-size: 1.1rem; line-height: 1.6; color: #475569; max-width: 34ch; }

            .faq-lateral { position: sticky; top: 110px; }
            .faq-ayuda { margin-top: 2rem; padding: 1.5rem; border-radius: 10px; background: #004c98; color: #fff; }
            .faq-ayuda p { margin: 0 0 1rem; line-height: 1.5; }
            .faq-ayuda .btn { background: #91a435; border-color: #91a435; color: #fff; font-weight: 600; }
            .faq-ayuda .btn:hover { background: #7d8e2c; border-color: #7d8e2c; }

            .faq-lista { display: flex; flex-direction: column; gap: .75rem; }
            .faq-item { background: #fff; border: 1px solid #dde3ea; border-radius: 10px; overflow: hidden; transition: border-color .2s, box-shadow .2s; }
            .faq-item[open] { border-color: #b9cce3; box-shadow: 0 8px 24px rgba(0, 76, 152, .08); }
            .faq-item summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 1rem; padding: 1.25rem 1.5rem; }
            .faq-item summary::-webkit-details-marker { display: none; }
            .faq-item summary:hover .faq-pregunta { color: #004c98; }
            .faq-item summary:focus-visible { outline: 2px solid #004c98; outline-offset: -2px; }
            .faq-num { flex: none; width: 2.25rem; height: 2.25rem; border-radius: 50%; background: #eef3fa; color: #004c98; font-weight: 700; font-size: .9rem; display: flex; align-items: center; justify-content: center; }
            .faq-pregunta { flex: 1; margin: 0; font-size: 1.15rem; line-height: 1.35; color: #0e1726; transition: color .2s; }
            .faq-icono { flex: none; width: 1.5rem; height: 1.5rem; position: relative; }
            .faq-icono::before, .faq-icono::after { content: ""; position: absolute; left: 50%; top: 50%; width: 14px; height: 2px; background: #004c98; transform: translate(-50%, -50%); transition: transform .2s; }
            .faq-icono::after { transform: translate(-50%, -50%) rotate(90deg); }
            .faq-item[open] .faq-icono::after { transform: translate(-50%, -50%) rotate(0deg); }

            .faq-respuesta { padding: 0 1.5rem 1.5rem calc(1.5rem + 2.25rem + 1rem); color: #334155; font-size: 1rem; line-height: 1.65; }
            .faq-respuesta p, .faq-respuesta li { font-size: 1rem; line-height: 1.65; color: #334155; }
            .faq-respuesta p { margin-bottom: .9rem; }
            .faq-respuesta ul { list-style: none; padding: 0; margin: 0 0 .9rem; }
            .faq-respuesta li { position: relative; padding-left: 1.75rem; margin-bottom: .55rem; }
            .faq-respuesta li::before { content: ""; position: absolute; left: 0; top: .3em; width: 1.05rem; height: 1.05rem; background: url(/img/icons/check.svg) center / contain no-repeat; }
            .faq-respuesta strong { color: #0e1726; }
            .faq-dato { display: inline-block; color: #004c98; font-weight: 700; }

            @media (max-width: 991px) {
                #faq { padding-top: 7em; }
                .faq-lateral { position: static; margin-bottom: 2rem; }
                .faq-intro { max-width: none; }
            }
            @media (max-width: 575px) {
                .faq-item summary { padding: 1rem; gap: .75rem; }
                .faq-num { width: 1.9rem; height: 1.9rem; font-size: .8rem; }
                .faq-pregunta { font-size: 1.05rem; }
                .faq-respuesta { padding: 0 1rem 1.25rem; }
            }
        </style>
    @endpush

    <section id="faq">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="faq-lateral">
                        <div class="faq-eyebrow source-bold">Preguntas frecuentes</div>
                        <h1 class="faq-titulo source-bold">Todo lo que necesita saber sobre Kananfleet</h1>
                        <p class="faq-intro source-regular">
                            Resolvemos las dudas más comunes sobre el software, su implementación, integraciones y resultados.
                        </p>
                        <div class="faq-ayuda">
                            <p class="source-regular">¿Tiene más preguntas? Le mostramos Kananfleet en una demostración personalizada sin costo.</p>
                            <a href="/contacto" class="btn source-bold">Solicitar demo</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="faq-lista">

                        <details class="faq-item" open>
                            <summary>
                                <span class="faq-num">01</span>
                                <h2 class="faq-pregunta source-bold">¿Qué es Kananfleet y para qué sirve un sistema TMS?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Kananfleet® es un software web y móvil para la administración y gestión de flotillas (TMS). Está diseñado para ser fácil de usar e implementar, y ayuda a empresas con flota propia —vehículos utilitarios, transporte de carga terrestre, transporte de personal, maquinaria agroindustrial, maquinaria de construcción, entre otros— a:</p>
                                <ul>
                                    <li>Tener control en tiempo real sobre la disponibilidad de sus unidades.</li>
                                    <li>Conocer en detalle el costo de operación de cada vehículo o máquina.</li>
                                    <li>Medir indicadores de productividad de toda la flotilla desde un solo lugar.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">02</span>
                                <h2 class="faq-pregunta source-bold">¿Cómo sé si mi empresa necesita un software de gestión de flotilla?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Si alguna de las siguientes situaciones le resulta familiar, Kananfleet puede ayudarle:</p>
                                <ul>
                                    <li>Su flotilla supera los 20 vehículos (camiones, tractos, rabones, tortons, dollys, remolques u otros).</li>
                                    <li>Controla su flota en Excel o en sistemas aislados que no se comunican entre sí.</li>
                                    <li>Su equipo invierte demasiado tiempo generando reportes y, aun así, la información no siempre es exacta.</li>
                                    <li>El costo de operación de su flota es elevado y necesita reducirlo.</li>
                                    <li>No tiene visibilidad inmediata sobre vehículos disponibles, estatus de unidades, tiempos en taller, repuestos pendientes o rentabilidad por viaje.</li>
                                    <li>Tiene un alto índice de unidades descompuestas o reparaciones no programadas.</li>
                                    <li>No cuenta con una programación eficiente de viajes, entregas o fletes.</li>
                                    <li>Desconoce si cada viaje o entrega fue rentable.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">03</span>
                                <h2 class="faq-pregunta source-bold">¿Cuánto puedo ahorrar al implementar Kananfleet en mi empresa?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Las empresas que adoptan un TMS como Kananfleet reportan beneficios medibles:</p>
                                <ul>
                                    <li>Reducción de <span class="faq-dato">hasta el 30%</span> en costos de operación: mantenimiento, combustible, llantas, repuestos, viajes y pago a operadores.</li>
                                    <li>Ahorro de <span class="faq-dato">más del 25%</span> en horas-persona dedicadas a llenar archivos de Excel y generar reportes manuales.</li>
                                    <li>Disminución de <span class="faq-dato">entre el 50% y el 80%</span> en mantenimientos correctivos o no programados.</li>
                                </ul>
                                <p>El retorno de inversión (ROI) depende del tamaño de su flotilla y los problemas específicos que enfrente, pero los resultados suelen ser visibles en los primeros meses de uso.</p>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">04</span>
                                <h2 class="faq-pregunta source-bold">¿Kananfleet sirve para gestionar maquinaria de construcción o agroindustrial?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Sí. Aunque Kananfleet está optimizado para flotillas de vehículos, también cuenta con módulos adaptados para empresas que operan distintos tipos de maquinaria:</p>
                                <ul>
                                    <li><strong>Gestión de activos:</strong> registro y seguimiento de cualquier tipo de máquina o equipo.</li>
                                    <li>Control de operadores y supervisores con checklists digitales.</li>
                                    <li>Alertas y calendarios de mantenimiento preventivo.</li>
                                    <li>Gestión de mantenimiento correctivo con reporte de incidencias y evidencias fotográficas.</li>
                                    <li><strong>Órdenes de mantenimiento:</strong> fechas, horas, responsables, repuestos, costos y causa raíz.</li>
                                    <li>Control de consumo, rendimiento y costos de combustible.</li>
                                    <li>Control de llantas, neumáticos y baterías: tiempo de vida, ubicación y desgaste.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">05</span>
                                <h2 class="faq-pregunta source-bold">¿Cuánto tiempo toma implementar un sistema TMS como Kananfleet?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Para obtener los mejores resultados, el proceso de implementación de Kananfleet requiere en promedio <span class="faq-dato">entre dos y tres meses</span>. Este tiempo contempla:</p>
                                <ul>
                                    <li>Configuración del sistema de acuerdo con las necesidades de su empresa.</li>
                                    <li>Carga y validación de datos históricos e información maestra.</li>
                                    <li>Capacitación de los usuarios clave.</li>
                                    <li>Pruebas de calidad previas a la salida en vivo.</li>
                                    <li>Período de curva de aprendizaje para que el equipo adopte el sistema con confianza.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">06</span>
                                <h2 class="faq-pregunta source-bold">¿Qué necesita mi empresa para implementar Kananfleet con éxito?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Para garantizar una implementación exitosa, recomendamos que su empresa tenga claridad en tres puntos clave:</p>
                                <ul>
                                    <li>Identificar los problemas que desea resolver y estimar cuánto le cuestan actualmente, para poder medir el retorno de inversión.</li>
                                    <li>Definir los objetivos a corto plazo y las métricas que desea monitorear con el sistema, lo que facilita alinear a todos los equipos durante la implementación.</li>
                                    <li>Designar al personal responsable de operar y alimentar el sistema. Un TMS que no se usa de manera constante o con datos de calidad no generará los resultados esperados.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">07</span>
                                <h2 class="faq-pregunta source-bold">¿Kananfleet se integra con SAP, GPS u otros sistemas ERP?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Sí. Kananfleet ofrece distintas opciones de integración:</p>
                                <ul>
                                    <li><strong>SAP Business One (SAP B1):</strong> Kananfleet cuenta con una integración certificada por SAP a nivel internacional, que incluye intercambio de datos en módulos de activo fijo, artículos, almacén de llantas y repuestos, centros de costo, cuentas contables, dimensiones financieras, facturas de deudores y proveedores, entre otros.</li>
                                    <li><strong>GPS de terceros:</strong> sincronización automática del kilometraje con sistemas GPS externos.</li>
                                    <li><strong>Otros ERP:</strong> pueden desarrollarse por separado interfaces para integración con ODOO, NetSuite de Oracle, Microsoft Dynamics 365, Microsip, EPICOR, Novasoft, Holded, Softland y otros sistemas, según las necesidades de su empresa. En caso de requerirse es necesario dimensionar el alcance de dicha interfaz, así como los tiempos y costos relacionados.</li>
                                </ul>
                            </div>
                        </details>

                        <details class="faq-item">
                            <summary>
                                <span class="faq-num">08</span>
                                <h2 class="faq-pregunta source-bold">¿Qué tipo de empresas ya utilizan Kananfleet?</h2>
                                <span class="faq-icono" aria-hidden="true"></span>
                            </summary>
                            <div class="faq-respuesta source-regular">
                                <p>Kananfleet es utilizado por empresas de distintos sectores que operan flotillas propias:</p>
                                <ul>
                                    <li><strong>Transporte y logística:</strong> Transcar, Transportes Noroccidental, Transportes Estrada, Freji Transportación Especializada, Global Naval TF, Transportes Platino, Transportes Mokavi, entre otras.</li>
                                    <li><strong>Comercialización (retail, menudeo y mayoreo):</strong> Química Industrial, PetroMayab, Flimsa, Ferrepega, Materiales Vite, Industrias Boris, Alumayab, entre otras.</li>
                                    <li><strong>Alimentos y bebidas:</strong> Coca-Cola, Squirt, Naturasol, Fruit2day, entre otras.</li>
                                    <li><strong>Servicios:</strong> INMSO, Summit, Materiales Cukulcan, Finvivir, Guatex, entre otras.</li>
                                    <li><strong>Agroindustria:</strong> Industrias Kaki, Raiker, entre otras.</li>
                                </ul>
                            </div>
                        </details>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Datos estructurados para que Google muestre las preguntas en los resultados --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "FAQPage",
        "mainEntity": [
            {"@@type": "Question", "name": "¿Qué es Kananfleet y para qué sirve un sistema TMS?", "acceptedAnswer": {"@@type": "Answer", "text": "Kananfleet® es un software web y móvil para la administración y gestión de flotillas (TMS), fácil de usar e implementar. Ayuda a empresas con flota propia a tener control en tiempo real sobre la disponibilidad de sus unidades, conocer el costo de operación de cada vehículo o máquina y medir indicadores de productividad desde un solo lugar."}},
            {"@@type": "Question", "name": "¿Cómo sé si mi empresa necesita un software de gestión de flotilla?", "acceptedAnswer": {"@@type": "Answer", "text": "Si su flotilla supera los 20 vehículos, la controla en Excel o sistemas aislados, invierte demasiado tiempo en reportes, tiene costos de operación elevados, no tiene visibilidad sobre disponibilidad, taller o rentabilidad por viaje, o tiene muchas reparaciones no programadas, Kananfleet puede ayudarle."}},
            {"@@type": "Question", "name": "¿Cuánto puedo ahorrar al implementar Kananfleet en mi empresa?", "acceptedAnswer": {"@@type": "Answer", "text": "Las empresas que adoptan un TMS como Kananfleet reportan reducción de hasta el 30% en costos de operación, ahorro de más del 25% en horas-persona dedicadas a reportes manuales y disminución de entre el 50% y el 80% en mantenimientos correctivos o no programados."}},
            {"@@type": "Question", "name": "¿Kananfleet sirve para gestionar maquinaria de construcción o agroindustrial?", "acceptedAnswer": {"@@type": "Answer", "text": "Sí. Cuenta con módulos para gestión de activos, operadores con checklists digitales, mantenimiento preventivo y correctivo, órdenes de mantenimiento, combustible, y llantas, neumáticos y baterías."}},
            {"@@type": "Question", "name": "¿Cuánto tiempo toma implementar un sistema TMS como Kananfleet?", "acceptedAnswer": {"@@type": "Answer", "text": "En promedio entre dos y tres meses, incluyendo configuración, carga y validación de datos, capacitación de usuarios clave, pruebas de calidad y curva de aprendizaje."}},
            {"@@type": "Question", "name": "¿Qué necesita mi empresa para implementar Kananfleet con éxito?", "acceptedAnswer": {"@@type": "Answer", "text": "Identificar los problemas a resolver y su costo actual, definir objetivos a corto plazo y métricas a monitorear, y designar al personal responsable de operar y alimentar el sistema."}},
            {"@@type": "Question", "name": "¿Kananfleet se integra con SAP, GPS u otros sistemas ERP?", "acceptedAnswer": {"@@type": "Answer", "text": "Sí. Tiene integración certificada por SAP con SAP Business One, sincronización de kilometraje con GPS de terceros y puede desarrollar interfaces con otros ERP como ODOO, NetSuite, Microsoft Dynamics 365, Microsip, EPICOR y otros."}},
            {"@@type": "Question", "name": "¿Qué tipo de empresas ya utilizan Kananfleet?", "acceptedAnswer": {"@@type": "Answer", "text": "Empresas de transporte y logística, comercialización, alimentos y bebidas, servicios y agroindustria, como Transcar, Transportes Estrada, Química Industrial, PetroMayab, Coca-Cola, Squirt, INMSO e Industrias Kaki, entre otras."}}
        ]
    }
    </script>
@endsection
