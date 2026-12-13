# Changelog · De Colores · El mundo está de Cursillo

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
