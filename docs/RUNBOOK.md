# Runbook

Instalación, actualización y recuperación de los componentes de este repositorio.

## Requisitos del sitio

- WordPress 6.6 o posterior y PHP 8.2 o posterior, con la extensión GD con FreeType para el kit para redes.
- **The Events Calendar** instalado y activado antes que `decolores-actividades` y `decolores-palancas`.
- Tema **Kadence** (gratuito) instalado antes que `decolores-tema`.
- Límite de subida de archivos suficiente para el ZIP (los componentes caben en 2 MB).

## Instalar un componente por primera vez

1. En GitHub, abre el repositorio, entra en la carpeta **versiones**, pulsa el ZIP del componente (por ejemplo, `decolores-actividades.zip`) y después **Download** (el botón con la flecha hacia abajo, arriba a la derecha).
2. En el panel: **Plugins → Añadir nuevo → Subir plugin**, elige el ZIP y pulsa **Instalar ahora**.
3. Pulsa **Activar**.

### El tema `decolores-tema`

1. **Apariencia → Temas → Añadir nuevo tema**, busca «Kadence» y pulsa **Instalar**. No hace falta activarlo: es el tema padre.
2. En la misma pantalla, **Subir tema**, elige `decolores-tema.zip` (descargado de `versiones/` como en el punto 1 anterior) y pulsa **Instalar ahora**.
3. Antes de activarlo, en **Apariencia → Temas** pasa el ratón por «De Colores» y pulsa **Vista previa en vivo**: se ve la web con el tema nuevo sin cambiarla para nadie.
4. Para activarlo, **Activar**. Para volver atrás, activa de nuevo el tema anterior; páginas, eventos y ajustes de los plugins no cambian.

Con el tema activo, **Apariencia → Configurar De Colores** pone en la página de inicio la portada de una sola página (D-18) con los datos de la diócesis que da el plugin (filtro `decolores_datos_sitio`), guarda los «Leer más» en el ajuste del tema `decolores_secciones` y añade al menú los enlaces a las secciones; si están `decolores-mundo` o `decolores-palancas`, crea también la página «Palancas» (`Pagina::hacer()` del plugin) y la pone en el menú como botón (clase `dc-menu-boton`). También marca la página como ancho completo, sin título y sin caja en los ajustes de página de Kadence; si no se aplica, se hace en la propia página (panel de Kadence del editor). La cabecera fija se activa en **Apariencia → Personalizar → Cabecera** (opción de cabecera fija o «sticky» de Kadence).

Lo que el tema pinta por su cuenta, sin estar en ninguna página: la franja de novedades bajo la cabecera (`inc/Novedades.php`, acción `kadence_after_header`; si Kadence no la llama, se pinta al final y se coloca tras la cabecera), la noticia destacada dentro de la bienvenida (filtro `render_block` sobre el bloque Portada con la clase `dc-portada`) y el pie de la web (`inc/Pie.php`, acción `get_footer`, con el ancla `#contacto`; lleva su propia línea legal con la página de privacidad de WordPress y la página publicada que contiene el documento `cookie-statement` de Complianz (transitorio `decolores_pagina_cookies`, 12 horas), y oculta el pie de Kadence `#colophon` con la clase `dc-pie-propio` del `body`). Las portadas hechas antes de la 0.16.0 llevan la sección «Contacto»: el mismo filtro la deja de pintar. El tema da su propia versión de dos plantillas de `decolores-actividades`, en `decolores/`: `proximo-cursillo.php` (con «Quiero inscribirme») y `proximas-actividades.php` (fecha sobre la foto). Si cambia la plantilla del plugin, se revisa la del tema. La página de cada evento se pone con el ancho normal de Kadence (filtro `kadence_post_layout`, y por CSS si el ajuste de Kadence la deja estrecha). Guarda: ajustes del tema `decolores_secciones` («Leer más») y `decolores_franja` (franja sí o no), `decolores_logo_diocesis` (adjunto del logotipo de la diócesis en el pie) y `decolores_logo_diocesis_enlace`, la opción `decolores_franja_version` y la caché `decolores_franja_*` (15 minutos, se renueva al guardar entradas o eventos) y, en cada portada, `_decolores_hecha`.

