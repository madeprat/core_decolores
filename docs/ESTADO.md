# Estado del proyecto

**Actualizado:** 12/12/2026

## Fase

Construcción. **E1 construida** (Cursillos, programación desde Excel, compartir y kit para redes, otras diócesis): 0.1.0 validada en la réplica y 0.1.1 instalada; de la 0.2.0 a la 0.8.0, probadas en local y pendientes de instalar en la réplica (la 0.8.0 las incluye todas). Siguiente: E2, con el reparto de contenidos ya hecho. Qué producto se construye: `docs/PRODUCTO.md`.

## Componentes

| Componente | Versión publicada | Pruebas (`/wp3`) | Producción |
|---|---|---|---|
| `decolores-actividades` | 0.8.0 | Pendiente de instalar 0.8.0 | — |

## Entregas

| Entrega | Contenido | Estado |
|---|---|---|
| **E0 · Cimientos** | Método, diagnóstico inicial, estructura del repositorio, CI y empaquetado | Hecha |
| **E1.1 · Cursillos** | The Events Calendar + plugin `decolores-actividades`: sincronización con el servicio nacional, página del Cursillo con diseño corporativo y cuenta atrás, bloque «Próximo Cursillo» | Construida (v0.1.0); validación de Made en la réplica |
| **E1.2 · Programación anual** | Carga desde Excel con vista previa; el Excel manda sobre las actividades que cargó (v0.5.0); descarga de la programación actual (v0.6.0); página propia para las actividades (v0.7.0) | Construida; validación de Made en la réplica |
| **E1.3 · Compartir** | Botones para compartir y «Añadir a mi calendario» (v0.2.0); suscripción al calendario de todos los Cursillos y caché de próximos (v0.4.0); kit para redes con imagen y texto (v0.8.0) | Construida; validación de Made en la réplica |
| **E1.4 · Otras diócesis** | Próximos Cursillos de toda España desde el servicio nacional, con filtros y contacto de cada Secretariado | Construida (v0.3.0); validación de Made en la réplica |
| E2 · Tema | Tema de bloques (propio o hijo de Kadence) que sustituye a OceanWP y Elementor, con el mapa del sitio de D-15 y en castellano, valenciano e inglés. Reparto de contenidos en `docs/E2_MAPA_CONTENIDOS.md` | Pendiente |
| E3 · Palancas | «El mundo está de Cursillo», envío de palancas y estudio de las cartas de palanca (D-12) | Pendiente |
| E4 · Redes | Publicación en Facebook e Instagram y enlace al canal de WhatsApp | Pendiente |
| E5 · Inscripción | Preinscripción con Event Tickets (RSVP); pago online solo si lo decide el Secretariado | Pendiente |
| E6 · Asistente | Bot de ayuda sobre el contenido de la web | Pendiente |

## Acciones pendientes

| Quién | Acción |
|---|---|
| Paco | Leer el diagnóstico inicial y enviar al hosting el mensaje que incluye |
| Paco / hosting | Confirmar las copias de seguridad y hacer una recuperación de prueba en la réplica |
| Paco | Sacar el informe de salud de la web real y compartirlo |
| Made | Nombrar suplentes de cada rol |
| Made | Instalar `decolores-actividades` 0.1.1, crear la casa habitual en Eventos → Recintos y subir las imágenes `decolores-cursillo-N.jpg` |
| Made | Instalar la 0.8.0 y crear la página «Cursillos en otras diócesis» con el bloque del mismo nombre |
| Made | Probar la carga con `docs/plantillas/ejemplo_actividades.xlsx` en la réplica |
| Paco / Secretariado | Revisar los tipos de actividad de la plantilla (hoja «Listas») |
| Secretariado | Aprobar los textos para redes (Eventos → De Colores → Ajustes) |
| Secretariado | Aprobar el texto que aparece encima de la lista de otras diócesis (se cambia en Eventos → De Colores) |
| Made | Revisar en Herramientas → Salud del sitio si falla la «petición loopback»; si falla, pedir al hosting el cron de `wp-cron.php` |
| Paco | Confirmar si el Cursillo del 4 al 7 de diciembre está anulado; valorar añadir al servicio nacional los parámetros `desde`, `hasta` y diócesis |

## Riesgos

| Riesgo | Fecha | Medida |
|---|---|---|
| PHP 8.2 sin soporte de seguridad | 31/12/2026 | Pasar a PHP 8.4 (diagnóstico, punto 1) |
| Sin copias de seguridad confirmadas | — | Confirmar con el hosting antes de instalar nada en producción |
| Límite de subida de 2 MB | — | Ampliar a 32 MB antes de instalar los primeros ZIP |

## Accesos y suplentes

| Acceso | Titular | Suplente |
|---|---|---|
| Repositorio GitHub | Made | Pendiente |
| Administración de WordPress | Made, Paco | — |
| Panel del hosting | Pendiente de confirmar | Pendiente |

## Plugins de terceros activos (réplica)

Complianz, Elementor, Essential Addons for Elementor, Limit Login Attempts Reloaded, List category posts, Ocean Extra, Ocean Stick Anything, Site Kit by Google, Smart Slider 3, WP Super Cache, Yoast SEO. Su continuidad se decidirá al sustituir Elementor (E2).
