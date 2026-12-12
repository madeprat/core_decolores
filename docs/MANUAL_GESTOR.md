# Manual del gestor de contenidos

Qué hay que hacer en la web, paso a paso. Todo se hace desde el panel de WordPress.

## Cursillos

Los Cursillos **no se dan de alta en la web**. Se leen solos, una vez al día, del servicio nacional del MCC España, donde el Secretariado ya los registra. Si un Cursillo se anula allí, en la web aparece como **Cancelado**.

### Ver el estado de la sincronización

1. Entra en **Eventos → De Colores**.
2. Arriba verás cuándo fue la última sincronización y cuándo será la próxima.
3. En **Registro** aparece el resultado de cada sincronización. Si pone **Error**, el detalle explica el motivo y no se ha cambiado ningún Cursillo.

### Sincronizar en el momento

Si acabas de dar de alta o de anular un Cursillo en el servicio nacional y no quieres esperar al día siguiente:

1. Entra en **Eventos → De Colores**.
2. Pulsa **Sincronizar ahora**.

### Lo que se completa solo

A cada Cursillo que no los tenga, la sincronización le añade:

- **Organizador:** el Secretariado de la diócesis del Cursillo, con el correo, el teléfono y la web que figuran en el servicio nacional. Si esos datos cambian, se corrigen en el servicio nacional y la web los recoge sola.
- **Casa habitual:** la elegida en los ajustes.
- **Imagen destacada:** una del grupo de imágenes de los ajustes, siempre la misma para el mismo Cursillo.
- **Extracto:** un resumen con el tipo, la diócesis y las fechas, según la plantilla de los ajustes. Si lo editas a mano, ya no se cambia.

Si un Cursillo ya tiene organizador, casa o imagen, no se toca.

La casa es el lugar físico donde se celebra el Cursillo, con su dirección y su mapa. Créala una vez en **Eventos → Recintos** y elígela en los ajustes como casa habitual.

### Completar o cambiar un Cursillo

1. Entra en **Eventos** y abre el Cursillo.
2. Cambia el **lugar** si es en otra casa, la imagen si quieres otra, o escribe en el contenido lo que convenga: horarios, qué llevar…
3. Pulsa **Actualizar**.

El recuadro **Datos del servicio nacional** muestra el número, el tipo, las fechas y si está anulado. Esos datos vienen siempre del servicio nacional: si hay que corregirlos, se corrigen allí.

## Imágenes de los Cursillos

1. Prepara las imágenes: horizontales (16:9), de al menos 1200 px de ancho y de menos de 2 MB. Que sean propias o con permiso de uso, y con autorización de las personas que aparezcan.
2. Nómbralas `decolores-cursillo-1.jpg`, `decolores-cursillo-2.jpg`, `decolores-cursillo-3.jpg`…
3. Súbelas en **Medios → Añadir nuevo archivo de medios** y escribe en cada una un **texto alternativo** que la describa.

Con ese nombre se usan solas. Si prefieres elegirlas una a una, ve a **Eventos → De Colores → Imágenes de los Cursillos → Elegir imágenes**.

Las imágenes se asignan en la siguiente sincronización. Para verlas ya, pulsa **Sincronizar ahora**.

### Lo que no hay que hacer

- No borres un Cursillo para «quitarlo» de la web: si está anulado, anúlalo en el servicio nacional. Si lo envías a la papelera, la sincronización lo respeta y no lo vuelve a crear.
- No crees Cursillos a mano en **Eventos**: se duplicarían con los del servicio nacional.

## Próximo Cursillo en la portada

1. Edita la página donde quieras mostrarlo.
2. Pulsa **+**, busca **Próximo Cursillo** y añádelo.
3. Guarda.

Se actualiza solo: siempre muestra el siguiente Cursillo no anulado, con su imagen y su cuenta atrás.

Para la cuenta atrás de un Cursillo concreto, escribe en la página `[decolores_cuenta_atras id="123"]`, cambiando 123 por el número del evento (aparece en la dirección cuando lo editas: `post=123`).

## Cargar la programación de actividades

Ultreyas, Escuela, retiros, convivencias y demás actividades se cargan desde la plantilla `Plantilla_actividades.xlsx` con el importador de The Events Calendar. Los Cursillos no: llegan solos.

**Antes de la primera carga**, crea en **Eventos → Recintos** los lugares que vayas a usar. En la plantilla se escriben exactamente con el mismo nombre.

**Preparar el archivo**

1. Rellena la hoja **Actividades** (una actividad por fila). La hoja **Instrucciones** explica cada columna.
2. Guarda el Excel.
3. Para obtener el CSV, la forma segura es Google Drive: sube el Excel, ábrelo con **Hojas de cálculo de Google**, ve a la hoja **Actividades** y elige **Archivo → Descargar → Valores separados por comas (.csv)**. (El Excel en español guarda los CSV con punto y coma y la web no los entiende.)

**Subirlo a la web**

1. **Eventos → Importar**.
2. En «Importar desde», elige **Archivo CSV**.
3. En «Tipo de contenido», elige **Eventos**, sube el archivo y pulsa **Ver vista previa**.
4. Comprueba que cada columna está emparejada con el campo de su mismo nombre y pulsa **Importar**.
5. Al terminar, revisa en **Eventos** que las actividades aparecen con su fecha, lugar y tipo.

**Cambios después de cargar**

- Para cambiar una actividad ya publicada (hora, lugar, título), edítala en **Eventos**, no en el Excel: si vuelves a importar una fila con otra hora o título, la web crea una actividad nueva y deja la antigua.
- Para quitar una actividad, bórrala en **Eventos**: quitar la fila del Excel no la borra de la web.
- Puedes volver a importar el mismo archivo sin miedo a duplicar las filas que no han cambiado.

## Suscribirse al calendario de Cursillos

Cada página de Cursillo tiene la tarjeta **«Todos los Cursillos en tu calendario»**. Quien se suscribe ve los próximos Cursillos en su agenda (Google Calendar, iPhone u Outlook) y recibe solos los cambios y anulaciones. No hay que hacer nada para mantenerlo.

Para compartir la suscripción por WhatsApp o en redes, abre cualquier Cursillo, pulsa con el botón derecho (o mantén pulsado en el móvil) **«Suscribirme en Google Calendar»** y copia el enlace.

## Cursillos en otras diócesis

Lista de los próximos Cursillos de toda España, para quien prefiera asistir a otro por fechas. Se actualiza sola cada día.

1. Crea una página (por ejemplo, «Cursillos en otras diócesis») o edita la que quieras.
2. Pulsa **+**, busca **Cursillos en otras diócesis** y añádelo.
3. Publica o guarda.

Quien la visite puede filtrar por mes, diócesis y tipo, y ve el correo, el teléfono y la web de cada Secretariado. Los Cursillos de nuestra diócesis aparecen marcados y llevan a su página.

El texto que aparece encima de la lista se cambia en **Eventos → De Colores → Ajustes**, en «Texto de “Cursillos en otras diócesis”».

## Ajustes

En **Eventos → De Colores**, sección **Ajustes**, se cambian la persona, el teléfono, el WhatsApp y el correo de contacto (los del botón de inscripción), el nombre del organizador, la casa habitual, las imágenes, los textos y los colores. Los cambios se ven al momento en todas las páginas de Cursillos.
