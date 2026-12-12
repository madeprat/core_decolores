<?php
/**
 * Title: Postcursillo
 * Slug: decolores/postcursillo
 * Categories: decolores
 * Post Types: page
 * Description: Ultreya, Escuela, formación, oración y acción, con enlace al calendario de actividades.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_calendario;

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

<!-- wp:group {"className":"decolores-seccion decolores-destacado","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion decolores-destacado"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Calendario de actividades', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_calendario() ); ?>"><?php esc_html_e( 'Ver el calendario', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