Una portada que alguien ha cambiado a mano no se sustituye al volver a pasar el asistente: la casilla del diseño sale sin marcar, con un aviso. Las portadas traducidas, igual, salvo que se marque «Sustituir también las portadas traducidas…» (D-20). El asistente lo sabe por el metadato `_decolores_hecha` de cada portada (fecha de su última escritura).

Colores (D-17): en **Apariencia → Personalizar → Colores y fuentes → Colores**, pestaña **Export/Import**, se pega este texto en **Import**, se pulsa **Import** y después **Publicar**:

```
{"palette1":{"color":"#1E3663"},"palette2":{"color":"#162849"},"palette3":{"color":"#20303B"},"palette4":{"color":"#394B55"},"palette5":{"color":"#596B73"},"palette6":{"color":"#74848C"},"palette7":{"color":"#E9F1F9"},"palette8":{"color":"#FCF8D3"},"palette9":{"color":"#FFFFFF"},"palette10":{"color":"#FFFFFF"},"palette11":{"color":"#327A4E"},"palette12":{"color":"#2563A6"},"palette13":{"color":"#B83C3C"},"palette14":{"color":"#B86A20"},"palette15":{"color":"#D4A72C"}}
```

En **Eventos → De Colores → Ajustes**, color principal `#1E3663` y color de acento `#C88A28`.

### Idiomas (Polylang)

Primero en la réplica. Antes, una copia de seguridad.

1. **Plugins → Añadir nuevo**, busca «Polylang», **Instalar** y **Activar**. Si se abre el asistente, se puede cerrar: todo se hace en los pasos siguientes.
2. **Idiomas → Idiomas**, añade en este orden:
   - **Español** (`es_ES`), que será el predeterminado;
   - **Valencià**: en «Elige un idioma» escoge **Català** y cambia «Nombre completo» por `Valencià` y «Código de idioma» por `va`. La configuración regional se queda en `ca`;
   - **English** (`en_GB`).
3. Si avisa de que hay contenidos sin idioma, pulsa **asignarlos al idioma predeterminado**.
4. **Idiomas → Ajustes → Modificación de la URL**: «El idioma se establece a partir del nombre del directorio» y marca «Ocultar el código de URL para el idioma predeterminado». Así el castellano sigue en las direcciones de siempre y el resto va en `/va/` y `/en/`.
5. **Idiomas → Ajustes → Tipos de contenido y taxonomías personalizadas**: **no** marques Eventos, Recintos, Organizadores ni Categorías de eventos. Así se ven en todos los idiomas (D-13).
6. **Apariencia → Configurar De Colores**, apartado **Idiomas**, marca «Crear o actualizar la portada traducida y su menú» y pulsa **Guardar y configurar**: crea la portada en valenciano y en inglés, enlazada con la de castellano, y los menús «Principal (Valencià)» y «Principal (English)», con el selector de idioma (banderas) y puestos en la cabecera de su idioma (opción `polylang` → `nav_menus`).
7. Comprueba en **Apariencia → Menús → Gestionar ubicaciones** que cada idioma tiene su menú «Principal» en la cabecera (lo pone el asistente; si no, asígnalo ahí).
8. Las demás páginas se traducen desde su lista, con el **+** de la columna de cada idioma. Los «Leer más» de cada portada llevan a la traducción de la página cuando existe; para que la usen, vuelve a pulsar **Guardar y configurar** (con «Sustituir también las portadas traducidas…» si esas portadas tienen cambios a mano).

**Traducir muchas páginas de una vez** (así se hizo en la réplica el 13/12/2026):
1. **Herramientas → Exportar → Páginas**, estado «Publicado»: se descarga un `.xml` con su contenido.
2. Con ese archivo se prepara otro `.xml` que lleva, por cada página: la original sin cambios (con su `post_id`, título y fecha, para que el importador la reconozca como existente), sus traducciones como páginas nuevas con la categoría `language` (`va`, `en`) y un término `post_translations` que relaciona los tres `post_id`. La fecha de las traducciones debe ser **anterior** a la hora de importar; si es posterior, quedan «Programadas».
3. **Herramientas → Importar → WordPress** (importador oficial; se puede borrar después), asignando los autores a un usuario existente. Polylang reconoce el `post_translations` y enlaza las traducciones solo.

