# Manual del gestor de contenidos

Qué hay que hacer en la web, paso a paso. Todo se hace desde el panel de WordPress.

## Cómo está pensada la web

### Una historia en una sola página

La portada acompaña a quien llega, de la curiosidad a la comunidad. Cada sección responde a una pregunta, en el orden en que suele hacérsela:

1. **Bienvenida:** ¿dónde estoy? Saludo del Movimiento en la diócesis, y la noticia destacada si la hay.
2. **Próximo Cursillo:** ¿cuándo es el siguiente? Cuenta atrás, fechas y el botón para inscribirse.
3. **El Movimiento:** ¿qué es esto? Un Movimiento de Iglesia, integrado en la diócesis.
4. **El Cursillo:** ¿es para mí? Qué es un Cursillo, qué se vive en él y cómo inscribirse o contactar.
5. **Después del Cursillo:** ¿y después qué? La Ultreya y la Escuela de responsables, para no quedarse solo.
6. **Trípode:** ¿cómo se mantiene la fe? Oración, formación y acción.
7. **Actualidad:** ¿qué está pasando? Próximas actividades y últimas noticias.
8. **Pie:** ¿cómo os encuentro? Contacto, logotipo de la diócesis, enlaces y redes, igual en todas las páginas.

Las páginas que salen de la portada siguen la misma idea. La de cada Cursillo lo cuenta todo: cuándo, dónde y quién organiza, y lleva la inscripción. La de Palancas responde a sus propias cuatro preguntas (en «El mundo está de Cursillo»). Cada cosa se hace en un solo sitio: uno se inscribe en la página de su Cursillo y escribe una palanca en la de Palancas. Así nunca hay dos caminos que digan cosas distintas.

### El enfoque

- **Poco mantenimiento.** Los Cursillos no se escriben a mano: se leen cada día del servicio nacional, o de **Eventos** en una diócesis que no esté en él. La foto, el resumen y el organizador se completan solos. El menú, el pie, la franja de novedades y las páginas de Inscripción y Palancas los monta el asistente. Lo que cada diócesis tiene de propio (nombre, teléfono, correo, WhatsApp, logotipo, formas de inscribirse) se escribe una vez en los ajustes y sale en todas partes.
- **Nada viejo ni incoherente.** Lo que caduca se retira solo: la cuenta atrás pasa al siguiente Cursillo, los pasados y los anulados dejan de ofrecer inscripción, la franja de novedades se renueva al publicar y en el globo solo salen los Cursillos vigentes. Un dato vive en un solo sitio, así que cambiarlo allí lo cambia en toda la web. Lo único que queda escrito en la portada al montarla son sus textos, que se cambian como cualquier página.
- **Protección de datos desde el principio.** Se pide lo mínimo para ayudar a la persona: nombre y teléfono para inscribirse, nada en las palancas, que van a un número de participante y nunca a un nombre. Quien se inscribe da su consentimiento expreso, con la información a la vista. Todo se borra solo en un plazo fijado. El aviso al Secretariado no lleva datos personales salvo que se pida, y los componentes De Colores no envían nada fuera de la web: sin analítica con datos personales y sin fuentes, iconos ni librerías de otros servidores.
- **Ninguna puerta sin cerrar.** Los formularios públicos tienen límite de envíos y protección contra spam, y las inscripciones y las cartas de palanca solo las ven los administradores (o quien ellos decidan).
- **Para cualquier diócesis.** Nada está escrito para Valencia: otra diócesis instala los mismos componentes, pasa el asistente, rellena sus ajustes y tiene la misma web, en los idiomas que use.

## Cursillos

Los Cursillos **no se dan de alta en la web**. Se leen solos, una vez al día, del servicio nacional del MCC España, donde el Secretariado ya los registra. Si un Cursillo se anula allí, en la web aparece como **Anulado**.

### Ver el estado de la sincronización

1. Entra en **Eventos → De Colores**.
2. Arriba verás cuándo fue la última sincronización y cuándo será la próxima.
3. En **Registro** aparece el resultado de cada sincronización. Si pone **Error**, el detalle explica el motivo y no se ha cambiado ningún Cursillo.

### Sincronizar en el momento

Si acabas de dar de alta o de anular un Cursillo en el servicio nacional y no quieres esperar al día siguiente:

1. Entra en **Eventos → De Colores**.
2. Pulsa **Sincronizar ahora**.

