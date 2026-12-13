# Estado del proyecto

**Actualizado:** 13/12/2026

## Fase

Construcción, todo en la réplica (`/wp3`); nada en la web real todavía.

- **E1 · Cursillos y actividades:** construida e instalada. Falta la comprobación completa (acciones pendientes).
- **E2 · Tema:** terminada. Portada de una página en castellano, valenciano e inglés; páginas interiores y noticias con diseño común; textos y traducciones aprobados por el Secretariado (D-20); sin OceanWP ni Elementor.
- **E3 · Palancas:** instalada en la réplica, en pruebas: cartas de palanca anónimas (`decolores-palancas` 0.3.1) y «El mundo está de Cursillo» (`decolores-mundo` 0.5.0, rediseñado, con las funciones de tripodapp); ambos leen los Cursillos propios de los eventos de la web, sincronizados o no (D-21).

## Componentes

| Componente | Última versión | Réplica | Web real |
|---|---|---|---|
| `decolores-actividades` | 0.15.1 | 0.14.1 instalada (la 0.15.1 funciona igual) | — |
| `decolores-tema` | 0.16.0 | 0.14.2 instalada; 0.15.0 y 0.16.0 por instalar | — |
| `decolores-palancas` | 0.3.1 | 0.3.0, en pruebas | — |
| `decolores-mundo` | 0.5.0 | 0.4.1, en pruebas | — |

Los ZIP están en `versiones/`.

## Acciones pendientes

| Quién | Acción |
|---|---|
| Made | Probar «El mundo está de Cursillo» y las cartas de palanca en la página «Palancas» (`MANUAL_GESTOR.md`) |
| Made | Dejar de ofrecer en tripodapp la carga de boletines de «El mundo está de Cursillo» cuando la web lo sustituya |
| Made | Instalar `decolores-tema` 0.16.0, `decolores-mundo` y `decolores-palancas`, pasar el asistente (diseño, Palancas, menú e idiomas) y fijar una noticia para ver la destacada |
| Made | Comprobar E1: Sincronizar ahora, página de un Cursillo, carga del Excel de ejemplo (`docs/plantillas/ejemplo_actividades.xlsx`), «Cursillos en otras diócesis» y Eventos → Kit para redes |
| Made | Crear la casa habitual en Eventos → Recintos y elegirla en los ajustes; subir las imágenes `decolores-cursillo-N.jpg`; rellenar WhatsApp y correo de contacto |
| Made | Borrar Smart Slider 3 si ninguna página lo usa; llevar a la papelera «Pago de entradas» y «Pedido completado» |
| Made | Revisar en Herramientas → Salud del sitio si falla la «petición loopback»; si falla, pedir al hosting el cron de `wp-cron.php` |
| Made | Nombrar suplentes de cada rol |
| Paco / hosting | Pasar a PHP 8.4, ampliar la subida a 32 MB y convertir la base de datos a utf8mb4 (`docs/historico/DIAGNOSTICO_INICIAL.md`) |
| Paco | Confirmar si el Cursillo del 4 al 7 de diciembre está anulado; valorar añadir al servicio nacional los parámetros `desde`, `hasta` y diócesis |
| Secretariado | Aprobar los tipos de actividad de la plantilla del Excel (hoja «Listas») |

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

Activos: The Events Calendar, Polylang, Complianz, Limit Login Attempts Reloaded, List category posts y Smart Slider 3 (por retirar). Desactivados: Yoast SEO y WP Super Cache. Retirados el 13/12/2026, tras comprobar que ninguna página publicada dependía de ellos: Elementor, Essential Addons for Elementor, Ocean Extra, Ocean Stick Anything, Site Kit by Google, OceanWP y su tema hijo. Temas: De Colores, Kadence y uno «Twenty» de emergencia.
