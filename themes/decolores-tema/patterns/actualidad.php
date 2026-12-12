<?php
/**
 * Title: Actualidad
 * Slug: decolores/actualidad
 * Categories: decolores
 * Post Types: page
 * Description: Enlace al calendario completo y últimas noticias.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_calendario;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"decolores-seccion decolores-destacado","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion decolores-destacado"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Calendario', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_calendario() ); ?>"><?php esc_html_e( 'Ver el calendario completo', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Noticias', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:latest-posts {"postsToShow":6,"displayPostDate":true,"displayPostContent":true,"excerptLength":30} /--></div>
<!-- /wp:group -->
