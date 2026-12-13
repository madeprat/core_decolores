<?php
/**
 * Title: Próximo Cursillo
 * Slug: decolores/seccion-proximo
 * Categories: decolores
 * Post Types: page
 * Description: El próximo Cursillo de la diócesis con su cuenta atrás.
 *
 * @package DeColores\Tema
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"anchor":"proximo","align":"full","className":"dc-seccion","layout":{"type":"default"}} -->
<div id="proximo" class="wp-block-group alignfull dc-seccion"><!-- wp:group {"className":"dc-contenedor","layout":{"type":"default"}} -->
<div class="wp-block-group dc-contenedor"><!-- wp:decolores/proximo-cursillo /-->

<!-- wp:buttons {"className":"dc-botones-centro"} -->
<div class="wp-block-buttons dc-botones-centro"><!-- wp:button {"className":"dc-boton-dorado"} -->
<div class="wp-block-button dc-boton-dorado"><a class="wp-block-button__link wp-element-button" href="#inscripcion"><?php esc_html_e( 'Quiero inscribirme', 'decolores' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#precursillo"><?php esc_html_e( 'Qué es un Cursillo', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
