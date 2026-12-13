# De Colores Digital · Descripción del producto

**Actualizado el 13/12/2026.** Describe qué web tendrá el Secretariado de Cursillos de Cristiandad de Valencia cuando terminen las entregas previstas, de qué piezas está hecha y en qué entrega se construye cada una. Es la referencia del producto: el método de trabajo está en `METODO_MADE_WORDPRESS.md`, las decisiones en `DECISIONES.md` y el avance, con las versiones, en `ESTADO.md`.

## 1. Qué es

Una web que **se mantiene casi sola** y sirve de **punto de referencia común** del Movimiento en la diócesis, sin pedir a nadie que deje WhatsApp ni las redes.

- **Se alimenta sola:** los Cursillos llegan del servicio nacional del MCC; las demás actividades, de un Excel; la imagen y el texto para redes salen de la propia web.
- **Lleva a la gente a la web desde donde ya está:** cada Cursillo y actividad tiene su página para compartir por WhatsApp y redes, con cuenta atrás, cómo llegar y contacto.
- **Pocas páginas fijas:** la web actual tiene 25 páginas y 26 entradas desde 2023 y apenas se actualiza, porque mantenerla además de las redes es pesado. El contenido que no cambia (qué es el Movimiento, qué es un Cursillo, la vida después) se escribe una vez y apenas se toca.
- **Reutilizable por otras diócesis:** cada una con su propia web y hosting, instalando los mismos componentes y cambiando su número de diócesis en los ajustes.

## 2. Para quién

| Quién | Qué necesita | Qué le da la web |
|---|---|---|
| **Quien no conoce el Cursillo** | Saber qué es y cuándo hay uno | El Cursillo: qué es un Cursillo, el próximo con su cuenta atrás, cómo inscribirse y contacto |
| **Quien prefiere otra fecha** | Un Cursillo en otra diócesis | Lista de los próximos Cursillos de toda España, con filtros y el contacto de cada Secretariado |
| **El cursillista** | Ultreyas, Escuela, retiros, convivencias | Después del Cursillo: calendario de actividades, suscripción al calendario, páginas para compartir |
| **Quien acompaña un Cursillo** | Enviar palancas | Palancas: «El mundo está de Cursillo» y envío de palancas (E3) |
| **El gestor (Paco)** | Mantener la web sin esfuerzo | Nada que hacer para los Cursillos; subir el Excel cuando cambie la programación |
| **La responsable de redes** | Publicar sin diseñar y sin acordarse de cuándo | Kit para redes: imagen y texto listos, qué toca publicar cada día con aviso por correo, y compartir desde el móvil |
| **Responsables** | Materiales y formación de la Escuela de responsables | Zona privada de la Escuela, más adelante si se ve necesaria |
| **Otro Secretariado** | Una web igual sin empezar de cero | Los mismos ZIP, su número de diócesis y sus textos |

## 3. Cómo será la web (mapa del sitio)

Navegación decidida en D-15, en **castellano, valenciano e inglés** (D-13). La última columna reparte las 25 páginas que tiene hoy la web; juntar sus textos es tarea del Secretariado, sobre un borrador hecho con lo que ya está escrito.

| Sección | Qué contiene | Cómo se mantiene | Páginas actuales que se integran |
|---|---|---|---|
| **Inicio** | Próximo Cursillo con cuenta atrás, próximas actividades, qué es un Cursillo en una frase, redes y canal de WhatsApp | Automático | Cursillos de Cristiandad de la Diócesis de Valencia (inicio), Presentación |
| **El Movimiento** | Qué es el Movimiento de Cursillos de Cristiandad y su carisma | Texto fijo | Conoce a Cristo, Conoce a la Iglesia |
| **El Cursillo** | Qué es un Cursillo, cómo inscribirse, próximos Cursillos de Valencia y de otras diócesis | Texto fijo y listas automáticas | El Cursillo, Haz un Stop en tu vida, Lánzate hacia una vida mejor |
| **Después del Cursillo** | Ultreya, Escuela de responsables (solo qué es), formación, oración y acción; calendario de actividades | Texto fijo y Excel | La Ultreya, Ultreya de San Pablo, Oración de la Ultreya, La Escuela, Formación, Oración, Acción |
| **Palancas** | «El mundo está de Cursillo» y envío de palancas | Automático (E3) | — |
| **Actualidad** | Calendario completo y noticias | Automático; noticias solo cuando las haya | Calendario, Noticias, Entradas |
| Pie | Contacto y logotipo de la diócesis, enlaces (con Colabora), redes y canal de WhatsApp; debajo, páginas legales (cookies, privacidad) | Automático, con los datos de los ajustes; páginas legales, texto fijo | Colabora, Contacto, Política de cookies (UE), Política de privacidad, Protección de datos en formularios |

Tema: hijo de Kadence (D-16). **La portada es una sola página larga con todas las secciones** y menú fijo con enlaces a cada una (D-18); los textos largos siguen en sus páginas, enlazados con «Leer más». Traducción: Polylang gratuito (D-13).

