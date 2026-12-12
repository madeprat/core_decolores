# Diagnóstico inicial de la web

**Web de los Cursillos de Cristiandad de Valencia · 12 de diciembre de 2026**

## Qué se ha revisado

Se ha revisado el informe de salud que genera el propio WordPress (*Herramientas → Salud del sitio → Información*) en la **réplica** de la web (`cursillosvalencia.es/wp3`), además de sus páginas públicas.

La web real (`cursillosvalencia.es`) no se ha revisado. Si es una copia de la réplica, lo más probable es que tenga lo mismo, pero hay que comprobarlo: al final se explica cómo sacar ese informe.

## Resumen

| Estado | Situación |
|---|---|
| 🟢 | WordPress está al día, la web usa conexión segura (HTTPS) y hay protección contra intentos de entrada |
| 🟡 | Casi todos los plugins y el tema tienen actualizaciones pendientes y ninguno se actualiza solo |
| 🟡 | Hay muchos temas y plugins instalados que no se usan |
| 🔴 | La versión de PHP del servidor deja de recibir parches de seguridad el **31 de diciembre de 2026** |
| 🔴 | No consta ningún sistema de copias de seguridad |

## Lo que está bien

- **WordPress 7.2**, la versión actual.
- **HTTPS activo:** la conexión con la web va cifrada.
- **Limit Login Attempts Reloaded** activo: bloquea a quien intenta adivinar contraseñas.
- **Complianz** gestiona el aviso de cookies.
- **La réplica está oculta a los buscadores**, como debe estar una copia de pruebas.

## Lo que conviene arreglar ya, por seguridad

Estas recomendaciones valen se construya lo que se construya después.

### 1. Cambiar la versión de PHP antes del 31 de diciembre

PHP es el lenguaje en el que funciona WordPress. El servidor usa **PHP 8.2**, que deja de recibir parches de seguridad el 31 de diciembre de 2026. A partir de esa fecha, cualquier fallo que se descubra no se corregirá.

**Qué hacer:** pedir al proveedor del hosting que pase la web a **PHP 8.4**. Primero en la réplica, para comprobar que todo sigue funcionando, y después en la web real.

### 2. Tener copias de seguridad y comprobar que funcionan

No hay ningún plugin de copias de seguridad instalado. Puede que el hosting las haga, pero no consta.

**Qué hacer:** preguntar al hosting si hace copias diarias de archivos y base de datos, cuántos días las guarda y cómo se recuperan. Pedir una recuperación de prueba en la réplica para comprobar que funciona.

### 3. Poner al día el tema y los plugins

Están pendientes de actualizar el tema OceanWP, Elementor, Essential Addons for Elementor, Complianz, Ocean Extra, Site Kit by Google, Smart Slider 3, WP Super Cache y Yoast SEO. Las actualizaciones corrigen fallos, a menudo de seguridad.

**Qué hacer:**

1. Con la copia de seguridad hecha, actualizar todo primero en la réplica y comprobar que la web se ve bien.
2. Hacer lo mismo en la web real.
3. Activar las **actualizaciones automáticas** de los plugins (en *Plugins*, enlace «Activar actualizaciones automáticas» de cada uno), salvo Elementor y el tema, que conviene seguir actualizando a mano y probando antes.

### 4. Borrar lo que no se usa

Hay **10 temas instalados que no se usan** y **4 plugins desactivados** (Akismet, Contact Form 7, Cookiebot y Fullwidth Page Templates). Aunque estén desactivados, si tienen un fallo pueden ser una puerta de entrada.

**Qué hacer:**

- En *Apariencia → Temas*, borrar todos menos OceanWP, OceanWP Child Theme y **Twenty Twenty-Five**, que se deja como tema de emergencia.
- En *Plugins*, borrar los cuatro desactivados. Cookiebot hace lo mismo que Complianz, que es el que está en uso.

### 5. Revisar quién puede administrar la web

Hay 4 usuarios. Cuantas más personas son administradoras, más riesgo hay si alguna contraseña se filtra.

