<?php
/**
 * Title: Inicio
 * Slug: decolores/inicio
 * Categories: decolores
 * Post Types: page
 * Description: Portada: presentación, próximo Cursillo con cuenta atrás, próximas actividades, accesos a las secciones y redes.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\enlace_calendario;
use function DeColores\Tema\enlace_pagina;

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"decolores-seccion decolores-destacado","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion decolores-destacado"><!-- wp:heading {"textAlign":"center","level":1} -->
<h1 class="wp-block-heading has-text-align-center"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","placeholder":<?php echo wp_json_encode( __( 'Qué es un Cursillo, en una frase', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p class="has-text-align-center"></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_pagina( 'precursillo' ) ); ?>"><?php esc_html_e( 'Qué es un Cursillo', 'decolores' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( enlace_calendario() ); ?>"><?php esc_html_e( 'Calendario', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Próximo Cursillo', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/proximo-cursillo /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Próximas actividades', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:decolores/proximas-actividades {"cantidad":3} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"decolores-seccion","layout":{"type":"constrained"}} -->
<div class="wp-block-group decolores-seccion"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'El Movimiento', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Una frase sobre el Movimiento', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'el-movimiento' ) ); ?>"><?php esc_html_e( 'Conoce el Movimiento', 'decolores' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Después del Cursillo', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"placeholder":<?php echo wp_json_encode( __( 'Una frase sobre la Ultreya y la Escuela', 'decolores' ), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'postcursillo' ) ); ?>"><?php esc_html_e( 'Ultreya, Escuela y actividades', 'decolores' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Síguenos', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:social-links -->
<ul class="wp-block-social-links"><!-- wp:social-link {"url":"","service":"whatsapp"} /-->

<!-- wp:social-link {"url":"","service":"facebook"} /-->

<!-- wp:social-link {"url":"","service":"instagram"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
