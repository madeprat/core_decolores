<?php
/**
 * Title: Precursillo
 * Slug: decolores/precursillo
 * Categories: decolores
 * Post Types: page
 * Description: Qué es un Cursillo, cómo inscribirse, el próximo Cursillo y los de otras diócesis.
 *
 * @package DeColores\Tema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Qué es un Cursillo', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Qué es un Cursillo y qué se vive en él', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cómo inscribirse', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Pasos para inscribirse: padrino, Secretariado, contacto', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Próximo Cursillo', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/proximo-cursillo /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cursillos en otras diócesis', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/cursillos-espana /--></div>
<!-- /wp:group -->
