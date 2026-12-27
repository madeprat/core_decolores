# Estado del proyecto

**Actualizado:** 27/12/2026

## Fase

La web nueva ya se ve en `cursillosvalencia.es`: tema De Colores, tres idiomas y página «Palancas» con el globo y las cartas (visto el 27/12/2026). Falta confirmar qué versiones hay instaladas en ella.

- **E1 · Cursillos y actividades:** hecha y comprobada en la réplica.
- **E2 · Tema:** terminada. Portada de una página en castellano, valenciano e inglés; páginas interiores y noticias con diseño común; textos y traducciones aprobados por el Secretariado (D-20); sin OceanWP ni Elementor.
- **E3 · Palancas:** instalada en la réplica, en pruebas: cartas de palanca anónimas (`decolores-palancas`) y «El mundo está de Cursillo» (`decolores-mundo`); ambos leen los Cursillos propios de los eventos de la web, sincronizados o no (D-21).
- **E4 · Redes:** construida, sin instalar: plan de publicación, aviso por correo a quien publica, compartir desde el móvil y canal de WhatsApp en el pie (D-23).
- **E5 · Inscripción:** comprobada en la réplica de punta a punta, también los correos (`decolores-inscripcion`): formulario «te llamamos» en la página de cada Cursillo, formas de contacto configurables, seguimiento hasta confirmar la plaza y borrado automático (D-22).

## Componentes

| Componente | Última versión | Réplica | Web real |
|---|---|---|---|
| `decolores-actividades` | 0.19.0 | 0.17.0, en pruebas | Por confirmar |
| `decolores-tema` | 0.24.2 | 0.21.0, en pruebas | Instalado; versión por confirmar |
| `decolores-inscripcion` | 0.3.1 | 0.3.1, comprobada | Por confirmar |
| `decolores-palancas` | 0.3.1 | 0.3.0, en pruebas | Instalado; versión por confirmar |
| `decolores-mundo` | 0.6.0 | 0.4.1, en pruebas | Instalado; versión por confirmar |

Los ZIP están en `versiones/`.

## Acciones pendientes

| Quién | Acción |
|---|---|
| Made | Confirmar en la web real (Plugins y Apariencia → Temas) qué versiones hay instaladas |
| Made | Instalar `decolores-mundo` 0.6.0, primero en la réplica, antes de publicar la versión de Peregrino APP que entrega palancas en las webs (D-25) |
| Made | Contar a Paco que Peregrino APP leerá el servicio nacional y las fichas de las diócesis |
| Claude | Peregrino APP: leer el servicio nacional y entregar la palanca en la web de la diócesis o por correo; después, cambiar la página del globo de tripodapp por el aviso (D-25) |
| Made | Dejar de cargar boletines y cerrar la hoja de Google y su formulario cuando los usuarios tengan esa versión de la aplicación |
| Made | Instalar `decolores-actividades` 0.19.0 y el tema 0.24.2; en Eventos → De Colores → Ajustes, poner Facebook, Instagram, el canal de WhatsApp y el correo de quien publica en redes; probar el kit desde el móvil (compartir y «Ya está publicado») |
| Made | Instalar las últimas versiones de `decolores-mundo` y `decolores-palancas` y probar la página «Palancas» y la noticia destacada |
| Made | Crear la casa habitual en Eventos → Recintos y elegirla en los ajustes; subir las imágenes `decolores-cursillo-N.jpg` |
| Made | Revisar en Herramientas → Salud del sitio si falla la «petición loopback» (el aviso «Action Scheduler: past-due actions» apunta a eso); si falla, pedir al hosting el cron de `wp-cron.php`: sin él no se sincroniza, no se borran los datos a tiempo ni llegan los avisos de redes |
| Made | Nombrar suplentes de cada rol |
| Secretariado | Confirmar quién es el responsable de los datos de la inscripción (el Secretariado o el Arzobispado, con su delegado de protección de datos) y el correo para ejercer los derechos, y ponerlos en Eventos → Inscripciones → Ajustes; completar la política de privacidad con el texto que propone la web (Ajustes → Privacidad) |
| Paco / hosting | Antes del 31/12: pasar a PHP 8.4; activar el cron (llamar a `wp-cron.php` cada 15 minutos) y dejar que la web se llame a sí misma (The Events Calendar avisa de que no llega a su API REST, `wp-json/tribe/events/v1`, y se acumulan tareas sin hacer); ampliar la subida a 32 MB y el tiempo máximo de 30 a 120 segundos; convertir la base de datos a utf8mb4; revisar los ~900 MB de la carpeta `wp3` que no son medios, plugins ni temas (pedido por WhatsApp el 13/12/2026) |
| Paco | Valorar pedir al servicio nacional los parámetros `desde`, `hasta` y diócesis |
| Paco | Contar qué quiere publicar o proteger en una zona privada de la Escuela, para quién y qué pasaría si se filtrara (D-24) |

## Riesgos

| Riesgo | Fecha | Medida |
|---|---|---|
| PHP 8.2 sin soporte de seguridad | 31/12/2026 | Pasar a PHP 8.4 |
| Límite de subida de 2 MB | — | Las fotos del móvil suelen pasar de 2 MB y no se pueden subir; los ZIP sí caben. Ampliar a 32 MB |
| Base de datos en utf8 y no utf8mb4 | — | Los emojis se pierden al guardar. Convertir con el hosting |

Copias de seguridad confirmadas por Paco el 13/12/2026.

## Accesos y suplentes

| Acceso | Titular | Suplente |
|---|---|---|
| Repositorio GitHub | Made | Pendiente |
| Administración de WordPress | Made, Paco | — |
| Panel del hosting | Pendiente de confirmar | Pendiente |

## Plugins de terceros (réplica)

Activos: The Events Calendar, Polylang, Complianz, Limit Login Attempts Reloaded y List category posts. Desactivados: Yoast SEO y WP Super Cache. Retirados el 13/12/2026, tras comprobar que ninguna página publicada dependía de ellos: Elementor, Essential Addons for Elementor, Ocean Extra, Ocean Stick Anything, Site Kit by Google, Smart Slider 3, OceanWP y su tema hijo. Temas: De Colores, Kadence y uno «Twenty» de emergencia.
