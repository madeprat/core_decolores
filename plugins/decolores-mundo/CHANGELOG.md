# Changelog · De Colores · El mundo está de Cursillo

## 0.6.0 · 27/12/2026

- **Recibe palancas desde Peregrino APP.** La aplicación pregunta a la web de la diócesis (`GET /decolores-mundo/v1/app`) y, si tiene el plugin, entrega allí la palanca, que sale en el globo y en el mural como las demás. Si la web no lo tiene, la aplicación la manda por correo. No hay que configurar nada ni se guarda ningún dato nuevo: solo el lugar y un mensaje de la lista.
- La respuesta trae solo lo que ya es público en la página «Palancas»: los Cursillos de la diócesis que reciben palancas hoy, con su enlace en el globo, los mensajes en el idioma pedido y la lista de lugares.
- Un reintento de la aplicación no guarda la palanca dos veces, y cada error lleva un código para que sepa qué decir.
- **Hasta 60 palancas por hora y conexión** (antes 20): en una Ultreya, muchas personas comparten la misma wifi.

## 0.5.1 · 13/12/2026

- Los botones del globo (acercar, alejar, vista mundial y giro) salían descentrados en su círculo: el tema les ponía relleno y los caracteres dependen de la fuente. Ahora llevan iconos dibujados y sin relleno.

## 0.5.0 · 13/12/2026

Rediseño a partir de la revisión de experiencia de uso de la página «Palancas».

- La página responde por orden a cuatro preguntas: **quién está de Cursillo ahora** (tarjetas con su botón), **cómo acompañarle** (globo con la ficha del Cursillo y el formulario), **qué palancas han llegado** (mural) y **cuándo son los próximos** (lista con buscador y filtros).
- **Botón principal** arriba: «Enviar una palanca al Cursillo nº …» cuando hay uno nuestro abierto; si no, «Acompaña a quien está de Cursillo».
- **Fondo oscuro solo en el globo**; el resto, claro y con los colores de la web. Globo más claro: se distinguen los continentes.
- **Letra más grande** (17 px de base, títulos de 28 px), contraste suficiente en todos los títulos y botones de 44 px de alto como mínimo.
- Se explica qué es una palanca y por qué a unos Cursillos se envía desde la web y a otros por correo.
- **Sin listas repetidas ni desplazamiento dentro de otro**: la lista lateral del globo desaparece; los Cursillos en curso salen arriba y no se repiten en «Próximos Cursillos».
- **Más opciones** (modo presentación, pantalla completa, compartir y guardar recuerdo) en un menú del globo; la descarga en CSV pasa a un enlace discreto. La pantalla completa muestra solo el globo.

## 0.4.1 · 13/12/2026

- **Se adapta al ancho que le da el tema**, no al de la pantalla: en una columna estrecha el globo y la lista van uno debajo del otro en lugar de apretarse.
- **«Cursillos que esperan tu palanca»** muestra los seis primeros y el botón «Ver los N Cursillos» (y «Ver menos»), en lugar de una lista de casi ochenta.

## 0.4.0 · 13/12/2026

- **Página «Palancas» desde el panel.** Botón «Crear la página», abajo en el panel del plugin: crea la página «Palancas» con los bloques «El mundo está de Cursillo» y «Cartas de palanca» de los plugins que estén activos, en cada idioma de Polylang (con su título traducido y enlazadas como traducciones). Si la página ya existe, el botón pasa a «Añadir los bloques» y pone al final los que falten, sin tocar lo demás. El mismo código está en `decolores-mundo` y `decolores-palancas`: cada uno funciona solo y, si están los dos, comparten la página.

## 0.3.0 · 13/12/2026

- **Los Cursillos de la diócesis salen de los eventos de la web**: los publicados en Eventos con la categoría de Cursillos de De Colores · Actividades, no anulados, se hayan sincronizado con el servicio nacional o creado a mano. Del servicio nacional solo se toman los de las demás diócesis. Así el globo muestra lo mismo que la web, la diócesis no necesita sincronizar si no quiere y sirve también a las que no están en el servicio nacional, como las de fuera de España. Con Polylang, cada Cursillo cuenta una vez aunque esté traducido.
- Ajustes nuevos en Eventos → Palancas del mundo: **nombre de la diócesis** (vacío: el del servicio nacional o, si no está, el de la web) y **lugar en el globo** (coordenadas pegadas desde Google Maps; solo hace falta fuera de España). Si el recinto del evento tiene coordenadas (The Events Calendar Pro), se usan las suyas.

## 0.2.0 · 13/12/2026

- Se traen las funciones de «El mundo está de Cursillo» de tripodapp:
  - **Modo presentación**: recorre los Cursillos (primero los que están en curso, los de la diócesis y los que tienen más palancas), vuela hasta cada uno y muestra cuántas palancas lleva y desde dónde.
  - **Pantalla completa** del bloque, para proyectarlo.
  - **Filtros**: búsqueda por diócesis o número, estado (en curso, próximos, nuestra diócesis) y tipo; afectan al globo, al panel, a las cifras y al listado.
  - **Herramientas del globo**: acercar, alejar, centrar el Cursillo elegido, vista mundial y giro automático.
  - **Compartir con QR**: copiar el enlace, enviarlo por WhatsApp y descargar el QR (qrcode-generator, MIT, incluida en el plugin). Desde la ficha de un Cursillo, el enlace lleva directo a él.
  - **Enlace directo**: `?cursillo=<clave>` abre ese Cursillo y `&accion=palanca` abre su formulario de palanca si es de la diócesis y está abierto.
  - **Mural** del Cursillo elegido o de todos («Ver todas»), con la señal «En directo» cuando hay Cursillos en curso.
  - **«Cursillos que esperan tu palanca»**: listado de todos con su estado, botón para verlos o enviar la palanca, y descarga en CSV.
  - **«Guardar recuerdo»**: versión para imprimir o guardar en PDF.

## 0.1.0 · 13/12/2026

- Primera versión (E3, D-21). Bloque «El mundo está de Cursillo» y shortcode `[decolores_mundo_de_cursillo]`: globo 3D que gira (globe.gl incluida en el plugin, sin cargar nada de fuera) con los Cursillos del servicio nacional que aún no han terminado, sin los anulados. Colores: diócesis propia en dorado, en curso en rojo, próximos en azul. Cifras de Cursillos en curso, próximos y palancas.
- Al tocar un Cursillo: su ficha. Si es de la diócesis y faltan 30 días o menos (hasta su último día), formulario de palanca: desde dónde se reza (diócesis de España o país, de una lista) y un mensaje de una lista cerrada. La palanca viaja al globo como un arco y aparece en el mural; quien la envía lo sabe. Si es de otra diócesis, botón para enviarle la palanca por correo.
- Sin datos personales: no se guarda nombre, correo, IP ni usuario. Protección: ficha firmada, campo trampa, listas cerradas y 20 envíos por hora y conexión (huella cifrada que caduca en una hora).
- Eventos → Palancas del mundo (solo administradores): palancas por Cursillo, mensajes de la lista (traducibles en Idiomas → Traducciones) y plazo de borrado (30 días tras el Cursillo, tarea diaria).
- Lee los datos que guarda De Colores · Actividades; no lo modifica.