Si arriba sale el aviso **«La sincronización automática no se está ejecutando»**, las tareas programadas de WordPress están paradas: tampoco se borran a tiempo los datos de las inscripciones ni llegan los avisos de redes. Mira en **Herramientas → Salud del sitio** si falla la «petición loopback» y, si falla, pide al hosting que llame a `wp-cron.php` cada 15 minutos.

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
- Si la diócesis sincroniza con el servicio nacional, no crees Cursillos a mano en **Eventos**: se duplicarían. (Una diócesis que no está en el servicio nacional sí los crea a mano, con la categoría **Cursillo**.)

## Próximo Cursillo en la portada

1. Edita la página donde quieras mostrarlo.
2. Pulsa **+**, busca **Próximo Cursillo** y añádelo.
3. Guarda.

Se actualiza solo: siempre muestra el siguiente Cursillo no anulado, con su imagen y su cuenta atrás.

Para la cuenta atrás de un Cursillo concreto, escribe en la página `[decolores_cuenta_atras id="123"]`, cambiando 123 por el número del evento (aparece en la dirección cuando lo editas: `post=123`).

## Próximas actividades

1. Edita la página donde quieras mostrarlas (por ejemplo, la de inicio).
2. Pulsa **+**, busca **Próximas actividades** y añádelo.
3. Si quieres, en la columna de la derecha elige cuántas mostrar (de 1 a 12; por defecto, 3).
4. Guarda.

Se actualiza solo con las actividades del Excel y las creadas a mano: no incluye los Cursillos (para eso está «Próximo Cursillo») ni las actividades anuladas. Debajo aparece el botón «Ver el calendario».

## La portada

La portada es una sola página larga con todas las secciones; el menú de arriba lleva a cada una. La tarjeta del próximo Cursillo lleva **Quiero inscribirme**, que abre el formulario en la página de ese Cursillo (sin el plugin de inscripción, baja al recuadro de inscripción con el teléfono, el WhatsApp y el correo de **Eventos → De Colores**). En el ordenador, los botones de teléfono copian el número; en el móvil, llaman.

**El pie de la web** es igual en todas las páginas: contacto y logotipo de la diócesis, enlaces («Descubre» y «Vida de comunidad», con **Colabora** si existe la página `…/colabora/` o se elige otra en el asistente) y redes. Se rellena solo con los datos de **Eventos → De Colores** y las páginas elegidas en el asistente. El logotipo de la diócesis (o archidiócesis) y la web a la que lleva se eligen en **Apariencia → Personalizar → De Colores**; con logotipo, no se repite el nombre de la diócesis. Abajo, en una sola línea, el año y los enlaces legales: la política de privacidad elegida en **Ajustes → Privacidad** y la política de cookies (la página que tiene el documento de cookies de **Complianz**). El pie de Kadence (**Apariencia → Personalizar → Pie de página**) ya no se usa: repetía el nombre del Secretariado.

**Lo que se mueve solo:** bajo el menú pasa una franja con el Cursillo en marcha, la próxima actividad y las últimas noticias; se actualiza sola al publicar. Para quitarla: **Apariencia → Personalizar → De Colores**.

**Destacar una noticia:** al editar la entrada, en el panel de la derecha (**Entrada → Estado**), marca **Fijar en la parte superior del blog**. Sale en un recuadro en la bienvenida, en el idioma de la entrada. Para quitarla, desmarca la casilla. Si hay varias fijadas, sale la última.

**Montarla o rehacerla:** **Apariencia → Configurar De Colores**.
1. En **Página de inicio**, elige la página (o «Crear una página nueva») y deja marcadas «Poner en ella el diseño De Colores» y «Usarla como portada». Si la página tenía contenido, se sustituye; lo anterior se recupera desde sus **Revisiones**.
2. En **Enlaces «Leer más»**, elige qué página abre cada enlace (por ejemplo, «Qué es un Cursillo» → *El Cursillo*). Sin página, el enlace lleva a la sección; «Cursillos en otras diócesis» usa la página que tenga esa lista y, si no hay ninguna, el asistente la crea.
3. En **Inscripción** y **Palancas** (salen si están instalados esos plugins), deja marcadas las casillas: crean esas páginas en los tres idiomas.
4. En **Menú**, elige el menú de la cabecera: queda El Movimiento, El Cursillo, Después del Cursillo, Actualidad, Contacto, el botón dorado **Palancas** y las banderas, sin mover lo demás. «Inicio» se quita porque el logotipo ya lleva a la portada. Con varios idiomas, cada menú se pone solo en la cabecera de su idioma.
5. Pulsa **Guardar y configurar**.

