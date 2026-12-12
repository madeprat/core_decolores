# Estado del proyecto

**Actualizado:** 13/12/2026

## Fase

Construcción. **E1 construida** (Cursillos, programación desde Excel, compartir y kit para redes, otras diócesis) en `decolores-actividades` 0.8.0, probada en un WordPress local con OceanWP y pendiente de validar en la réplica. **E2 · Tema en curso:** decidido el tema hijo de Kadence (D-16) y Polylang (D-13); `decolores-tema` 0.1.0 construido con los patrones de las secciones, pendiente de probar en la réplica.

## Componentes

| Componente | Última versión | Pruebas (`/wp3`) | Producción |
|---|---|---|---|
| `decolores-actividades` | 0.8.0 (`versiones/decolores-actividades.zip`) | 0.1.1 instalada; pendiente la 0.8.0 | — |
| `decolores-tema` | 0.1.0 (`versiones/decolores-tema.zip`) | Pendiente | — |

## Entregas

| Entrega | Contenido | Estado |
|---|---|---|
| **E0 · Cimientos** | Método, diagnóstico inicial, repositorio, CI y empaquetado | Hecha |
| **E1.1 · Cursillos** | Sincronización con el servicio nacional, página de evento con diseño corporativo y cuenta atrás, bloque «Próximo Cursillo» | Construida; validar 0.8.0 en la réplica |
| **E1.2 · Programación anual** | Carga desde Excel con vista previa, descarga de la programación actual y página propia para las actividades | Construida; validar 0.8.0 en la réplica |
| **E1.3 · Compartir** | Botones para compartir, «Añadir a mi calendario», suscripción al calendario de Cursillos y kit para redes | Construida; validar 0.8.0 en la réplica |
| **E1.4 · Otras diócesis** | Próximos Cursillos de toda España con filtros y contacto de cada Secretariado | Construida; validar 0.8.0 en la réplica |
| E2 · Tema | Tema hijo de Kadence (D-16) con el mapa del sitio de D-15, en castellano, valenciano e inglés con Polylang, sin OceanWP ni Elementor | En curso: tema 0.1.0 construido; faltan prueba en la réplica, ajuste del plugin a Kadence, páginas e idiomas |
| E3 · Palancas | «El mundo está de Cursillo», envío de palancas y estudio de las cartas de palanca (D-12) | Pendiente |
| E4 · Redes | Publicación en Facebook e Instagram y canal de WhatsApp | Pendiente |
| E5 · Inscripción | Preinscripción (RSVP de Event Tickets); pago solo si lo decide el Secretariado | Pendiente |
| E6 · Asistente | Bot de ayuda sobre el contenido de la web | Pendiente |

## Acciones pendientes

| Quién | Acción |
|---|---|
| Made | Instalar la 0.8.0 en la réplica (ZIP de `versiones/` en GitHub) y comprobar: Sincronizar ahora, página de un Cursillo, carga del Excel de ejemplo (`docs/plantillas/ejemplo_actividades.xlsx`), página «Cursillos en otras diócesis» con su bloque, y Eventos → Kit para redes |
| Made | En la réplica: crear la casa habitual en Eventos → Recintos y elegirla en los ajustes; subir las imágenes `decolores-cursillo-N.jpg`; rellenar WhatsApp y correo de contacto en los ajustes |
| Made | Llevar a la papelera de la réplica las páginas «Pago de entradas» y «Pedido completado» |
| Made | Revisar en Herramientas → Salud del sitio si falla la «petición loopback»; si falla, pedir al hosting el cron de `wp-cron.php` |
| Made | En la réplica: instalar Kadence y `decolores-tema` 0.1.0 y verlos con «Vista previa en vivo» sin activarlos; contar qué se ve mal en la portada y en la página de un Cursillo |
| Made | Nombrar suplentes de cada rol |
| Paco | Leer el diagnóstico inicial (`docs/historico/DIAGNOSTICO_INICIAL.md`) y enviar al hosting el mensaje que incluye |
| Paco / hosting | Confirmar las copias de seguridad y hacer una recuperación de prueba en la réplica |
| Paco | Sacar el informe de salud de la web real y compartirlo |
| Paco | Confirmar si el Cursillo del 4 al 7 de diciembre está anulado; valorar añadir al servicio nacional los parámetros `desde`, `hasta` y diócesis |
| Secretariado | Aprobar los textos configurables: texto para redes, texto de «Cursillos en otras diócesis» y tipos de actividad de la plantilla (hoja «Listas») |

## Riesgos

| Riesgo | Fecha | Medida |
|---|---|---|
| PHP 8.2 sin soporte de seguridad | 31/12/2026 | Pasar a PHP 8.4 (diagnóstico, punto 1) |
| Sin copias de seguridad confirmadas | — | Confirmar con el hosting antes de instalar nada en producción |
| Límite de subida de 2 MB | — | Ampliar a 32 MB (la 0.8.0 ocupa 150 KB y cabe; el tema y otros plugins pueden no caber) |
| Base de datos en utf8 y no utf8mb4 | — | Los emojis no se guardan; convertir con el hosting (diagnóstico) |

## Accesos y suplentes

| Acceso | Titular | Suplente |
|---|---|---|
| Repositorio GitHub | Made | Pendiente |
| Administración de WordPress | Made, Paco | — |
| Panel del hosting | Pendiente de confirmar | Pendiente |

## Plugins de terceros (réplica)

Activos: The Events Calendar, Complianz, Elementor, Essential Addons for Elementor, Limit Login Attempts Reloaded, List category posts, Ocean Extra, Ocean Stick Anything, Site Kit by Google, Smart Slider 3. Desactivados por Made: Yoast SEO y WP Super Cache. Event Tickets se instaló y se quitó. La continuidad de cada uno se decide en la E2, al sustituir Elementor; OceanWP, Ocean Extra y Ocean Stick Anything se retiran al terminarla (D-16).
