<?php
/**
 * Title: El Movimiento
 * Slug: decolores/seccion-movimiento
 * Categories: decolores
 * Post Types: page
 * Description: Cita de san Juan Pablo II y qué es el Movimiento de Cursillos de Cristiandad en la diócesis.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\datos_sitio;
use function DeColores\Tema\enlace_pagina;

defined( 'ABSPATH' ) || exit;

$dc_datos = datos_sitio();
?>
<!-- wp:group {"anchor":"movimiento","align":"full","className":"dc-seccion","layout":{"type":"default"}} -->
<div id="movimiento" class="wp-block-group alignfull dc-seccion"><!-- wp:columns {"className":"dc-contenedor"} -->
<div class="wp-block-columns dc-contenedor"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:quote {"className":"dc-cita"} -->
<blockquote class="wp-block-quote dc-cita"><!-- wp:paragraph -->
<p><?php esc_html_e( 'El Cursillo de Cristiandad es un instrumento suscitado por Dios para el anuncio del Evangelio en nuestro tiempo.', 'decolores' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( '— San Juan Pablo II', 'decolores' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'El Movimiento', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Un Movimiento de Iglesia', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'El Movimiento de Cursillos de Cristiandad es un Movimiento de Iglesia de origen español extendido por todo el mundo con una larga experiencia de evangelización en el campo del primer anuncio.', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php /* translators: %s: nombre de la diócesis */ echo esc_html( sprintf( __( 'En nuestra diócesis de %s está plenamente integrado en las estructuras diocesanas formando parte del Foro de Laicos y del Plan Pastoral.', 'decolores' ), $dc_datos['diocesis'] ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'el-movimiento' ) ); ?>"><strong><?php esc_html_e( 'Conoce el Movimiento →', 'decolores' ); ?></strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