**Cambiar textos y fotos:** una vez montada, la portada es una página más y se cambia a mano, sin ayuda técnica.
1. En **Páginas**, abre la portada del idioma que quieras cambiar: «Inicio» en castellano, y sus traducciones («Inici», «Home») en valenciano e inglés.
2. Pulsa sobre el texto y escribe. Para cambiar una foto, selecciónala y pulsa **Reemplazar**.
3. Pulsa **Actualizar**. Si te equivocas, en **Revisiones** (panel derecho) se recupera cualquier versión anterior.

Lo que cambies a mano se conserva aunque se actualice el tema: el asistente reconoce la portada cambiada y deja sin marcar «Poner en ella el diseño De Colores», con un aviso. Si se marca, la portada vuelve al diseño original y los cambios quedan solo en sus revisiones. Lo mismo con las portadas traducidas: el asistente no las toca si tienen cambios hechos a mano, salvo que se marque «Sustituir también las portadas traducidas que tengan cambios hechos a mano».

El nombre de la diócesis, el teléfono y el correo se toman de los ajustes de **Eventos → De Colores** y del servicio nacional. En el pie y en la franja se actualizan solos; en la portada (bienvenida e inscripción) quedan escritos al montarla: si cambian, cámbialos también en la página o vuelve a poner el diseño.

**Una sección suelta en otra página:** botón **+** → **Patrones** → categoría **De Colores**.

## Textos en valenciano e inglés

Con los idiomas activados (Polylang):

- **Páginas:** en **Páginas**, cada página tiene una columna por idioma. Pulsa el **+** del idioma para crear su traducción y escríbela.
- **Cursillos y actividades:** no se traducen. Se ven en todos los idiomas, y sus botones y rótulos salen solos en el idioma de quien visita.
- **Noticias y páginas sin traducir:** no es obligatorio traducirlas. Mientras no haya ninguna noticia en valenciano o en inglés, la portada de ese idioma muestra las noticias en castellano; en cuanto publiques una en ese idioma (desde la noticia, en la caja **Idiomas**, pulsa **+** junto al idioma), se mostrarán solo las de ese idioma. Los «Leer más» llevan a la página traducida si existe y, si no, a la original.
- **Textos de los ajustes** (inscripción, «no hay próximo Cursillo», otras diócesis, persona de contacto): **Idiomas → Traducciones**, grupo **De Colores** (deja vacía la casilla «Español»). Escribe la traducción en cada idioma y pulsa **Guardar cambios**. Si cambias el texto en castellano en los ajustes, vuelve aquí a traducirlo. La inscripción y la persona de contacto también están escritas en la portada de cada idioma: cámbialas allí a mano, o pasa otra vez **Apariencia → Configurar De Colores → Idiomas** si esa portada no tiene otros cambios hechos a mano.

## Cargar la programación de actividades

Ultreyas, Escuela, retiros, convivencias y demás actividades se cargan desde un Excel. Los Cursillos no: llegan solos.

**La primera vez**

1. Ve a **Eventos → De Colores**, apartado **Programación de actividades**, y pulsa **o la plantilla vacía**.
2. Rellena la hoja **Actividades**: una actividad por fila. La hoja **Instrucciones** explica cada columna. Las fechas y horas se escriben como siempre (23/01/2027, 18:30). Si no pones hora, la actividad dura todo el día.

**Si no tienes el Excel a mano**

Pulsa **Descargar la programación actual**. Bajará un Excel con las actividades de hoy en adelante, tal como están en la web. Corrígelo y súbelo como se explica abajo. (Las actividades que se crearon a mano en Eventos, sin el Excel, no aparecen en él.)

**Subirlo (la primera vez y cada vez que cambie algo)**

1. En el mismo apartado, pulsa **Seleccionar archivo**, elige el Excel y pulsa **Ver qué va a cambiar**.
2. La web enseña lo que va a hacer: actividades **nuevas**, las que **cambian**, las que van **a la papelera** y, si las hay, las filas con errores (con el motivo).
3. Si está bien, pulsa **Confirmar y cargar**. Si no, **Cancelar**, corrige el Excel y vuelve a subirlo.

**Cómo funciona**