Cada Cursillo y cada actividad tiene **su propia página**:
- botones para compartir;
- imagen, fechas y horario, y lugar con «Cómo llegar»;
- cuenta atrás;
- inscripción (en los Cursillos de la diócesis, el formulario «te llamamos» y las formas de contactar que elija cada diócesis) o más información;
- organizador, «Añadir a mi calendario» y los siguientes eventos.

## 4. Cómo se gestiona durante el año

| Tarea | Quién | Cuándo | Cómo |
|---|---|---|---|
| Publicar y anular Cursillos | Nadie en la web | — | Se dan de alta y se anulan en el servicio nacional, como hasta ahora; la web se sincroniza cada día |
| Programación de actividades | Gestor | Al empezar el curso y cuando cambie | Descargar la programación actual, corregir el Excel y subirlo; la web enseña los cambios antes de aplicarlos |
| Publicar en redes | Responsable de redes | Cuando le llega el aviso | Eventos → Kit para redes, «Hoy toca publicar»: compartir desde el móvil (o descargar la imagen y copiar el texto) y marcarlo como publicado |
| Textos fijos | Secretariado | Rara vez | Editor de bloques de WordPress, sin Elementor |
| Actualizaciones | Gestor o Made | Con cada versión | Subir el ZIP en la réplica, comprobar y repetir en la web real |

El detalle paso a paso está en `MANUAL_GESTOR.md`.

## 5. Piezas

| Pieza | Qué es | Estado |
|---|---|---|
| **WordPress** | Gestor de contenidos, en el hosting del Secretariado | En uso |
| **The Events Calendar** (gratuito) | Base de los eventos: calendario, lugares, organizadores, suscripción | En uso (D-10) |
| **`decolores-actividades`** (propio) | Cursillos del servicio nacional, actividades desde Excel, páginas de evento, cuenta atrás, otras diócesis, calendario de suscripción, kit para redes con plan de publicación, y redes y canal de WhatsApp de la diócesis | E1 y E4: construido |
| **Kadence** (gratuito) | Tema base: cabecera, pie, menús, colores y tipografía desde el Personalizador | E2 (D-16) |
| **`decolores-tema`** (propio) | Tema hijo de Kadence con los patrones de las secciones y un asistente que crea esas páginas y el menú; sustituye a OceanWP y Elementor | E2: construido |
| **Polylang** (gratuito) | Castellano, valenciano e inglés; los eventos se ven en todos los idiomas | E2 (D-13): en uso |
| **`decolores-mundo`** (propio) | «El mundo está de Cursillo»: globo que gira con los Cursillos de otras diócesis (servicio nacional) y los propios (eventos de la web), palancas para los propios y mural | E3 (D-21): construido |
| **`decolores-palancas`** (propio) | Cartas de palanca anónimas por número de participante, con código del Cursillo, hoja para imprimir y borrado automático | E3 (D-21): construido |
| **Redes** | Publicación asistida en Facebook, Instagram y WhatsApp y canal de WhatsApp, dentro de `decolores-actividades` (D-23) | E4: construido |
| **`decolores-inscripcion`** (propio) | Inscripción «te llamamos» en la página de cada Cursillo, formas de contacto que elige cada diócesis, seguimiento hasta confirmar la plaza y borrado automático; sin pago | E5 (D-22): comprobado en la réplica |
| **Asistente** | Bot de ayuda que responde con el contenido de la web | E6 |
| **Zona de la Escuela** | Área privada de la Escuela de responsables; LearnPress u otro plugin si hace falta | Más adelante, si se ve necesaria (D-15) |

Reglas de las piezas propias: los datos viven en los plugins y el tema solo presenta; nada fijo en el código (diócesis, textos, teléfonos, colores); sin librerías ni fuentes desde fuera; datos personales los mínimos.

## 6. Qué ya funciona

En `decolores-actividades`:

- **Cursillos automáticos:** sincronización diaria con el servicio nacional, con altas, cambios y anulaciones; organizador por diócesis; casa habitual, imagen y resumen automáticos.
- **Página de evento** para Cursillos y actividades, con compartir, cuenta atrás, «Cómo llegar», contacto, «Añadir a mi calendario» y siguientes eventos.
- **Bloque «Próximo Cursillo»** con cuenta atrás, para la portada.
- **Bloque «Próximas actividades»**, para la portada y «Después del Cursillo».
- **Bloque «Próximos Cursillos»** y datos de la diócesis para el tema.
- **Traducciones** al valenciano y al inglés de todo el plugin y del tema, y textos de los ajustes traducibles con Polylang.
- **Cursillos en otras diócesis:** lista de toda España con filtros y contacto de cada Secretariado.
- **Calendario de suscripción** de todos los Cursillos para Google Calendar, iPhone y Outlook.
- **Programación desde Excel:** subir, ver qué cambia, confirmar; descargar la programación actual para corregirla.
- **Kit para redes:** imagen para publicación y para estados, y texto con el enlace, de cada evento; plan de cuándo publicar cada uno (anuncio, una semana antes, víspera y, en los Cursillos, durante el Cursillo), aviso por correo a quien publica y compartir desde el móvil en Instagram, Facebook y WhatsApp.
- **Redes y canal de WhatsApp** de la diócesis configurables; el tema los muestra en el pie.

