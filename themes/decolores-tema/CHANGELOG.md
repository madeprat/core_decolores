# Changelog · De Colores (tema hijo de Kadence)

## 0.24.2 · 16/12/2026

- La página de la política de cookies se busca con la búsqueda de WordPress (`get_posts`) en lugar de una consulta directa a la base de datos. El antivirus de Windows marcó el ZIP de la 0.24.1 como amenaza; el código no tenía nada malicioso, pero así queda más sencillo.

## 0.24.1 · 16/12/2026

- Corregido: la línea legal del pie solo enlazaba la política de privacidad. Ahora enlaza también la política de cookies: la página publicada que contiene el documento de cookies de Complianz, en el idioma de la página.

## 0.24.0 · 13/12/2026

- Las secciones «Precursillo» y «Postcursillo» se llaman «El Cursillo» y «Después del Cursillo», en la portada y en el menú, porque la web se dirige sobre todo a quien no conoce el método. Al volver a pasar el asistente, los enlaces del menú que conserven el nombre antiguo se cambian; los renombrados a mano no se tocan. Las anclas (`#precursillo`, `#postcursillo`) no cambian, así que los enlaces que ya circulan siguen funcionando.
- «Colabora» en el pie (columna «Vida de comunidad»): la página con la dirección `…/colabora/` o la que se elija en el asistente, en el idioma de la página.

## 0.23.0 · 13/12/2026

- Pie sin repeticiones: el copyright de Kadence repetía «Secretariado de los Cursillos de Cristiandad · Diócesis de Valencia», que ya está arriba. Ahora el pie lleva su propia línea con el año y los enlaces legales (los documentos de Complianz o, sin Complianz, la política de privacidad de WordPress) y el pie de Kadence se oculta.
- Con logotipo de la diócesis, no se repite «Diócesis de …» en texto: lo dice el logotipo (y su texto alternativo).

## 0.22.0 · 13/12/2026

- El pie enlaza el canal de WhatsApp de la diócesis (De Colores · Actividades 0.18.0): en el icono de WhatsApp de «Síguenos» y con «Sigue nuestro canal de WhatsApp». Sin canal, el icono lleva al WhatsApp de contacto, como antes.
- Captura del tema (`screenshot.jpg`), para que no salga en blanco en Apariencia → Temas.

## 0.21.0 · 13/12/2026

- La página de cada Cursillo o actividad usa el ancho normal del sitio, no la columna estrecha de Kadence: el contenido y la columna lateral ya no quedan apretados en el centro con mucho blanco a los lados.

## 0.20.0 · 13/12/2026

- Logotipo de la diócesis (o archidiócesis) en el pie de todas las páginas, sobre fondo blanco para que se lea en el azul, con enlace opcional a la web de la diócesis. Se elige en Apariencia → Personalizar → De Colores. Sin logotipo, el pie queda como antes.

## 0.19.0 · 13/12/2026

- «Quiero inscribirme», en la tarjeta del próximo Cursillo, lleva a la inscripción de la página de ese Cursillo (con De Colores · Inscripción 0.2.0).
- El recuadro «Inscripción» de Precursillo usa el bloque «Inscripción: cómo contactar» del plugin: salen las formas de contacto que la diócesis ha elegido (teléfono, WhatsApp, correo, en persona) y el botón «Inscríbete en línea». Se aplica al volver a poner el diseño con el asistente. Sin el plugin, queda como antes.
- En el ordenador, los botones de teléfono dicen al pasar el ratón que copian el número.

## 0.18.0 · 13/12/2026

- **Inscripción** (con el plugin De Colores · Inscripción): el asistente tiene la casilla «Crear la página «Inscripción»…» y la crea en todos los idiomas. «Quiero inscribirme», en la tarjeta del próximo Cursillo, lleva a esa página con el Cursillo ya elegido; el recuadro «Inscripción» de Precursillo lleva el botón «Inscríbete aquí» (y el de llamar pasa a contorno); el pie la enlaza en «Descubre». Sin el plugin, todo sigue como antes.
- **«¿Otra fecha? Cursillos en otras diócesis»** llevaba a la sección de la portada si no se había elegido página en el asistente. Ahora usa la página que tenga la lista de otras diócesis y, si no hay ninguna, el asistente la crea.
- **Botones de teléfono en el ordenador:** copian el número y avisan «Número copiado» (en el ordenador «llamar» no hace nada); en el móvil siguen llamando.