- El Excel manda. Para cambiar la hora, el lugar o el texto de una actividad, cámbialo en el Excel y vuelve a subirlo. Para quitarla, borra su fila y vuelve a subirlo: irá a la papelera de Eventos, de donde se puede recuperar.
- Si cambias el título o la fecha de inicio, la web la entiende como otra actividad: crea la nueva y lleva la antigua a la papelera.
- Las actividades que ya han pasado no se tocan aunque no estén en el Excel.
- Si el Excel tiene filas con errores, esas filas no se cargan y no se retira ninguna actividad hasta que lo corrijas.
- Si un lugar u organizador no existe, se crea solo con el nombre; complétalo después en **Eventos → Recintos** u **Organizadores**.
- Lo que añadas en la web (imagen, una descripción más larga) se conserva mientras esa fila del Excel no cambie. Si cambia, la web pone lo que diga el Excel, pero las celdas vacías no borran nada.

**Contacto de una actividad.** Una actividad no lleva la persona de contacto de las inscripciones a los Cursillos. Su página ofrece:
- el **enlace** de la actividad (columna «Enlace» o **Sitio web del evento**): si es un formulario (Google Forms, Microsoft Forms…), el botón dice **Inscribirme**; si no, **Ver más información**;
- el **organizador** (columna «Organiza» o **Organizadores**), con su teléfono y correo, en la columna de la derecha;
- si no tiene ni enlace ni organizador con teléfono o correo, **Escribir un correo** al correo general de la diócesis.

**El lugar** sale con su dirección y el enlace **Cómo llegar**, que abre el mapa en el móvil o en el navegador. No se incrusta un mapa en la página, aunque el recinto tenga marcado «Mostrar mapa»: el mapa de Google pone cookies de terceros, que exigirían el permiso de cada visitante, y haría la página más lenta.

## Publicar en las redes (kit para redes)

La web dice **qué toca publicar cada día** y lo deja preparado. No publica sola: quien lleva las redes lo comparte desde el móvil en un par de toques.

**Una vez**, en **Eventos → De Colores → Ajustes**:
1. **Página de Facebook**, **Perfil de Instagram** y **Canal de WhatsApp** (en WhatsApp: el canal → **Compartir** → **Copiar enlace**). Salen en el pie de la web; el canal, también con el enlace «Sigue nuestro canal de WhatsApp». Si Facebook o Instagram están vacíos, se usan los de la ficha de la diócesis en el servicio nacional.
2. **Correo para avisos de redes:** el de quien publica. Los días que toca publicar algo le llega un correo con la lista y el enlace al kit.

**Cuándo toca publicar** cada evento:
- **Cursillo:** el anuncio (entre dos meses y una semana antes), una semana antes, la víspera y durante el Cursillo, para pedir oración y palancas.
- **Actividad:** el anuncio (en el mes anterior) y la víspera.
- **Anulado:** un aviso de la anulación.

Si un momento pasa sin publicarse, se salta: no se acumulan avisos atrasados.

**Cada vez que toca**, en **Eventos → Kit para redes** (mejor desde el móvil, con la sesión de la web abierta):
1. En **Hoy toca publicar** está cada evento con el texto de ese momento («Faltan 7 días…», «Mañana…»).
2. Pulsa **Imagen para publicación** (muro de Instagram y Facebook) o **Imagen para estado e historia** (estados de WhatsApp, canal e historias). En el móvil se abre el menú **Compartir**: elige Instagram, Facebook o WhatsApp. El texto ya está copiado: pégalo al publicar. En el ordenador, la imagen se descarga y el texto se copia con **Copiar texto**.
3. Pulsa **Ya está publicado**. Deja de salir en «Hoy toca publicar» y no se vuelve a avisar.

Debajo están **todos los próximos**, con su plan («Cuándo publicar»), por si quieres adelantarte. No hay que diseñar nada: la imagen se hace sola con los colores de la web y, si el evento tiene imagen destacada, la usa. Si cambia algo del evento (fecha, lugar, anulación), la imagen y el texto se actualizan solos.

Los textos se cambian en **Eventos → De Colores → Ajustes**: «Texto para redes» de Cursillos, de actividades y «Cursillo en marcha». Las palabras entre llaves, como {fechas} o {palancas}, se sustituyen por los datos de cada evento. No uses emojis: la web no los guarda.

También se llega al kit desde la pantalla de edición de cada evento, con el botón **Abrir el kit**.

## Suscribirse al calendario de Cursillos