Los textos de los ajustes del plugin que se ven en la web se traducen en **Idiomas → Traducciones**, grupo «De Colores».

### Traducciones de los componentes

Están en `languages/` de cada componente: `decolores-<idioma>.po` en los plugins y `<idioma>.po` en el tema. Los tres componentes comparten el dominio `decolores`: como WordPress solo recuerda una carpeta por dominio, cada uno carga también sus traducciones cuando se cargan las de otro (acción `load_textdomain`) y las recarga cuando Polylang fija el idioma (`pll_language_defined`). Al añadir o cambiar textos en el código:

1. `python3 tools/traducciones.py pot <componente>` actualiza la plantilla `decolores.pot`.
2. Se traducen los textos nuevos en cada `.po` (con Poedit u otro editor, o a mano).
3. `python3 tools/traducciones.py mo <componente>` genera los `.mo`.

La CI falla si falta alguna traducción, si un `.mo` no corresponde a su `.po` o si una traducción pierde un `%s` o un `{marcador}`.

## Actualizar un componente

1. Haz una copia de seguridad del sitio.
2. Descarga el ZIP de `versiones/` como en la instalación.
3. **Plugins → Añadir nuevo → Subir plugin** (o, para el tema, **Apariencia → Temas → Añadir nuevo tema → Subir tema**) y elige el ZIP. WordPress avisará de que ya existe: pulsa **Reemplazar actual con la subida**.
4. Comprueba la versión en **Plugins**.

Siempre primero en la réplica (`/wp3`) y, una vez validado, en producción.

## Volver a la versión anterior

En GitHub, abre `versiones/<componente>.zip`, pulsa **History**, elige el cambio de la versión anterior y descarga el ZIP desde ahí. Después repite la actualización con él. Los datos se conservan.

## decolores-actividades

### Sincronización automática

Se programa al activar el plugin y se ejecuta una vez al día con el cron de WordPress, que necesita visitas al sitio para dispararse. Si el sitio tiene pocas visitas, conviene que el hosting llame a `wp-cron.php` cada hora desde su panel y añadir `define( 'DISABLE_WP_CRON', true );` en `wp-config.php`.

### Si la sincronización da error

1. **Eventos → De Colores → Registro** muestra el motivo. Un error nunca cambia ningún Cursillo.
2. «No se ha podido conectar con el servicio nacional»: comprueba que la dirección del servicio en los ajustes responde desde un navegador. Si responde, el problema está en la salida a internet del servidor: consultar al hosting.
3. «El servicio nacional ha respondido con el código…» o «no es un JSON válido»: el servicio tiene un problema. Avisar a quien lo mantiene.

### Datos que guarda

