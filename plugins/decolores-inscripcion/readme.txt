=== De Colores · Inscripción ===
Contributors: madeprat
Requires at least: 6.6
Tested up to: 7.3
Requires PHP: 8.2
Stable tag: 0.3.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inscripción a los Cursillos de la diócesis: formulario corto, seguimiento hasta confirmar la plaza y borrado automático.

== Description ==

* En la página de cada Cursillo de la diócesis que aún no ha empezado, la inscripción sustituye al apartado «Inscripción» de De Colores · Actividades (0.16.0 o posterior), con el Cursillo ya elegido.
* En la página del Cursillo, el formulario está plegado tras «Quiero inscribirme», y arriba de la columna lateral (De Colores · Actividades 0.17.0 o posterior) hay una tarjeta con ese botón y las demás formas de contactar.
* Formas de inscribirse configurables en Eventos → Inscripciones → Ajustes: formulario, teléfono (en el móvil llama; en el ordenador copia el número), WhatsApp, correo y una indicación «en persona» (dónde y cuándo).
* Bloque «Inscripción: cómo contactar» (o `[decolores_inscripcion_contacto]`): recuadro corto para la portada.
* Bloque «Inscripción a un Cursillo» (o shortcode `[decolores_inscripcion]`): la persona elige el Cursillo (o «todavía no sé la fecha») y deja su nombre y su teléfono; el correo es opcional. Dice cómo y cuándo prefiere que la llamen. `?cursillo=ID` en la dirección elige el Cursillo.
* Eventos → Inscripciones: inscripciones por Cursillo con su estado (Nueva, Contactada, Plaza confirmada, No sigue), botones para llamar, escribir por WhatsApp o por correo, descarga en CSV para la Intendencia, cómo nos han conocido, ajustes y botón para crear la página «Inscripción» en todos los idiomas. Aviso en el menú y en el escritorio de las inscripciones nuevas.
* Aviso por correo al Secretariado (sin datos personales salvo que se pida) y acuse a la persona si dejó su correo.
* Protección de datos: información básica junto al formulario, consentimiento expreso con casilla sin marcar (la inscripción revela creencias religiosas), prueba del consentimiento, borrado automático (30 días después del Cursillo o 6 meses sin fecha, configurable), exportar y borrar los datos de una persona desde Herramientas, texto para la política de privacidad. No guarda la dirección IP.
* Protección contra spam: campo trampa, ficha firmada con tiempo mínimo y un máximo de 5 envíos por hora y conexión.

Necesita The Events Calendar. Los Cursillos son los eventos de la categoría de Cursillos de De Colores · Actividades que aún no han empezado.

== Copyright ==

De Colores · Inscripción, (c) 2026 Madelaine Rosalía Castro Taks. GPL-2.0-or-later.

== Changelog ==

= 0.3.1 · 13/12/2026 =
* Corregido: en la página del Cursillo, los campos y el botón «Enviar mi inscripción» se salían del recuadro del formulario.

= 0.3.0 · 13/12/2026 =
* En la página del Cursillo, el formulario se abre con «Quiero inscribirme»; tarjeta de inscripción arriba de la columna lateral. WhatsApp con el teléfono de contacto si no hay enlace.

= 0.2.0 · 13/12/2026 =
* La inscripción va en la página de cada Cursillo. Formas de inscribirse configurables: formulario, teléfono, WhatsApp, correo y «en persona». Bloque «Inscripción: cómo contactar».

= 0.1.0 · 13/12/2026 =
* Primera versión: formulario, seguimiento, avisos, descarga, página «Inscripción» y protección de datos.