Cada página de Cursillo tiene la tarjeta **«Todos los Cursillos en tu calendario»**. Quien se suscribe ve los próximos Cursillos en su agenda (Google Calendar, iPhone u Outlook) y recibe solos los cambios y anulaciones. No hay que hacer nada para mantenerlo.

Para compartir la suscripción por WhatsApp o en redes, abre cualquier Cursillo, pulsa con el botón derecho (o mantén pulsado en el móvil) **«Suscribirme en Google Calendar»** y copia el enlace.

## Cursillos en otras diócesis

Lista de los próximos Cursillos de toda España, para quien prefiera asistir a otro por fechas. Se actualiza sola cada día.

La página la crea el asistente (**Apariencia → Configurar De Colores**) si no existe, y a ella lleva «¿Otra fecha? Cursillos en otras diócesis» de la portada. Para ponerla en otra página: pulsa **+**, busca **Cursillos en otras diócesis**, añádelo y guarda.

Quien la visite puede filtrar por mes, diócesis y tipo, y ve el correo, el teléfono y la web de cada Secretariado. Los Cursillos de nuestra diócesis aparecen marcados y llevan a su página.

El texto que aparece encima de la lista se cambia en **Eventos → De Colores → Ajustes**, en «Texto de “Cursillos en otras diócesis”».

## El mundo está de Cursillo

La página responde por orden a cuatro preguntas: quién está de Cursillo ahora (tarjetas con su botón), cómo acompañarle (el globo con la ficha del Cursillo y su palanca), qué palancas han llegado (mural) y cuándo son los próximos (lista con buscador). Arriba, el botón principal envía una palanca al Cursillo nuestro que esté abierto. En el globo, los nuestros van en dorado, los que se celebran ahora en rojo y los próximos en azul. Se actualiza solo con la sincronización diaria. Nuestros Cursillos salen de **Eventos** (categoría **Cursillo**), tal como estén en la web: si uno se anula o se despublica, desaparece del globo.

1. En **Eventos → Palancas del mundo** (o en **Eventos → Cartas de palanca**), abajo, pulsa **Crear la página**. Se crea la página «Palancas» con el globo y las cartas de palanca, en los tres idiomas. Con el tema De Colores no hace falta: lo hace **Apariencia → Configurar De Colores**, que además la pone en el menú. Si más adelante se instala el otro plugin de palancas, el mismo botón aparece como **Añadir los bloques** y los pone al final sin tocar lo demás. En el editor el globo se ve como un recuadro; aparece al ver la página.
2. Quien visita toca un Cursillo. Si es nuestro y faltan 30 días o menos, puede enviar una palanca: elige desde dónde reza y un mensaje de la lista. La palanca viaja al globo y sale en el mural. Si es de otra diócesis, el botón abre su correo hacia el correo de palancas de esa diócesis.

También llegan palancas desde el móvil, con **Peregrino APP**: quien reza por uno de nuestros Cursillos elige un mensaje de la misma lista, y su palanca sale en el globo y en el mural como las demás. No hay que activar nada. Para que la aplicación pueda abrir el Cursillo en nuestro globo, la página «Palancas» tiene que ser la que crea el botón **Crear la página**.

En el globo, **Más opciones** tiene **Modo presentación** (recorre los Cursillos solo, para proyectarlo en una Ultreya; mejor con **Pantalla completa**, que muestra solo el globo), **Compartir** (enlace, WhatsApp y QR para imprimir o proyectar) y **Guardar recuerdo**. La lista de próximos Cursillos tiene buscador y filtros, muestra seis (con «Ver los N Cursillos») y abajo el enlace para descargarla en CSV. El enlace de «Compartir este Cursillo» abre directamente su ficha y, si es nuestro, el formulario de la palanca.

En **Eventos → Palancas del mundo** se ven las palancas de cada Cursillo (para leerlas en el Cursillo) y se cambian los mensajes de la lista (uno por línea) y el plazo de borrado (30 días tras el Cursillo). Una diócesis que no esté en el servicio nacional (por ejemplo, de fuera de España) escribe ahí también su **nombre** y su **lugar en el globo**: en Google Maps, botón derecho sobre su ciudad, clic en los dos números que aparecen arriba y pegarlos. Sus Cursillos los publica en **Eventos** con la categoría **Cursillo**, sin sincronizar con el servicio nacional. Las traducciones de los mensajes se escriben en **Idiomas → Traducciones**, grupo **De Colores**.

## Cartas de palanca

Las cartas van dirigidas a un **número** de participante, nunca a un nombre. Solo los administradores de la web las ven, para imprimirlas, y se borran solas 7 días después del Cursillo.

