# Changelog · De Colores · Actividades

## 0.19.0 · 16/12/2026

- Corregido: la página de una actividad ofrecía «Llamar a …» y WhatsApp con la persona de contacto de las inscripciones a los Cursillos. Ahora una actividad se contacta por su enlace, por su organizador (tarjeta «Organiza», con su teléfono y correo) o, si no tiene ninguno de los dos, con «Escribir un correo» al correo general de la diócesis.
- Si el enlace de la actividad es un formulario (Google Forms, Microsoft Forms, Typeform, Jotform, Tally), el botón dice «Inscribirme» en lugar de «Ver más información».

## 0.18.1 · 13/12/2026

- Corregido: «Sincronizar ahora» podía acabar en «Internal Server Error». Tras sincronizar, se descargaban hasta 10 fichas de otras diócesis con 15 segundos de espera cada una; si el servicio tardaba, la petición pasaba del tiempo que permite el hosting y este la cortaba. Ahora esas fichas solo se descargan mientras no hayan pasado 20 segundos (8 segundos de espera cada una; lo que falte, en la siguiente), una ficha que falla no se reintenta en 12 horas y se pide al servidor hasta 120 segundos. Los Cursillos de la diócesis se sincronizan antes, así que no dependen de esas fichas.
- Aviso en Eventos → De Colores si la sincronización automática no se está ejecutando (tareas programadas de WordPress paradas), con lo que hay que pedir al hosting.

## 0.18.0 · 13/12/2026

- **E4 · Redes (D-23).** El kit para redes dice qué toca publicar cada día: en los Cursillos, el anuncio (de 60 a 8 días antes), una semana antes, la víspera y durante el Cursillo; en las actividades, el anuncio (de 30 a 2 días antes) y la víspera; en los anulados, el aviso de la anulación. Lo que no se publica a tiempo se salta.
- «Hoy toca publicar» arriba del kit, con el texto de cada momento («Faltan 7 días…», «Mañana…» y el nuevo «Texto para redes: Cursillo en marcha», con {palancas}), y el botón «Ya está publicado».
- Aviso diario por correo (a las 8:00) a quien publica, si hay algo que publicar ese día y aún no se le ha avisado. Sin datos personales.
- En el móvil, los botones de imagen abren el menú «Compartir» con la imagen y copian el texto; en el ordenador, descargan como antes.
- Ajustes nuevos: página de Facebook, perfil de Instagram (mandan sobre la ficha del servicio nacional), canal de WhatsApp y correo para avisos de redes. El filtro `decolores_datos_sitio` da también `canal_whatsapp`.

## 0.17.0 · 13/12/2026

- Filtro `decolores_evento_lateral` (HTML, id del evento, datos): otro plugin puede poner una tarjeta arriba de la columna lateral de la página del evento. Lo usa De Colores · Inscripción 0.3.0 para su tarjeta «Inscripción abierta». En eventos anulados no se llama.

## 0.16.0 · 13/12/2026

- La página de cada evento deja que otro plugin ponga su propia inscripción en lugar del apartado «Inscripción» (filtro `decolores_inscripcion_evento`, con el id del evento y sus datos). Lo usa De Colores · Inscripción para poner el formulario en la página de cada Cursillo. Sin ese plugin, nada cambia. El apartado lleva el ancla `#inscripcion`.

## 0.15.1 · 13/12/2026

- Se retira el bloque «El mundo está de Cursillo», su ajuste de texto y sus estilos, añadidos en la 0.15.0: pasa a un plugin propio para no mezclar funciones (D-21). El plugin queda igual que en la 0.14.1. La 0.15.0 no llegó a instalarse.

## 0.15.0 · 13/12/2026

- Bloque «El mundo está de Cursillo» (retirado en la 0.15.1).

## 0.14.1 · 13/12/2026

- Autoría con el nombre completo, Madelaine Rosalía Castro Taks, y su web (cabecera y readme).

## 0.14.0 · 13/12/2026

- Los tipos de Cursillo del servicio nacional (Mixto, Hombres, Mujeres, Jóvenes, Matrimonios) se muestran en el idioma de la página: en «Próximo Cursillo», la lista de próximos Cursillos, la página del Cursillo y el filtro de otras diócesis. Un tipo desconocido sale como viene (D-19).

