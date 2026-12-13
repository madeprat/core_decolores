<?php
/**
 * Title: Bienvenida
 * Slug: decolores/seccion-bienvenida
 * Categories: decolores
 * Post Types: page
 * Description: Foto a todo el ancho con la bienvenida al Movimiento, el nombre de la diócesis y los botones principales.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\datos_sitio;
use function DeColores\Tema\imagen;

defined( 'ABSPATH' ) || exit;

$dc_datos = datos_sitio();
/* translators: %s: nombre de la diócesis */
$dc_diocesis = sprintf( __( 'Diócesis de %s', 'decolores' ), $dc_datos['diocesis'] );
?>
<!-- wp:cover {"url":"<?php echo esc_url( imagen( 'portada.jpg' ) ); ?>","dimRatio":70,"customOverlayColor":"#162849","minHeight":600,"align":"full","anchor":"inicio","className":"dc-portada"} -->
<div id="inicio" class="wp-block-cover alignfull dc-portada" style="min-height:600px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#162849"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( imagen( 'portada.jpg' ) ); ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"dc-bienvenida"} -->
<p class="dc-bienvenida"><?php esc_html_e( 'Bienvenido al Movimiento de', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Cursillos de Cristiandad', 'decolores' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"dc-diocesis"} -->
<p class="dc-diocesis"><?php echo esc_html( $dc_diocesis ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"dc-entradilla"} -->
<p class="dc-entradilla"><strong><?php esc_html_e( 'Haz un stop en tu vida.', 'decolores' ); ?></strong> <?php esc_html_e( 'Es una oportunidad para hacer una parada y resituarnos en nuestra realidad.', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"dc-boton-dorado"} -->
<div class="wp-block-button dc-boton-dorado"><a class="wp-block-button__link wp-element-button" href="#precursillo"><?php esc_html_e( 'Qué es un Cursillo', 'decolores' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#proximo"><?php esc_html_e( 'Próximo Cursillo', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
