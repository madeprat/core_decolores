=== De Colores · Actividades ===
Contributors: madeprat
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 8.2
Requires Plugins: the-events-calendar
Stable tag: 0.19.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Cursillos del servicio nacional del MCC España y actividades desde Excel como eventos de The Events Calendar, con página de evento, cuenta atrás, Cursillos de otras diócesis, calendario de suscripción y kit para redes.

== Description ==

* Cursillos: lee cada día los Cursillos de la diócesis del servicio nacional del MCC España y los crea, actualiza o anula como eventos de The Events Calendar, con organizador por diócesis, casa habitual, imagen y resumen automáticos. No borra eventos ni sobrescribe lo completado a mano.
* Actividades: carga la programación desde un Excel (.xlsx) o CSV con vista previa; el Excel manda sobre las actividades que cargó. Se puede descargar la programación actual para corregirla.
* Página de evento propia para Cursillos y actividades: compartir, cuenta atrás, lugar con «Cómo llegar», inscripción o más información, organizador, «Añadir a mi calendario» y siguientes eventos.
* Bloque y shortcode `[decolores_proximo_cursillo]`; shortcode `[decolores_cuenta_atras id="…"]`.
* Bloque y shortcode «Próximas actividades» `[decolores_proximas_actividades cantidad="3"]`.
* Bloque y shortcode «Próximos Cursillos» `[decolores_proximos_cursillos cantidad="6"]`.
* Filtro `decolores_datos_sitio` con el nombre de la diócesis y el contacto del Secretariado, para el tema.
* Bloque y shortcode `[decolores_cursillos_espana]`: próximos Cursillos de toda España con filtros y contacto de cada Secretariado.
* Calendario de suscripción de todos los Cursillos: `/?decolores-calendario=cursillos`.
* Kit para redes (Eventos → Kit para redes): imagen para publicación y para estados, y texto con el enlace, de cada evento.

Ajustes en Eventos → De Colores.

== Créditos ==

Incluye la fuente Open Sans (SIL Open Font License 1.1, ver assets/fuentes/OFL.txt), reducida a los caracteres del castellano y el valenciano.

== Copyright ==

De Colores · Actividades, (c) 2026 Madelaine Rosalía Castro Taks. GPL-2.0-or-later.

== Changelog ==

= 0.19.0 · 16/12/2026 =
* Las actividades no muestran el contacto de las inscripciones a los Cursillos: su enlace («Inscribirme» si es un formulario), su organizador o el correo general.

= 0.18.1 · 13/12/2026 =
* «Sincronizar ahora» ya no se corta en hostings lentos: las fichas de otras diócesis se descargan solo con el tiempo que queda. Aviso si la sincronización automática no se está ejecutando.

= 0.18.0 · 13/12/2026 =
* Kit para redes con plan de publicación («Hoy toca publicar»), aviso diario por correo a quien publica, «Ya está publicado» y compartir desde el móvil. Redes y canal de WhatsApp configurables.

= 0.17.0 · 13/12/2026 =
* Filtro `decolores_evento_lateral`: otro plugin puede poner una tarjeta arriba de la columna lateral del evento.

= 0.16.0 · 13/12/2026 =
* La página de cada evento admite la inscripción de otro plugin (filtro `decolores_inscripcion_evento`) y una tarjeta suya arriba de la columna lateral (filtro `decolores_evento_lateral`); el apartado de inscripción lleva el ancla `#inscripcion`.

= 0.15.1 · 13/12/2026 =
* Se retira «El mundo está de Cursillo», que pasa a su propio plugin. Mismo funcionamiento que la 0.14.1.

= 0.14.1 · 13/12/2026 =
* Autoría: Madelaine Rosalía Castro Taks.

= 0.14.0 · 13/12/2026 =
* Los tipos de Cursillo (Mixto, Hombres, Mujeres, Jóvenes, Matrimonios) salen en el idioma de la página.