## 0.13.2 · 13/12/2026

- El plugin y el tema comparten el dominio de traducción `decolores`, y WordPress solo recuerda una carpeta por dominio: cuando Polylang recargaba las traducciones de la página, solo volvían las del tema y los bloques del plugin salían en castellano. Ahora, cada vez que se cargan las del tema, se cargan también las del plugin.

## 0.13.1 · 13/12/2026

- Las fechas salen en el idioma de la página: meses, días de la semana, abreviaturas y la forma de escribir los intervalos («Del 18 al 21 de febrero de 2027», «Del 18 al 21 de febrer de 2027», «18–21 February 2027»).
- Con Polylang, los textos del plugin se cargan en el idioma de la página una vez que Polylang lo ha decidido; antes podían salir en castellano en las páginas en valenciano o inglés.

## 0.13.0 · 13/12/2026

- El filtro `decolores_datos_sitio` acepta la clave `idioma` (código de Polylang, p. ej. `va`): la persona de contacto y el texto de inscripción salen en ese idioma, con lo escrito en Idiomas → Traducciones de cadenas. Lo usa el tema para montar la portada en cada idioma.

## 0.12.1 · 13/12/2026

- «Próximas actividades» (bloque y pie de la página de evento): una actividad sin imagen destacada muestra en su lugar un recuadro azul con el día y el mes, del mismo tamaño que la foto. Así las tarjetas quedan iguales aunque unas tengan foto y otras no.

## 0.12.0 · 13/12/2026

- Bloque «Próximo Cursillo»: si tiene foto, la foto va de fondo con un velo azul y encima el título, las fechas, la cuenta atrás y el botón (dorado). Pasa de ocupar una foto 16:9 a todo el ancho a unos 400 px de alto. Sin foto, igual que antes.
- Bloque «Próximos Cursillos»: cada Cursillo es una tarjeta enlazada con la fecha destacada (días y mes) en un recuadro azul, el título y las fechas con el tipo.
- El teléfono de contacto que se da al tema sale agrupado («680 52 44 62»).

## 0.11.0 · 13/12/2026

- Nuevo bloque «Próximos Cursillos» y shortcode `[decolores_proximos_cursillos cantidad="6"]`: lista de los próximos Cursillos de la diócesis con sus fechas, número y tipo, enlazados a su página. Sin Cursillos, muestra el texto de los ajustes para cuando no hay próximo.
- Filtro `decolores_datos_sitio` para el tema: nombre de la diócesis, dirección, teléfono, correo, WhatsApp, persona de contacto, redes y texto de inscripción. Manda lo escrito en los ajustes y lo que falte sale de la ficha de la diócesis del servicio nacional (solo de la caché: nunca hace una petición al pintar la página).

## 0.10.2 · 13/12/2026

- Traducido al valenciano y al inglés el recuento «%d Cursillos» de «Cursillos en otras diócesis», que la herramienta de traducciones no detectaba por ser un plural.

## 0.10.1 · 13/12/2026

- Colores por defecto según el manual de marca del OMCC: principal `#1E3663` (azul del OMCC) y acento dorado `#C88A28`. Solo cambian en instalaciones que no hayan guardado sus propios colores; en las demás se cambian en Eventos → De Colores → Ajustes.
- El rótulo del tipo de actividad (bloque «Próximas actividades» y pie de la página de evento) pasa del color de acento al principal: el dorado sobre blanco no llegaba al contraste mínimo (2,95:1). El acento queda para fondos con texto oscuro, bordes y adornos.

## 0.10.0 · 13/12/2026

- Traducciones al valenciano (código de idioma `ca`) y al inglés (`en_GB`) de todos los textos del plugin, en `languages/`. Con Polylang, cada página muestra el plugin en su idioma.
- Con Polylang activo, los textos de los ajustes que se ven en la web (texto de inscripción, texto cuando no hay próximo Cursillo, texto de «Cursillos en otras diócesis» y persona de contacto) aparecen en Idiomas → Traducciones de cadenas, grupo «De Colores», y se muestran en el idioma de la página. Sin Polylang, todo sigue igual.
- Los títulos y descripciones de los bloques también se traducen. Los dos textos del panel lateral del bloque «Próximas actividades» en el editor siguen en castellano.

## 0.9.0 · 13/12/2026

