# Estado del proyecto

**Actualizado:** 13/12/2026

## Fase

Construcción. **E1 construida** (Cursillos, programación desde Excel, compartir y kit para redes, otras diócesis) en `decolores-actividades` 0.8.0, instalada en la réplica (Cursillos y actividades ya aparecen en el calendario). **E3 · Palancas construida** (D-21), pendiente de probar en la réplica. **E2 · Tema: terminada** en la réplica (portada de una página en tres idiomas, páginas interiores y noticias, sin OceanWP ni Elementor). Textos aprobados por el Secretariado el 13/12/2026 (D-20). Las once páginas que enlaza la portada, traducidas al valenciano y al inglés, importadas en la réplica y aprobadas por el Secretariado.

## Componentes

| Componente | Última versión | Pruebas (`/wp3`) | Producción |
|---|---|---|---|
| `decolores-actividades` | 0.15.0 (`versiones/decolores-actividades.zip`) | 0.14.1 instalada; pendiente la 0.15.0 («El mundo está de Cursillo») | — |
| `decolores-tema` | 0.11.0 (`versiones/decolores-tema.zip`) | 0.10.3 activa: portada, menú con banderas, páginas interiores y noticias comprobadas; pendiente la 0.11.0 (portadas cambiadas a mano se conservan) | — |
| `decolores-palancas` | 0.1.0 (`versiones/decolores-palancas.zip`) | Pendiente de instalar | — |

## Entregas

| Entrega | Contenido | Estado |
|---|---|---|
| **E0 · Cimientos** | Método, diagnóstico inicial, repositorio, CI y empaquetado | Hecha |
| **E1.1 · Cursillos** | Sincronización con el servicio nacional, página de evento con diseño corporativo y cuenta atrás, bloque «Próximo Cursillo» | Construida; 0.8.0 instalada en la réplica, falta la comprobación completa |
| **E1.2 · Programación anual** | Carga desde Excel con vista previa, descarga de la programación actual y página propia para las actividades | Construida; 0.8.0 instalada en la réplica, falta la comprobación completa |
| **E1.3 · Compartir** | Botones para compartir, «Añadir a mi calendario», suscripción al calendario de Cursillos y kit para redes | Construida; 0.8.0 instalada en la réplica, falta la comprobación completa |
| **E1.4 · Otras diócesis** | Próximos Cursillos de toda España con filtros y contacto de cada Secretariado | Construida; 0.8.0 instalada en la réplica, falta la comprobación completa |
| E2 · Tema | Tema hijo de Kadence (D-16) con el mapa del sitio de D-15, en castellano, valenciano e inglés con Polylang, sin OceanWP ni Elementor | En curso: portada de una página en los tres idiomas comprobada en la réplica; OceanWP, Elementor y sus complementos ya retirados. Páginas interiores y noticias con diseño común. Textos aprobados por el Secretariado (D-20). Páginas que enlaza la portada traducidas y aprobadas. Quedan en castellano, sin necesidad de traducir (D-19): Calendario, Colabora, Contacto, Oración de la Ultreya y Ultreya de San Pablo |
| E3 · Palancas | «El mundo está de Cursillo» y cartas de palanca anónimas por número (D-21) | Construida: `decolores-actividades` 0.15.0 y `decolores-palancas` 0.1.0; pendiente de instalar y probar en la réplica |
| E4 · Redes | Publicación en Facebook e Instagram y canal de WhatsApp | Pendiente |
| E5 · Inscripción | Preinscripción (RSVP de Event Tickets); pago solo si lo decide el Secretariado | Pendiente |
| E6 · Asistente | Bot de ayuda sobre el contenido de la web | Pendiente |

## Acciones pendientes

| Quién | Acción |
|---|---|
| Made | En la réplica: instalar `decolores-actividades` 0.15.0 y `decolores-palancas` 0.1.0; crear la página «Palancas» con los bloques «El mundo está de Cursillo» y «Cartas de palanca»; probar con un Cursillo próximo (abrir, código, carta de prueba, imprimir, borrar) |
| Made | Comprobar en la réplica (0.8.0 ya instalada): Sincronizar ahora, página de un Cursillo, carga del Excel de ejemplo (`docs/plantillas/ejemplo_actividades.xlsx`), página «Cursillos en otras diócesis» con su bloque, y Eventos → Kit para redes |
| Made | En la réplica: crear la casa habitual en Eventos → Recintos y elegirla en los ajustes; subir las imágenes `decolores-cursillo-N.jpg`; rellenar WhatsApp y correo de contacto en los ajustes |
| Made | Llevar a la papelera de la réplica las páginas «Pago de entradas» y «Pedido completado» |
| Made | Revisar en Herramientas → Salud del sitio si falla la «petición loopback»; si falla, pedir al hosting el cron de `wp-cron.php` |
| Made | En la réplica: actualizar a `decolores-tema` 0.11.0; publicar las 22 páginas traducidas (importadas como «Programada») y volver a pasar «Idiomas» del asistente con «Sustituir también las portadas traducidas…» |
| Made | Nombrar suplentes de cada rol |
| Paco | Leer el diagnóstico inicial (`docs/historico/DIAGNOSTICO_INICIAL.md`) y enviar al hosting el mensaje que incluye |
| Paco / hosting | Confirmar las copias de seguridad y hacer una recuperación de prueba en la réplica |
| Paco | Sacar el informe de salud de la web real y compartirlo |
| Paco | Confirmar si el Cursillo del 4 al 7 de diciembre está anulado; valorar añadir al servicio nacional los parámetros `desde`, `hasta` y diócesis |
| Secretariado | Aprobar los tipos de actividad de la plantilla del Excel (hoja «Listas») |

## Riesgos

| Riesgo | Fecha | Medida |
|---|---|---|
| PHP 8.2 sin soporte de seguridad | 31/12/2026 | Pasar a PHP 8.4 (diagnóstico, punto 1) |
| Sin copias de seguridad confirmadas | — | Confirmar con el hosting antes de instalar nada en producción |
| Límite de subida de 2 MB | — | Ampliar a 32 MB (el plugin ocupa 150 KB y el tema 8 KB; Kadence y Polylang se instalan desde el directorio y no pasan por el límite) |
| Base de datos en utf8 y no utf8mb4 | — | Los emojis no se guardan; convertir con el hosting (diagnóstico) |

## Accesos y suplentes

| Acceso | Titular | Suplente |
|---|---|---|
| Repositorio GitHub | Made | Pendiente |
| Administración de WordPress | Made, Paco | — |
| Panel del hosting | Pendiente de confirmar | Pendiente |

## Plugins de terceros (réplica)

Activos (13/12/2026): The Events Calendar, De Colores · Actividades, Polylang, Complianz, Limit Login Attempts Reloaded, List category posts, Smart Slider 3. Desactivados por Made: Yoast SEO y WP Super Cache. Retirados el 13/12/2026 tras comprobar que ninguna página publicada dependía de ellos: Elementor, Essential Addons for Elementor, Ocean Extra, Ocean Stick Anything, Site Kit by Google y los temas OceanWP y su hijo. Event Tickets se instaló y se quitó. Temas que quedan: De Colores, Kadence y uno «Twenty» de emergencia.
