# Changelog · De Colores · Inscripción

## 0.3.1 · 13/12/2026

- Corregido: en la página del Cursillo, con el formulario desplegado, los campos y el botón «Enviar mi inscripción» se salían por la derecha del recuadro (el contenido de un desplegable no hereda el modo de medir las cajas).

## 0.3.0 · 13/12/2026

- **Página del Cursillo más ligera:** el formulario queda plegado tras el botón «Quiero inscribirme» y se abre al pulsarlo (o al llegar desde «Quiero inscribirme» de la portada), con el cursor ya en «Nombre». Si al enviar falta algo, vuelve abierto.
- **Tarjeta «Inscripción abierta» arriba de la columna lateral** (filtro `decolores_evento_lateral` de De Colores · Actividades 0.17.0): «Quiero inscribirme» y las demás formas de contactar, a la vista nada más entrar. En el móvil, donde la columna lateral queda al final, las formas de contactar van bajo el botón.
- **WhatsApp con el teléfono de contacto** si en Eventos → De Colores no hay enlace de WhatsApp (con el prefijo del país de los ajustes).

## 0.2.0 · 13/12/2026

- **La inscripción va en la página de cada Cursillo:** en los Cursillos de la diócesis que aún no han empezado, sustituye al apartado «Inscripción» de De Colores · Actividades (filtro de la 0.16.0), con el Cursillo ya elegido y el enlace «¿Prefieres otra fecha?» a la página «Inscripción». Así no hay dos formas distintas de inscribirse según la página.
- **Formas de inscribirse configurables** (Eventos → Inscripciones → Ajustes, «Cómo se inscribe la gente»): formulario en la web, teléfono, WhatsApp, correo y «en persona» (texto libre: dónde y cuándo). El teléfono, el WhatsApp y el correo son los de Eventos → De Colores. Sin formulario, la página y el recuadro muestran solo las formas de contacto elegidas. El WhatsApp y el correo llevan ya escrito el Cursillo.
- **Bloque «Inscripción: cómo contactar»** (y `[decolores_inscripcion_contacto]`): texto de inscripción, botón «Inscríbete en línea» y las formas de contacto; lo usa la portada del tema De Colores.
- En el ordenador, el botón de teléfono dice al pasar el ratón que copia el número.
- El formulario se adapta al ancho que le dé la página: en la columna estrecha del evento, los botones de contacto van debajo.

## 0.1.0 · 13/12/2026

- **Formulario de inscripción** (bloque y shortcode): Cursillo (o «todavía no sé la fecha»), nombre, teléfono, correo opcional, cómo y cuándo prefiere que le contactemos, cómo nos ha conocido y un comentario opcional. Junto al formulario, «¿Prefieres hablar ya?» con el teléfono y el WhatsApp de la diócesis y los tres pasos de lo que pasa después.
- **Seguimiento** en Eventos → Inscripciones: estados Nueva, Contactada, Plaza confirmada y No sigue; cuentas por estado; botones para llamar, WhatsApp y correo; filtro por Cursillo; descarga CSV (por defecto, solo plazas confirmadas) a salvo de fórmulas; cómo nos han conocido.
- **Avisos:** correo al Secretariado con el enlace al panel (nombre y teléfono solo si se marca en los ajustes), acuse a la persona si dejó su correo, número de inscripciones nuevas en el menú y en el escritorio.
- **Protección de datos:** consentimiento expreso con casilla sin marcar y su prueba (fecha y huella del texto), información básica junto al formulario, borrado automático (30 días después del Cursillo; 6 meses sin fecha), exportar y borrar por correo con las herramientas de WordPress, texto para la política de privacidad, sin dirección IP.
- **Página «Inscripción»** en todos los idiomas con un botón; el tema De Colores la crea desde su asistente.
- En el ordenador, los botones de teléfono copian el número (en el móvil, llaman).