- Nuevo bloque «Próximas actividades» y shortcode `[decolores_proximas_actividades cantidad="3"]`: las próximas actividades que no son Cursillos (Ultreyas, Escuela, retiros…), sin las anuladas, con su tipo, fechas e imagen si la tienen, y un botón «Ver el calendario». En el editor se elige cuántas mostrar (de 1 a 12). Si no hay ninguna, lo dice.
- Mismo diseño que «Próximas actividades» al pie de la página de cada evento.

## 0.8.0 · 12/12/2026

- Nueva pantalla «Eventos → Kit para redes» con los próximos Cursillos y actividades. Para cada uno: imagen para publicación (1080×1350, Instagram y Facebook), imagen para estados de WhatsApp e historias (1080×1920) y un texto listo para copiar con el enlace a su página. Accesible para administradores y editores.
- Imágenes con el diseño corporativo (colores de los ajustes, foto destacada si la hay, franja «ANULADO» si se anula), generadas en el servidor con GD y guardadas en `uploads/decolores-kit`; se rehacen solas cuando cambia el evento.
- Textos para redes configurables en los ajustes, con marcadores; las líneas con marcadores vacíos no aparecen.
- Recuadro «Kit para redes» en la edición de cada evento publicado.
- Incluye Open Sans (OFL) reducida a los caracteres del castellano y el valenciano.

## 0.7.0 · 12/12/2026

- Todas las páginas de evento usan la página propia, no solo las de los Cursillos. En las actividades: el tipo como antetítulo; «Fecha» y «Horario» si dura un día (o «Empieza» y «Termina» con hora si dura varios); «Sobre esta actividad»; «Más información» con el enlace de la actividad y el contacto; horario en «Detalles», y «Próximas actividades» al final. La suscripción al calendario de Cursillos solo aparece en los Cursillos.
- Etiquetas para compartir (Open Graph) también en las actividades.
- Sin dirección del lugar, la tarjeta «Lugar» ya no muestra una coma suelta ni «Cómo llegar».

## 0.6.0 · 12/12/2026

- Botón «Descargar la programación actual» en «Programación de actividades»: genera la plantilla rellena con las actividades cargadas desde Excel de hoy en adelante, tal como están ahora en la web (fechas y horas como valores de Excel). Si se vuelve a subir sin tocar, todo sale «sin cambios».
- La descripción se guarda tal como vino del Excel (`_decolores_descripcion_excel`) para devolverla igual al descargar, sin perder el formato que se le haya dado en la web.
- Los botones de descarga y el formulario de subida se ven siempre, también con una vista previa pendiente.

## 0.5.0 · 12/12/2026

- Nueva sección «Programación de actividades» en Eventos → De Colores: se sube el Excel de la plantilla (o un CSV, con comas o punto y coma) y, antes de cambiar nada, se ve qué actividades se crean, cuáles cambian o se recuperan de la papelera y cuáles van a la papelera. Hay que confirmar.
- El Excel manda sobre las actividades cargadas desde Excel: cambiar una fila actualiza su actividad; quitarla lleva la actividad a la papelera si aún no ha pasado. Si el archivo tiene filas con errores, no se retira nada. Las celdas vacías de lugar, resumen, descripción y enlace no borran lo escrito en la web.
- Entiende fechas y horas de Excel y escritas a mano (23/01/2027, 2027-01-23, 18:30, 18.30, 18h), y explica cada fila con error.
- Lugares y organizadores se buscan por nombre; si no existen, se crean solo con el nombre y se avisa en el registro. Sin organizador, se pone el Secretariado de la propia diócesis.
- Lee los .xlsx sin librerías externas (con la extensión zip de PHP o, si falta, con la copia de PclZip de WordPress).
- Plantilla descargable desde la misma pantalla.

## 0.4.0 · 12/12/2026

- Calendario de suscripción con todos los Cursillos en `/?decolores-calendario=cursillos` (formato iCal): los futuros y los de los últimos 3 meses, con su lugar y enlace. Los anulados se publican como cancelados, para que desaparezcan de la agenda de quien está suscrito. Cada Cursillo conserva su identificador aunque cambie de fecha o de título.
- En la página de cada Cursillo, nueva tarjeta «Todos los Cursillos en tu calendario» con «Suscribirme en Google Calendar» y «Suscribirme en iPhone u Outlook».
- Caché de los próximos Cursillos (bloque «Próximo Cursillo», cuenta atrás y «Próximos Cursillos» de cada página) y del calendario: se vacían al cambiar cualquier evento, al sincronizar y al guardar los ajustes, y la de próximos caduca cuando empieza el primero.