## 0.17.1 · 13/12/2026

- «Toda la información», en la tarjeta del próximo Cursillo, se quedaba en blanco al pasar el ratón: la hoja del plugin se carga después que la del tema y le ponía fondo blanco. Los estilos del tema para esos botones pesan ahora más.

## 0.17.0 · 13/12/2026

- **Acciones dentro de la tarjeta del próximo Cursillo:** «Quiero inscribirme» (dorado, al recuadro de inscripción de la portada) y «Toda la información» (contorno), en lugar de los botones sueltos debajo. El tema da su propia versión de la plantilla del plugin (`decolores/proximo-cursillo.php`). En las portadas montadas con la 0.15.0 o la 0.16.0, los botones sueltos dejan de pintarse sin pasar el asistente.
- **Fechas iguales en todas partes:** las actividades con foto llevan también la fecha en el recuadro azul de la lista de Cursillos (`decolores/proximas-actividades.php`).
- **«Leer más» accesible:** en Precursillo la tarjeta entera es el enlace (con el título como nombre); «Leer más →» queda como indicación visual, sin un segundo enlace igual para los lectores de pantalla. Se aplica al volver a poner el diseño con el asistente.

## 0.16.0 · 13/12/2026

- **Un solo pie de página, en todas las páginas:** franja de colores, contacto de la diócesis (nombre, dirección, teléfono y correo), «Descubre» (El Movimiento, Próximos Cursillos, Palancas), «Vida de comunidad» (Ultreyas, Escuela, Calendario) y «Síguenos». Lleva el ancla `#contacto`, así que el enlace «Contacto» del menú sigue funcionando. La fila de Kadence con el copyright y los enlaces legales toma el mismo fondo: ya no parece que haya dos pies.
- La sección «Contacto» sale de la portada; en las portadas hechas antes ya no se pinta, sin necesidad de pasar el asistente. Sustituye al contacto al pie de las páginas interiores de la 0.15.0 (y a su casilla del Personalizador).
- **Postcursillo:** una línea que explica la Ultreya y otra la Escuela antes de sus botones.
- **Trípode:** cada tarjeta lleva su frase: «Cultiva tu relación personal con Dios», «Profundiza en tu fe», «Lleva el Evangelio a tus ambientes».

## 0.15.0 · 13/12/2026

Tras revisar el análisis de experiencia de uso de la portada (13/12/2026).

- **Inscripción más visible:** bajo la cuenta atrás del próximo Cursillo, botones «Quiero inscribirme» (lleva al recuadro de inscripción, ahora con el ancla `#inscripcion`) y «Qué es un Cursillo». Hace falta volver a poner el diseño con el asistente.
- **Tarjetas pulsables enteras** (Precursillo y Trípode), con realce al pasar el ratón y foco visible con el teclado.
- **Bienvenida con más luz:** el velo oscuro pasa a un degradado que solo oscurece el lado del texto; en el móvil, velo uniforme para que el texto se lea.
- **Contacto al pie de las páginas interiores:** la misma sección «Contacto» de la portada, para poder llamar o escribir desde cualquier página. Se quita en Apariencia → Personalizar → De Colores.
- Secciones algo más juntas (72 px), textos de las tarjetas a 16 px, fechas de noticias a 14 px, Trípode más compacto y noticias sin foto con una imagen corporativa (degradado azul con la franja de colores).
- **Corrección:** la franja de colores sobre el contacto y la franja de novedades compartían clase (`dc-franja`) y la primera salía más gruesa. La de novedades pasa a llamarse `dc-novedades`.

## 0.14.2 · 13/12/2026

- Franja de novedades más discreta: «Próximamente», «Noticia» y «Ahora» van como texto dorado (y un punto rojo para «Ahora»), sin fondo naranja. Solo el botón «Palancas» del menú lleva fondo, separado de las banderas.
- En una página interior, «El mundo está de Cursillo» sale del ancho de la columna de texto (hasta 1180 px) para que el globo y la lista quepan uno al lado del otro.