- Cada Cursillo es un evento de The Events Calendar con estos metadatos propios: `_decolores_origen`, `_decolores_origen_id` (diócesis-fecha de inicio), `_decolores_huella`, `_decolores_tipo`, `_decolores_numero`, `_decolores_email`, `_decolores_anulado`.
- Organizadores: uno por diócesis (`tribe_organizer`), con `_decolores_diocesis_id`, `_decolores_facebook`, `_decolores_instagram` y `_decolores_intendencia`. La ficha de cada diócesis se guarda una semana en el transitorio `decolores_diocesis_<id>`.
- Opciones: `decolores_actividades` (ajustes), `decolores_actividades_organizadores` (diócesis → organizador), `decolores_actividades_registro` (últimas 30 sincronizaciones), `decolores_actividades_ultima_sync`.
- Lista de toda España (E1.4): transitorio `decolores_actividades_nacional` (12 horas) y opción `decolores_actividades_nacional_copia` (última respuesta buena y su fecha). Si caduca, la página la vuelve a pedir al servicio como mucho cada 15 minutos (`decolores_actividades_nacional_espera`).
- Actividades desde Excel (E1.2): eventos con `_decolores_origen = excel`, `_decolores_origen_id` (título normalizado|fecha de inicio) `_decolores_huella` y `_decolores_descripcion_excel` (descripción tal como vino, para la descarga). La vista previa pendiente de cada usuario se guarda 30 minutos en el transitorio `decolores_carga_<usuario>`. Límites: 1 MB y 2.000 filas. Cada carga queda en el registro.
- Kit para redes: imágenes en `uploads/decolores-kit/<id>-<formato>-<huella>.jpg`, generadas al pedirlas y rehechas cuando cambian los datos, los colores, la foto o la versión. Requiere la extensión GD de PHP con FreeType; si falta, la pantalla lo avisa y los textos siguen funcionando. Fuentes en `assets/fuentes` (Open Sans reducida: si se necesita algún carácter nuevo, hay que volver a generarlas desde la fuente completa).
- Plan de publicación en redes (D-23): en cada evento, metadatos `_decolores_redes_hecho` (momentos publicados) y `_decolores_redes_avisado` (momentos avisados), sin datos personales. Tarea diaria `decolores_actividades_redes` a las 8:00 hora del sitio (se programa sola al entrar en el panel; se quita al desactivar): manda el aviso a `aviso_redes` si hay algo que publicar. Ajustes nuevos en `decolores_actividades`: `facebook`, `instagram`, `canal_whatsapp`, `aviso_redes`, `texto_redes_en_marcha`; el filtro `decolores_datos_sitio` da también `canal_whatsapp`.
- Calendario de suscripción: `/?decolores-calendario=cursillos`. Cachés `decolores_actividades_ical` (6 horas) y `decolores_actividades_proximos` (hasta que empieza el primer Cursillo, como mucho 6 horas). Se vacían al guardar o borrar un evento, al sincronizar y al guardar los ajustes. Si se ve algo desactualizado, basta con «Sincronizar ahora».
- Al desinstalar se borran las opciones, las cachés y la tarea programada; los eventos se conservan.

### Personalizar las plantillas desde un tema

Un tema puede sustituir las plantillas copiándolas a `decolores/` dentro del tema: `pagina-cursillo.php` y `evento-cursillo.php` (página de cualquier evento: Cursillo o actividad; la variable `$datos['es_cursillo']` distingue), `tarjeta-cursillo.php`, `proximo-cursillo.php`, `parte-cuenta-atras.php` y `cursillos-espana.php` (lista de otras diócesis).

## decolores-palancas

Se instala como cualquier plugin (`versiones/decolores-palancas.zip`). Necesita The Events Calendar. Los Cursillos son los eventos `tribe_events` publicados de la categoría de Cursillos de `decolores-actividades` (`decolores_actividades` → `categoria`), no anulados, sincronizados o creados a mano; con Polylang, el del idioma principal.

### Datos que guarda

- Cada carta es una entrada privada de tipo `decolores_carta`, hija del evento del Cursillo (`post_parent`), con el texto en el contenido y el destinatario en `_decolores_destino` (0 = para todos). No se guarda autor, correo ni IP. No tiene pantalla propia en el panel ni se ve en la web.
- En cada Cursillo: `_decolores_palancas_participantes`, `_decolores_palancas_codigo` y `_decolores_palancas_abiertas`.
- Opción `decolores_palancas` (`dias`: plazo de borrado, 7 por defecto).
- Límite de envíos: transitorio `decolores_palancas_<huella>` de una hora, con una huella HMAC de la IP (la IP no se guarda).
- Tarea diaria `decolores_palancas_borrar`: borra las cartas de los Cursillos terminados hace más de `dias` y las de Cursillos que ya no existen. Al borrar un Cursillo se borran sus cartas.
- El formulario no usa nonce de WordPress, a propósito: una página en caché lo invalidaría y la persona perdería la carta. Lo sustituyen el código del Cursillo, el campo trampa, una ficha firmada (HMAC con la sal de WordPress) con un mínimo de 4 segundos y un máximo de 24 horas, y el límite de 10 envíos por hora. Las acciones del panel sí llevan nonce y exigen `manage_options`.
- Si se usa caché de páginas, hay que excluir la página que tenga el bloque «Cartas de palanca».
- Al desinstalar se borran todas las cartas, los metadatos de los Cursillos, la opción y la tarea.

