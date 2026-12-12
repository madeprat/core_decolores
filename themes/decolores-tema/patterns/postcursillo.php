<?php
/**
 * Title: Postcursillo
 * Slug: decolores/postcursillo
 * Categories: decolores
 * Post Types: page
 * Description: Ultreya, Escuela, formación, oración y acción, y las próximas actividades con enlace al calendario.
 *
 * @package DeColores\Tema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'La Ultreya', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Qué es la Ultreya, dónde y cuándo', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'La Escuela', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Qué es la Escuela de Dirigentes', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Formación', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Formación', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Oración', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Oración', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Acción', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Acción', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Calendario de actividades', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/proximas-actividades {"cantidad":6} /--></div>
<!-- /wp:group -->