## 0.3.0 · 12/12/2026

- Nuevo bloque «Cursillos en otras diócesis» y shortcode `[decolores_cursillos_espana]`: próximos Cursillos de toda España agrupados por mes, con filtros por mes, diócesis y tipo (sin recargar la página), aviso de «Se está celebrando» y «Anulado», y el correo, teléfono y web de cada Secretariado. Los de la propia diócesis enlazan a su página.
- Texto configurable encima de la lista, que recuerda hablar con el padrino o el Secretariado antes de inscribirse en otra diócesis.
- La lista se guarda en caché: se renueva con la sincronización diaria (la misma consulta al servicio nacional) y, si el servicio falla, se muestra la última copia buena. Las fichas de las diócesis se descargan poco a poco en cada sincronización.
- Con OceanWP, la página que contiene la lista ocupa todo el ancho.

## 0.2.0 · 12/12/2026

- Página propia para cada Cursillo, que sustituye a la plantilla de evento de The Events Calendar: título con botones para compartir (WhatsApp, Facebook, Telegram, correo y copiar enlace), imagen grande, fila de datos (empieza, termina, lugar), cuenta atrás, «Sobre este Cursillo», inscripción, columna lateral con lugar y «Cómo llegar», detalles, organizador y «Añadir a mi calendario», y los próximos Cursillos.
- Estilos en px y con prioridad frente al tema: con OceanWP los textos ya no salen diminutos ni los botones ilegibles. Se quita el recuadro azul de la tarjeta.
- Con OceanWP, la página del Cursillo ocupa todo el ancho y no repite el título en la banda de cabecera.

## 0.1.3 · 12/12/2026

- El organizador de cada Cursillo es el Secretariado de su diócesis («Secretariado de Cursillos de Cristiandad de Valencia»), con el correo, el teléfono, la web y las redes de la ficha de la diócesis del servicio nacional (`get-diocesis.php`). Uno por diócesis, al día en cada sincronización.
- Los Cursillos que tenían el organizador genérico de la 0.1.1 pasan al de su diócesis. Un organizador puesto a mano no se cambia.

## 0.1.2 · 12/12/2026

- La diócesis que trae el servicio nacional se guarda y se muestra en la tarjeta del Cursillo («Diócesis de Valencia»).
- Extracto automático de cada Cursillo a partir de una plantilla configurable con {tipo}, {diocesis}, {numero} y {fechas}. Se mantiene al día si cambian las fechas, salvo que alguien lo edite a mano.
- Al compartir el enlace se usa el extracto como descripción.

## 0.1.1 · 12/12/2026

- Organizador automático (el Secretariado, con los datos de contacto de los ajustes), casa habitual e imagen destacada asignados a los Cursillos que no los tienen. Nunca se cambia lo puesto a mano.
- Grupo de imágenes en los ajustes; a cada Cursillo le corresponde siempre la misma. Si no se elige ninguna, se usan las de la biblioteca que empiezan por «decolores-cursillo».
- Recuadro «Datos del servicio nacional» de solo lectura en la edición del evento.
- Shortcode `[decolores_cuenta_atras id="…"]` para la cuenta atrás de un Cursillo concreto.
- El bloque «Próximo Cursillo» muestra la imagen del Cursillo.
- Etiquetas para compartir (Open Graph) en la página de cada Cursillo cuando no hay un plugin de SEO activo.

## 0.1.0 · 12/12/2026

- Sincronización diaria de los Cursillos de la diócesis desde el servicio nacional del MCC España como eventos de The Events Calendar, con botón «Sincronizar ahora».
- Sin duplicados (clave diócesis + fecha de inicio); los Cursillos anulados pasan a «Cancelado»; nunca se borra nada ni se sobrescribe lo completado a mano.
- Página del Cursillo con tarjeta corporativa, cuenta atrás y contacto para inscribirse.
- Bloque y shortcode «Próximo Cursillo».
- Pantalla de ajustes con registro de sincronizaciones.