## 0.14.1 · 13/12/2026

- La franja de novedades se veía cortada: la foto de la bienvenida la tapaba. Ahora va por encima, con su altura completa y una sombra suave.

## 0.14.0 · 13/12/2026

- **Página «Palancas» desde el asistente.** Si está instalado `decolores-mundo` o `decolores-palancas`, «Configurar De Colores» tiene la casilla «Crear la página «Palancas»…» (marcada): la crea con sus bloques en todos los idiomas, o le añade los que falten, con el mismo código de los plugins.
- **Botón «Palancas» en el menú**, al final y en dorado, en el menú de cada idioma enlazado a la página de su idioma.
- **Menú en una línea:** se quita el enlace «Inicio» (el logotipo ya lleva a la portada) y los enlaces no se parten.
- **Selector de idioma** (solo banderas) al final de cada menú, si no estaba; si estaba, se pone el último.
- **Cada menú se pone en la cabecera de su idioma** (lo que antes se hacía a mano en Apariencia → Menús → Gestionar ubicaciones).
- La franja de novedades se coloca detrás de la cabecera aunque la cabecera de Kadence no avise.

## 0.13.0 · 13/12/2026

- **Franja de novedades** bajo el menú, en todas las páginas: va pasando el Cursillo que esté en marcha («Ahora», con «¡Reza por quienes lo viven!»), la próxima actividad y las tres últimas noticias, en el idioma de la página. Se para al pasar el ratón; con «reducir movimiento» activado en el dispositivo no se mueve. Se renueva sola al publicar o cambiar entradas y eventos. Se puede quitar en Apariencia → Personalizar → De Colores.
- **Noticia destacada** en la bienvenida: la última entrada marcada como «Fijar en la parte superior del blog» sale en un recuadro bajo los botones. Sin ninguna fijada, no sale nada.
- «Actualidad» vuelve a su sitio en la portada (antes del contacto, fondo blanco) y en el menú (antes de «Contacto»): la franja y la destacada dan la sensación de web viva sin romper el hilo de la portada. El asistente reordena de nuevo los enlaces del menú.

## 0.12.0 · 13/12/2026

- Portada: **«Actualidad»** (próximas actividades y últimas noticias) pasa a ir justo después del **próximo Cursillo**, antes de «El Movimiento»: muchas visitas son ya cursillistas y así la web se ve viva nada más entrar. Lleva fondo crema para separarse del próximo Cursillo; las tarjetas de actividades van en blanco sobre él, como las de noticias.
- Menú: «Actualidad» va detrás de «Inicio». Al pasar el asistente, los enlaces a las secciones se reordenan en los huecos que ya ocupaban (también en los menús de cada idioma); el resto de elementos del menú no se mueve.

## 0.11.0 · 13/12/2026

- El asistente reconoce si la portada se ha cambiado a mano desde que él la escribió. En ese caso deja sin marcar «Poner en ella el diseño De Colores», avisa de que marcarla sustituye los cambios, y el escritorio ya no invita a actualizar el diseño tras una versión nueva del tema (D-20).
- En «Idiomas», las portadas traducidas con cambios hechos a mano no se tocan (sí sus menús), salvo que se marque «Sustituir también las portadas traducidas que tengan cambios hechos a mano».
- Una portada que el asistente escribió antes de esta versión cuenta como cambiada a mano, para no arriesgar nada; se vuelve a reconocer la próxima vez que el asistente la escriba.

## 0.10.3 · 13/12/2026

- «Publicaciones similares», al pie de las noticias: sus títulos y fotos vuelven a su tamaño (la 0.10.2 les aplicaba el estilo del título de la noticia).

## 0.10.2 · 13/12/2026

- Noticias: la corrección de la 0.10.1 no alcanzaba a la foto destacada de Kadence en posición «por detrás»; ahora la foto queda arriba, redondeada y hasta 960 px, y la categoría, el título y la fecha debajo, en la columna de lectura.
- Autoría del tema: Madelaine Rosalía Castro Taks (cabecera y readme).

