<?php
/**
 * Title: Después del Cursillo
 * Slug: decolores/seccion-postcursillo
 * Categories: decolores
 * Post Types: page
 * Description: «No te quedes solo»: la comunidad, la Ultreya y la Escuela.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_pagina;
use function DeColores\Tema\imagen;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"postcursillo","align":"full","className":"dc-seccion","layout":{"type":"default"}} -->
<div id="postcursillo" class="wp-block-group alignfull dc-seccion"><!-- wp:columns {"verticalAlignment":"center","className":"dc-contenedor"} -->
<div class="wp-block-columns are-vertically-aligned-center dc-contenedor"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"large","className":"dc-foto"} -->
<figure class="wp-block-image size-large dc-foto"><img src="<?php echo esc_url( imagen( 'comunidad.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Un grupo de cursillistas conversa en torno a una mesa', 'decolores' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'Después del Cursillo', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'No te quedes solo', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'La fe no se puede vivir en soledad. Necesitamos una comunidad cristiana en la que compartir la vida y crecer juntos. Si todavía no formas parte de una, la Ultreya te está esperando.', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"dc-explica"} -->
<ul class="wp-block-list dc-explica"><!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Ultreya:', 'decolores' ); ?></strong> <?php esc_html_e( 'un espacio de encuentro y comunidad para compartir la fe.', 'decolores' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Escuela:', 'decolores' ); ?></strong> <?php esc_html_e( 'un espacio para crecer, formarse y profundizar en el carisma cursillista.', 'decolores' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_pagina( 'postcursillo' ) ); ?>"><?php esc_html_e( 'Conoce la Ultreya', 'decolores' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_pagina( 'escuela' ) ); ?>"><?php esc_html_e( 'La Escuela', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