**Qué hacer:** en *Usuarios*, dejar como **Administrador** solo a dos personas. El resto, como **Editor**, que puede publicar y cambiar contenidos pero no instalar nada. Que los administradores usen contraseñas largas y, si es posible, doble factor de autenticación.

## Lo que conviene mejorar

### 6. Ampliar los límites del servidor

- **Tamaño máximo de subida: 2 MB.** Cualquier PDF o foto algo pesada falla al subirla, y también algunos plugins. Lo razonable es **32 MB**.
- **Memoria de WordPress: 40 MB.** Es poca, sobre todo con Elementor. Lo razonable es **256 MB**.

**Qué hacer:** pedirlo al hosting junto con el cambio de PHP.

### 7. Preparar la base de datos para emojis

La base de datos usa una codificación antigua (`utf8`) que no admite emojis (🙏 ❤️ 🕊️). Si alguien escribe uno en un formulario o una noticia, puede perderse o dar error.

**Qué hacer:** pedir al hosting que convierta la base de datos a **`utf8mb4`**, siempre con copia de seguridad previa y primero en la réplica.

### 8. Decidir qué hacer con Site Kit de Google

Site Kit está instalado pero sin conectar, así que no mide nada. O se conecta a Google Search Console en la web real, para saber cómo encuentra la gente la web en Google, o se desinstala.

### 9. Comprobar que la web real es visible en Google

En la réplica está activada la opción de ocultarla a los buscadores, y es correcto. En la web real tiene que estar **desactivada**.

**Qué hacer:** en la web real, *Ajustes → Lectura*, comprobar que **no** está marcada la casilla «Disuadir a los motores de búsqueda de indexar este sitio».

## Qué pedir al hosting, en un solo mensaje

> Hola. Para la web cursillosvalencia.es y su réplica en /wp3 os pedimos, empezando por la réplica:
>
> 1. Pasar PHP de la versión 8.2 a la 8.4.
> 2. Subir el tamaño máximo de subida de archivos a 32 MB (upload_max_filesize y post_max_size) y la memoria de PHP a 256 MB.
> 3. Convertir la base de datos a utf8mb4, con copia de seguridad previa.
> 4. Confirmarnos si hacéis copias de seguridad diarias, cuántos días se guardan y cómo se recuperan, y hacer una recuperación de prueba en la réplica.
>
> Gracias.

## Cómo sacar el informe de salud de la web real

1. Entrar en el panel de la web real como administrador.
2. Ir a *Herramientas → Salud del sitio*.
3. Abrir la pestaña **Información**.
4. Pulsar **Copiar la información del sitio al portapapeles** y pegarla en un correo o documento.

## Detalle técnico

| Elemento | Valor en la réplica |
|---|---|
| WordPress | 7.2 |
| PHP | 8.2.36 |
| Base de datos | MariaDB 10.11.20, codificación `utf8` |
| Servidor | Apache sobre Linux; por la estructura de carpetas, probablemente con panel Plesk |
| Tema activo | OceanWP Child Theme 1.0 (padre OceanWP 4.2.8, disponible 4.2.9) |
| Plugins activos | Complianz 7.5.6, Elementor 4.3.5, Essential Addons for Elementor 6.8.8, Limit Login Attempts Reloaded 3.4.13, List category posts 0.96.0, Ocean Extra 2.6.3, Ocean Stick Anything 2.1.1, Site Kit by Google 1.190.0, Smart Slider 3 3.5.1.40, WP Super Cache 3.1.5, Yoast SEO 28.8 |
| Plugins inactivos | Akismet 5.7.2, Contact Form 7 5.9.3, Cookiebot 4.7.5, Fullwidth Page Templates 1.2.0 |
| Temas inactivos | 10 |
| Límite de subida | 2 MB (`upload_max_filesize`), 8 MB (`post_max_size`) |
| Memoria | `WP_MEMORY_LIMIT` 40 MB, PHP 128 MB |
| Caché | WP Super Cache activo |
| Usuarios | 4 |