## 0.10.1 · 13/12/2026

- Las imágenes centradas en el editor (clásico o de bloques) vuelven a salir centradas.
- Noticias: la foto destacada va encima, con esquinas redondeadas y hasta 960 px, y el título debajo, en la columna de lectura; antes quedaba tapado por la foto. La navegación «Anterior / Siguiente» se alinea con el texto.

## 0.10.0 · 13/12/2026

- Páginas interiores y noticias con diseño común, sin tocar su contenido: fondo blanco en toda la web (el crema queda para resaltar), cabecera azul con el título en blanco y raya dorada, texto en una columna de lectura de 720 px, citas en recuadro crema con borde dorado y letra con serifa, viñetas y subrayados dorados e imágenes con esquinas redondeadas.

## 0.9.0 · 13/12/2026

- Con Polylang, «Últimas noticias» muestra las noticias del idioma principal mientras no haya ninguna en el idioma de la página, con su idioma marcado (`lang`). En cuanto se publica una noticia en ese idioma, se muestran solo las de ese idioma (D-19).
- Los «Leer más» y «Todas las noticias» de las portadas en otros idiomas enlazan la página original cuando todavía no está traducida. Hay que volver a pasar el apartado «Idiomas» del asistente para que las portadas lo recojan.

## 0.8.2 · 13/12/2026

- Asistente, apartado «Idiomas»: al volver a pasarlo, las secciones del menú «Principal (idioma)» se reconocen por su ancla (o por el título, en «Inicio»); se actualiza su enlace y se quitan las repetidas en lugar de añadirlas otra vez.
- Las traducciones del tema se cargan también cada vez que se cargan las del plugin De Colores · Actividades (comparten el dominio `decolores`).

## 0.8.1 · 13/12/2026

- Con Polylang, los textos del tema se cargan también en el idioma de la página una vez que Polylang lo ha decidido.

## 0.8.0 · 13/12/2026

- Con Polylang activo, el asistente tiene un apartado «Idiomas»: crea o actualiza la portada en cada idioma (con los textos del tema traducidos, la persona de contacto y la inscripción de Traducciones de cadenas y los «Leer más» llevando a la traducción de cada página si existe), la enlaza como traducción de la portada de origen y crea un menú «Principal (idioma)» con las secciones de esa portada. Cada menú se asigna a su idioma en Apariencia → Menús → Gestionar ubicaciones.
- Las traducciones del tema y del plugin se cargan a mano al generar cada idioma: comparten el dominio «decolores» y WordPress solo recuerda una carpeta por dominio.
- Necesita De Colores · Actividades 0.13.0 para que los datos de la diócesis salgan en cada idioma.

## 0.7.3 · 13/12/2026

- «Últimas noticias»: una entrada sin imagen destacada muestra en su lugar una franja azul con el icono de un periódico, del mismo alto que las fotos, para que las tarjetas queden iguales. Solo estilos: no hace falta volver a montar la portada.

## 0.7.2 · 13/12/2026

- Al poner el diseño en la página de inicio, si estaba marcada como página de Elementor se le quita esa marca: con ella, la web mostraba lo guardado por Elementor y no el contenido nuevo. Los datos de Elementor no se borran.
- El resultado dice en qué página y con qué versión del tema se ha puesto el diseño.

## 0.7.1 · 13/12/2026

- El asistente recuerda con qué versión del tema se montó la portada. Si hay una más nueva, la casilla «Poner en ella el diseño De Colores» viene marcada y el Escritorio avisa de que se puede actualizar. Antes, con la portada ya montada, la casilla venía sin marcar y las mejoras no llegaban a la página.

## 0.7.0 · 13/12/2026

- Contenido centrado a 1.100 px: Kadence, como tema clásico, mete cada grupo en `.wp-block-group__inner-container` y el ancho no se aplicaba.
- El botón «Próximo Cursillo» de la bienvenida y los botones con borde usan los colores del tema (Kadence los pintaba con su azul y no se leían sobre la foto).
- Precursillo: las cuatro tarjetas tienen la misma altura, la foto llega a los bordes, el título enlaza y «Leer más» queda alineado abajo. Sus páginas se eligen en el asistente (Haz un Stop, Conoce a Cristo, Conoce a la Iglesia, Lánzate).
- Inscripción: botón para llamar, y enlaces a WhatsApp y al correo.
- Últimas noticias en tarjetas con foto destacada, fecha y entradilla.

