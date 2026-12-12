# Changelog · De Colores · Actividades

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