**Una vez, para tener la página:** es la misma página «Palancas» del globo (ver el apartado anterior).

**Para cada Cursillo, unos días antes:**
1. Asigna un número a cada participante (1, 2, 3…) en vuestra lista, fuera de la web.
2. En **Eventos → Cartas de palanca**, escribe en su fila cuántos participantes hay, marca **Abiertas** y pulsa **Guardar**. Aparece un **código** de 6 letras y números.
3. En la Ultreya, da a conocer la lista de números (con los nombres, de palabra o en papel) y el código. Quien quiera escribir entra en la página, elige el Cursillo, pone el código, elige el número (o «Todos los participantes») y escribe.

**Durante el Cursillo:** en **Eventos → Cartas de palanca**, pulsa **Imprimir** en su fila. Se abre una hoja por participante con sus cartas; las de «para todos» se repiten en cada hoja (en la barra de arriba se puede cambiar para imprimirlas aparte). Pulsa **Imprimir**.

**Después:** las cartas se borran solas a los 7 días (el plazo se cambia abajo, en «Borrado»). Si ya están entregadas, se pueden borrar antes con **Borrar las cartas de…**. Si el código se ha difundido donde no debía, marca **Cambiar** y guarda: el anterior deja de valer.

## Inscripciones

Quien quiere hacer un Cursillo se inscribe **en la página de ese Cursillo**: pulsa **Quiero inscribirme** (en la tarjeta «Inscripción abierta» de la derecha o bajo «Inscríbete en este Cursillo»), se abre el formulario y deja su nombre y su teléfono y dice cómo y cuándo prefiere que le llamen. En la misma tarjeta están las demás formas de contactar. A ella lleva **Quiero inscribirme** de la portada. Quien aún no sabe la fecha usa la página **Inscripción**, donde elige el Cursillo o «todavía no sé la fecha».

**Una vez:**
1. **Apariencia → Configurar De Colores**, casilla **Inscripción** (o **Eventos → Inscripciones**, abajo, **Crear la página**): crea la página «Inscripción» en los tres idiomas.
2. **Eventos → Inscripciones → Ajustes**, «Cómo se inscribe la gente»: marca las formas que ofrecéis (formulario en la web, teléfono, WhatsApp, correo) y, si también se hace en persona, escribe dónde y cuándo. El teléfono, el WhatsApp y el correo son los de **Eventos → De Colores → Ajustes**; si no hay enlace de WhatsApp, el botón de WhatsApp usa el teléfono de contacto (debe ser un móvil con WhatsApp). Sin formulario, en la web solo salen las formas de contacto.

**Cada vez que llega una inscripción:**
1. Llega un correo al Secretariado con el aviso, y en el menú **Eventos → Inscripciones** sale un número con las nuevas (también en el **Escritorio**).
2. Abre **Eventos → Inscripciones**. Las nuevas salen resaltadas. Llama, escribe por WhatsApp o por correo, según lo que prefiera la persona (en el ordenador, pulsar el teléfono copia el número).
3. Cambia el estado a **Contactada** y pulsa **Guardar**. Cuando reserve su plaza, a **Plaza confirmada**; si decide no seguir, a **No sigue**.

Cuanto antes se llame, más personas acaban viniendo.

**Para la Intendencia:** elige el Cursillo arriba y pulsa **Descargar para la Intendencia (CSV)** (por defecto, solo las plazas confirmadas). Se abre con Excel.

**Los datos se borran solos** 30 días después del Cursillo (6 meses si no eligió fecha). Si alguien pide ver o borrar sus datos: **Herramientas → Exportar datos personales** o **Borrar datos personales**, con su correo; o **Borrar** en su fila. En **Ajustes** de esa pantalla se cambian el correo que recibe los avisos (también es el que se da para ejercer los derechos), el responsable de los datos, los plazos de borrado y el prefijo del país para WhatsApp. Marcar «Poner el nombre y el teléfono en el aviso» es más cómodo, pero entonces hay que borrar esos correos del buzón cuando estén atendidos.

## Ajustes

En **Eventos → De Colores**, sección **Ajustes**, se cambian la persona, el teléfono, el WhatsApp y el correo de contacto (los de la inscripción a los Cursillos; el correo es también el general de la diócesis), el nombre del organizador, la casa habitual, las imágenes, los textos y los colores. Los cambios se ven al momento en todas las páginas de Cursillos y actividades.