En `decolores-tema`: portada de una página con su asistente (portada, «Leer más», menú con el botón «Palancas» y banderas, idiomas, páginas de Inscripción, Palancas y otras diócesis), franja de novedades bajo el menú, noticia destacada en la bienvenida, pie único con contacto, logotipo de la diócesis, enlaces, redes y canal de WhatsApp, páginas de evento a ancho completo y diseño común de páginas interiores y noticias.

En `decolores-inscripcion`: formulario corto en la página de cada Cursillo, que se abre con «Quiero inscribirme», y página «Inscripción» para quien aún no sabe la fecha; formas de contactar que elige cada diócesis (formulario, teléfono, WhatsApp, correo, en persona); avisos al Secretariado, seguimiento de cada persona hasta confirmar su plaza, descarga para la Intendencia y borrado automático de los datos.

En `decolores-mundo` y `decolores-palancas`: página «Palancas» con el globo de los Cursillos, palancas al momento para los de la diócesis, mural, próximos Cursillos, y cartas de palanca anónimas por número de participante.

## 7. Origen de las ideas

### Guía fundacional de ChatGPT (`historico/De_Colores_Digital_Guia_Fundacional_v0.1.docx`)

| Propuesta de la guía | En este proyecto |
|---|---|
| Principios: fidelidad al carisma, autonomía de cada diócesis, código abierto y gratuito, modularidad, inclusión, privacidad | Adoptados. Licencia GPL (D-09), cada diócesis con su web y sus datos, sin telemetría, nada fijo en el código |
| Tema de bloques como primer producto | Se adelantó la agenda (E1) porque era donde estaba el valor y el trabajo; el tema llega en la E2 |
| Core (identidad, asistente de configuración) | Sin plugin aparte por ahora: la configuración vive en los ajustes de cada plugin y del tema |
| Agenda | Hecha: The Events Calendar y `decolores-actividades` |
| Cursillos (ficha pública y contacto) | Hecha, con la inscripción de la E5 |
| Comunicación (plantillas para convocatorias) | Kit para redes con plan de publicación y aviso (E4) |
| Intendencia (oración y palancas) | E3 · Palancas |
| Escuela | Zona privada de la Escuela de responsables, más adelante si se ve necesaria |
| Comunidad (directorio de Ultreyas) | Las Ultreyas son actividades del Excel; un directorio con ubicación y horario se valorará en «Después del Cursillo» |
| Biblioteca, Memoria histórica, Dashboard | No previstos; se valorarán si aparece la necesidad |
| IA | E6 · Asistente sobre el contenido de la web |
| Organización `decolores-digital` con un repositorio por componente | Un único repositorio, `madeprat/core_decolores` (D-02) |
| Flujo con Issues, pull requests, CI, versiones y Definition of Done | Adoptado a través del Método MADE para WordPress |

### Plantilla común de Gemini

| Propuesta | En este proyecto |
|---|---|
| Mapa del sitio: Inicio / El Movimiento / Precursillo / Postcursillo / Palancas / Actualidad | Adoptado como navegación de la E2, con «El Cursillo» y «Después del Cursillo» como nombres (D-15) |
| Castellano y valenciano | Adoptado, más inglés (D-13) |
| Kadence | Elegido como tema base, con un tema hijo propio (D-16) |
| Zona privada para dirigentes | Más adelante, si se ve necesaria, para la Escuela de responsables (D-15) |
| Réplica por copia (All-in-One WP Migration) y Multisite | Descartados (D-15) |

## 8. Fuera de alcance

- Una plataforma central para todas las diócesis, un directorio de personas o una red social propia.
- Guardar datos espirituales o íntimos, o datos de participantes fuera de lo imprescindible para inscribirse.
- Elementor u otros constructores de páginas (D-04).
- Event Espresso (D-11).
- Subir una imagen por actividad: el diseño corporativo se genera solo (D-05).

## 9. Hoja de ruta

| Entrega | Resultado | Estado |
|---|---|---|
| E0 · Cimientos | Método, diagnóstico, repositorio, CI y empaquetado | Hecha |
| E1 · Cursillos y actividades | Lo de `decolores-actividades` del apartado 6 | Hecha en la réplica |
| E2 · Tema | La web completa con el mapa del sitio, en tres idiomas, sin OceanWP ni Elementor | Hecha en la réplica |
| E3 · Palancas | «El mundo está de Cursillo» y cartas de palanca anónimas | Construida; validación en la réplica |
| E4 · Redes | Publicación asistida en Facebook, Instagram y WhatsApp (D-23) y canal de WhatsApp en la web | Construida, sin instalar |
| E5 · Inscripción | Inscripción a los Cursillos con seguimiento | Comprobada en la réplica |
| E6 · Asistente | Bot de ayuda sobre el contenido de la web | Pendiente |
| Más adelante | Zona privada de la Escuela de responsables, si se ve necesaria | — |

**Criterio de éxito:** el Secretariado mantiene la web sin depender de quien escribió el código, y otra diócesis puede instalarla y usarla por su cuenta.
