# Runbook

Instalación, actualización y recuperación de los componentes de este repositorio.

## Requisitos del sitio

- WordPress 6.6 o posterior y PHP 8.2 o posterior, con la extensión GD con FreeType para el kit para redes.
- **The Events Calendar** instalado y activado antes que `decolores-actividades`.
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

Los patrones aparecen al editar una página: botón **+** → **Patrones** → categoría **De Colores**.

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
- Calendario de suscripción: `/?decolores-calendario=cursillos`. Cachés `decolores_actividades_ical` (6 horas) y `decolores_actividades_proximos` (hasta que empieza el primer Cursillo, como mucho 6 horas). Se vacían al guardar o borrar un evento, al sincronizar y al guardar los ajustes. Si se ve algo desactualizado, basta con «Sincronizar ahora».
- Al desinstalar se borran las opciones, las cachés y la tarea programada; los eventos se conservan.

### Personalizar las plantillas desde un tema

Un tema puede sustituir las plantillas copiándolas a `decolores/` dentro del tema: `pagina-cursillo.php` y `evento-cursillo.php` (página de cualquier evento: Cursillo o actividad; la variable `$datos['es_cursillo']` distingue), `tarjeta-cursillo.php`, `proximo-cursillo.php`, `parte-cuenta-atras.php` y `cursillos-espana.php` (lista de otras diócesis).