Plantillas sustituibles desde el tema: `decolores/cartas-palanca.php`.

## decolores-inscripcion

Se instala como cualquier plugin (`versiones/decolores-inscripcion.zip`). Necesita The Events Calendar. Los Cursillos a los que uno se puede inscribir son los eventos `tribe_events` publicados de la categoría de Cursillos de `decolores-actividades`, no anulados y que aún no han empezado; con Polylang, el del idioma principal. Si se usa caché de páginas, hay que excluir la página «Inscripción». Para que lleguen los avisos, el servidor tiene que poder enviar correo (`wp_mail`); conviene probarlo con una inscripción.

### Datos que guarda

- Cada inscripción es una entrada privada de tipo `decolores_inscripcion`, hija del evento del Cursillo (`post_parent`, 0 si no eligió fecha): nombre en el título, comentario en el contenido y, en metadatos, `_decolores_telefono`, `_decolores_correo`, `_decolores_contacto`, `_decolores_franja`, `_decolores_origen_contacto`, `_decolores_estado` (nueva, contactada, confirmada, no_sigue), `_decolores_borrar` (fecha de borrado) y `_decolores_consentimiento` (fecha y huella del texto aceptado). No se guarda IP ni usuario.
- Opción `decolores_inscripcion` (`aviso`, `datos_en_aviso`, `dias` 30, `meses` 6, `prefijo` 34, `responsable`, `canal_formulario`, `canal_telefono`, `canal_whatsapp`, `canal_correo`, `presencial`).
- En la página de cada Cursillo abierto, la inscripción sustituye al apartado «Inscripción» de `decolores-actividades` mediante su filtro `decolores_inscripcion_evento` (actividades 0.16.0 o posterior), y pone la tarjeta «Inscripción abierta» arriba de la columna lateral con `decolores_evento_lateral` (actividades 0.17.0 o posterior). Sin enlace de WhatsApp en los ajustes, el WhatsApp se hace con el teléfono de contacto y el prefijo. Bloques: «Inscripción a un Cursillo» y «Inscripción: cómo contactar» (`[decolores_inscripcion_contacto]`).
- Tarea diaria `decolores_inscripcion_borrar`: borra las inscripciones cuya fecha de borrado ha pasado.
- Herramientas de privacidad de WordPress: exportador y borrador «Inscripciones a los Cursillos», por el correo de la persona. Texto propuesto para la política de privacidad en Ajustes → Privacidad.
- El formulario no usa nonce de WordPress, por la caché; lo sustituyen el campo trampa, una ficha firmada (HMAC) con un mínimo de 3 segundos y el límite de 5 envíos por hora y conexión (transitorio `decolores_inscripcion_<huella>`, sin la IP). Las acciones del panel llevan nonce y exigen `manage_options` (filtro `decolores_inscripcion_capacidad` para darlo a otro rol).
- La página «Inscripción» se reconoce por `_decolores_pagina = inscripcion` (`includes/Pagina.php`, la misma pieza que la página «Palancas»). Al desinstalar no se borra; sí las inscripciones, la opción y la tarea.

Plantillas sustituibles desde el tema: `decolores/inscripcion.php`.

## decolores-mundo

Se instala como cualquier plugin (`versiones/decolores-mundo.zip`, unos 1,2 MB). Lleva dentro globe.gl 2.46.2 (MIT, con three.js), qrcode-generator 2.0.4 (MIT) y la imagen nocturna de la Tierra (NASA): no carga nada de fuera. Para actualizar globe.gl: `npm pack globe.gl@<versión>` y copiar `dist/globe.gl.min.js` a `assets/vendor/`.

### De dónde saca los datos

Solo lee, sin cambiar nada, lo que guarda `decolores-actividades`: la lista nacional (transitorio `decolores_actividades_nacional` u opción `decolores_actividades_nacional_copia`) y la diócesis de sus ajustes (`decolores_actividades` → `diocesis_id`). Si esos nombres cambian en actividades, hay que cambiarlos en `includes/Datos.php`. Las coordenadas de cada diócesis y de cada país están en `includes/Lugares.php`; una diócesis que no esté ahí sale en la lista pero no en el globo.