## 0.6.0 · 13/12/2026

- Portada de una sola página, a partir de la maqueta aprobada: bienvenida a todo el ancho con foto («Bienvenido al Movimiento de Cursillos de Cristiandad · Diócesis de …»), próximo Cursillo con cuenta atrás, El Movimiento con la cita de san Juan Pablo II, Precursillo (cuatro tarjetas, próximos Cursillos e inscripción), Postcursillo («No te quedes solo»), el Trípode, actualidad (próximas actividades y noticias) y contacto. Textos tomados de la web actual.
- El nombre de la diócesis, el contacto y las redes salen del plugin De Colores · Actividades (ajustes y ficha del servicio nacional): nada de Valencia queda escrito en el código.
- Cada sección es también un patrón suelto; se retiran los patrones de 0.1.0 con huecos vacíos.
- Tipografías incluidas en el tema, sin servicios externos: Montserrat (por Gotham) y Libre Baskerville (por Hoefler Text), las del manual del OMCC, reducidas a los caracteres del castellano, el valenciano y el inglés (120 KB).
- Estilos con la paleta de Kadence: si cambian los colores en el Personalizador, cambia la portada.
- Asistente renovado: pone el diseño en la página de inicio (la versión anterior queda en sus revisiones) con ancho completo y sin título; los «Leer más» de cada sección se eligen entre las páginas existentes (sin página, llevan a la sección) y ya no se crean páginas vacías; el menú recibe enlaces a las secciones de la portada.
- Imágenes propias en `assets/imagenes`, que se cambian editando la página.

## 0.5.0 · 13/12/2026

- El asistente deja elegir, para cada sección, una página que ya exista (por ejemplo, «Presentación» para El Movimiento) o crear una nueva con su patrón. La elección se guarda en el tema y los enlaces de los patrones apuntan a la página elegida.
- Menú de la cabecera a elegir: no tocar los menús, crear uno nuevo «Principal» o completar uno existente. Solo se añaden al final las secciones que falten; lo demás no se toca.
- Si la página elegida como Inicio era la página de entradas, deja de serlo al ponerla como portada.

## 0.4.0 · 13/12/2026

- Nuevo asistente en **Apariencia → Configurar De Colores**. Muestra qué páginas de las secciones existen y, con un botón, crea las que faltan (Inicio, El Movimiento, Precursillo, Postcursillo y Actualidad) con el patrón de su sección, pone Inicio como portada si se marca, y crea el menú «Principal» con esas páginas y lo coloca en la cabecera de escritorio y de móvil.
- No borra ni cambia nada que ya exista: una página con la misma dirección se respeta, el menú anterior se conserva y se puede usar tantas veces como se quiera.
- Aviso en el Escritorio y en Temas mientras falte alguna página. Solo para quien puede editar el tema y publicar páginas; el formulario va protegido con nonce.

## 0.3.0 · 13/12/2026

- Traducciones al valenciano (`ca`) y al inglés (`en_GB`) de los títulos y marcadores de los patrones, en `languages/`. Al insertar un patrón en una página en valenciano o en inglés, sale ya traducido si el panel está en ese idioma.

## 0.2.0 · 13/12/2026

- Inicio: nueva sección «Próximas actividades» con el bloque del plugin (necesita `decolores-actividades` 0.9.0).
- Postcursillo: la sección del calendario muestra las próximas actividades además del botón al calendario.

## 0.1.0 · 13/12/2026

- Primera versión: tema hijo de Kadence.
- Patrones de página en la categoría «De Colores»: Inicio, El Movimiento, Precursillo, Postcursillo y Actualidad. Los textos son marcadores que solo se ven en el editor; los enlaces apuntan a las páginas de cada sección y al calendario de The Events Calendar.
- Hoja de estilos mínima para los patrones; colores, tipografía, cabecera y pie se configuran en el Personalizador de Kadence.