= 0.13.2 · 13/12/2026 =
* Los textos del plugin se cargan siempre junto con los del tema, también en valenciano e inglés.

= 0.13.1 · 13/12/2026 =
* Fechas y textos del plugin en el idioma de la página (valenciano e inglés).

= 0.13.0 · 13/12/2026 =
* El tema puede pedir los datos de la diócesis en otro idioma de Polylang.

= 0.12.1 · 13/12/2026 =
* Las actividades sin foto muestran su fecha en un recuadro, para que todas las tarjetas sean iguales.

= 0.12.0 · 13/12/2026 =
* «Próximo Cursillo» más compacto con la foto de fondo; «Próximos Cursillos» con fecha destacada; teléfono agrupado.

= 0.11.0 · 13/12/2026 =
* Bloque «Próximos Cursillos» y datos de la diócesis para el tema De Colores.

= 0.10.2 · 13/12/2026 =
* Traducido el recuento de Cursillos de «Cursillos en otras diócesis».

= 0.10.1 · 13/12/2026 =
* Colores por defecto del manual de marca del OMCC y mejor contraste en el rótulo del tipo de actividad.

= 0.10.0 · 13/12/2026 =
* Traducciones al valenciano y al inglés, y textos de los ajustes traducibles con Polylang.

= 0.9.0 · 13/12/2026 =
* Bloque y shortcode «Próximas actividades» para la portada y Postcursillo.

= 0.8.0 · 12/12/2026 =
* Kit para redes (Eventos → Kit para redes): imagen para publicación y para estados e historias, y texto con el enlace, de cada Cursillo y actividad.

= 0.7.0 · 12/12/2026 =
* Las actividades (Ultreyas, retiros, Escuela…) usan la misma página que los Cursillos, adaptada: tipo, fecha y horario, «Más información» y «Próximas actividades».

= 0.6.0 · 12/12/2026 =
* «Descargar la programación actual»: Excel con las actividades de hoy en adelante, tal como están en la web, para corregirlo y volver a subirlo.

= 0.5.0 · 12/12/2026 =
* Carga de la programación de actividades desde Excel (.xlsx) o CSV, con vista previa de lo que se crea, cambia o va a la papelera. El Excel manda: se puede subir tantas veces como se quiera.

= 0.4.0 · 12/12/2026 =
* Calendario de suscripción con todos los Cursillos (Google Calendar, iPhone, Outlook), con cambios y anulaciones.
* Caché de los próximos Cursillos: la portada no consulta la base de datos en cada visita.

= 0.3.0 · 12/12/2026 =
* Nuevo bloque «Cursillos en otras diócesis» y shortcode [decolores_cursillos_espana]: próximos Cursillos de toda España, con filtros por mes, diócesis y tipo y el contacto de cada Secretariado.

= 0.2.0 · 12/12/2026 =
* Página propia para cada Cursillo: cabecera con botones para compartir, imagen, datos, cuenta atrás, inscripción, columna con lugar, detalles, organizador y calendario, y próximos Cursillos.
* Estilos resistentes a los temas (OceanWP) y sin el recuadro azul.

= 0.1.3 · 12/12/2026 =
* El organizador de cada Cursillo es el Secretariado de su diócesis, con los datos de la ficha de la diócesis del servicio nacional.

= 0.1.2 · 12/12/2026 =
* La diócesis del servicio nacional se muestra en la tarjeta del Cursillo.
* Extracto automático de cada Cursillo con una plantilla configurable.

= 0.1.1 · 12/12/2026 =
* Organizador, casa habitual e imagen destacada asignados automáticamente a los Cursillos que no los tienen.
* Recuadro «Datos del servicio nacional» en la edición del evento.
* Shortcode [decolores_cuenta_atras id="…"] y etiquetas para compartir con imagen.

= 0.1.0 · 12/12/2026 =
* Primera versión: sincronización con el servicio nacional, tarjeta del Cursillo con cuenta atrás y bloque «Próximo Cursillo».