De la lista nacional solo toma las demás diócesis. Los Cursillos propios los lee de la propia web (`includes/Eventos.php`): eventos `tribe_events` publicados, de la categoría de Cursillos de actividades (`decolores_actividades` → `categoria`) y no anulados, sincronizados o creados a mano. Clave `e<ID del evento en el idioma principal>-<inicio>`. Nombre y lugar: opción `decolores_mundo` → `nombre` y `coordenadas`; si no, el nombre del servicio o de la web y las coordenadas de `Lugares.php`; las del recinto si las tiene (`_VenueLat`/`_VenueLng`, The Events Calendar Pro).

**Diócesis fuera del servicio nacional (por ejemplo, Izabal):** en Eventos → Ajustes de De Colores, «Número de la diócesis» = `0` (ninguna diócesis lo tiene: el globo muestra todos los Cursillos de España como de otras diócesis) y sin sincronización diaria si no quiere la lista nacional en sus eventos; sus Cursillos se publican a mano en Eventos con la categoría Cursillo; en Eventos → Palancas del mundo, nombre y coordenadas.

### Datos que guarda

- Cada palanca es una entrada privada `decolores_palanca` con el mensaje en el contenido y `_decolores_clave` (diócesis-fecha de inicio del servicio nacional, o `e<evento>-<inicio>`), `_decolores_origen` (`d:<DIÓCESIS>` o `p:<país ISO>`) y `_decolores_fin`. Sin autor, correo ni IP.
- Opción `decolores_mundo` (`mensajes`, `dias`, `nombre`, `coordenadas`); resumen público en caché en `decolores_mundo_resumen` (una hora, se vacía con cada palanca); límite de envíos en `decolores_mundo_<huella>` (una hora); identificador al azar de cada envío de una aplicación, cifrado, en `decolores_mundo_envio_<huella>` (un día).
- Tarea diaria `decolores_mundo_borrar`: borra las palancas de Cursillos terminados hace más de `dias`.
- Al desinstalar se borran las palancas, la opción, las cachés y la tarea.

Plantilla sustituible desde el tema: `decolores/mundo-de-cursillo.php`.

### Rutas públicas y palancas desde Peregrino APP

- `GET /wp-json/decolores-mundo/v1/app?idioma=es` (`includes/App.php`): `formato`, `ficha`, `cursillos` de la diócesis que reciben palancas hoy (`clave`, `numero`, `tipo`, `inicio`, `fin`, `enlace`), `mensajes`, `diocesis` y `paises`. `enlace` abre el Cursillo en el globo; va vacío si la página «Palancas» (la de «Crear la página») no está publicada o no tiene el globo. Un 404 significa que la web no tiene el plugin: la aplicación usa entonces el correo.
- `POST /wp-json/decolores-mundo/v1/palanca`: `clave`, `origen`, `mensaje` (su posición en la lista, desde 0) y `ficha`; la aplicación añade `envio`, un identificador al azar por palanca, para que un reintento no la guarde dos veces. Protegida por ficha firmada (sirve entre 3 segundos y 24 horas después de pedirla), campo trampa (`web`), listas cerradas y 60 envíos por hora y conexión. Si falla: `codigo` = `ficha`, `limite`, `cerrado`, `datos` o `guardar`.
- Hay aplicaciones publicadas que dependen de estas rutas: no se quitan campos ni se cambia su significado. Un cambio incompatible sube `App::FORMATO`.
- Si se usa caché de páginas o un cortafuegos, no deben tocar `/wp-json/decolores-mundo/`.

### Página «Palancas»

`includes/Pagina.php`, igual en `decolores-mundo` y `decolores-palancas` (si se cambia en uno, se copia en el otro): el botón «Crear la página» de los dos paneles crea la página en cada idioma de Polylang, enlazada como traducción y marcada con `_decolores_pagina = palancas`, con los bloques de los plugins activos; si ya existe, solo añade al final los bloques que falten. Al desinstalar no se borra: es contenido de la web.

