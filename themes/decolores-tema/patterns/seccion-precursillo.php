<?php
/**
 * Title: Precursillo
 * Slug: decolores/seccion-precursillo
 * Categories: decolores
 * Post Types: page
 * Description: Qué es un Cursillo en cuatro tarjetas, próximos Cursillos de la diócesis e inscripción.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\datos_sitio;
use function DeColores\Tema\enlace_pagina;
use function DeColores\Tema\imagen;

defined( 'ABSPATH' ) || exit;

$dc_datos   = datos_sitio();
$dc_tarjeta = static function ( string $foto, string $titulo, string $texto, string $clave ): void {
	?>
<!-- wp:group {"className":"dc-tarjeta","layout":{"type":"default"}} -->
<div class="wp-block-group dc-tarjeta"><!-- wp:image {"sizeSlug":"large"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( imagen( $foto ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( enlace_pagina( $clave ) ); ?>"><?php echo esc_html( $titulo ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $texto ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"dc-mas"} -->
<p class="dc-mas" aria-hidden="true"><?php esc_html_e( 'Leer más →', 'decolores' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php
};
?>
<!-- wp:group {"anchor":"precursillo","align":"full","className":"dc-seccion dc-crema","layout":{"type":"default"}} -->
<div id="precursillo" class="wp-block-group alignfull dc-seccion dc-crema"><!-- wp:group {"className":"dc-contenedor","layout":{"type":"default"}} -->
<div class="wp-block-group dc-contenedor"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'Precursillo', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Tres días para encontrarte con Cristo', 'decolores' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'precursillo' ) ); ?>"><strong><?php esc_html_e( 'Qué es un Cursillo →', 'decolores' ); ?></strong></a></p>
<!-- /wp:paragraph -->

<!-- wp:columns {"className":"dc-tarjetas"} -->
<div class="wp-block-columns dc-tarjetas"><!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'tarjeta-stop.jpg', __( 'Haz un Stop en tu vida', 'decolores' ), __( 'Es una oportunidad para hacer una parada y resituarnos en nuestra realidad.', 'decolores' ), 'stop' ); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'tarjeta-cristo.jpg', __( 'Conoce a Cristo', 'decolores' ), __( 'Todos hemos oído hablar de Cristo, pero quizás no lo conocemos tan bien.', 'decolores' ), 'cristo' ); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'tarjeta-iglesia.jpg', __( 'Conoce a la Iglesia', 'decolores' ), __( 'Se habla mucho de la Iglesia, pero se desconoce cuál es su misión y la labor que realiza.', 'decolores' ), 'iglesia' ); ?></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><?php $dc_tarjeta( 'tarjeta-vida.jpg', __( 'Lánzate hacia una vida mejor', 'decolores' ), __( 'Hacia una vida nueva que se descubre cuando se mira con los ojos de Cristo bajo la perspectiva del amor.', 'decolores' ), 'vida' ); ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"className":"dc-cajas"} -->
<div class="wp-block-columns dc-cajas"><!-- wp:column {"width":"62%","className":"dc-caja"} -->
<div class="wp-block-column dc-caja" style="flex-basis:62%"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php /* translators: %s: nombre de la diócesis */ echo esc_html( sprintf( __( 'Próximos Cursillos en %s', 'decolores' ), $dc_datos['diocesis'] ) ); ?></h3>
<!-- /wp:heading -->

<!-- wp:decolores/proximos-cursillos {"cantidad":6} /-->

<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( enlace_pagina( 'otras-diocesis' ) ); ?>"><strong><?php esc_html_e( '¿Otra fecha? Cursillos en otras diócesis →', 'decolores' ); ?></strong></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"anchor":"inscripcion","className":"dc-caja-azul"} -->
<div id="inscripcion" class="wp-block-column dc-caja-azul"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Inscripción', 'decolores' ); ?></h3>
<!-- /wp:heading -->

<?php $dc_insc = \DeColores\Tema\pagina_inscripcion(); ?>
<!-- wp:paragraph -->
<p><?php echo esc_html( '' !== $dc_datos['texto_inscripcion'] ? $dc_datos['texto_inscripcion'] : __( 'Para inscribirte o resolver cualquier duda, ponte en contacto con el Secretariado.', 'decolores' ) ); ?></p>
<!-- /wp:paragraph -->
<?php if ( '' !== $dc_insc ) : ?>

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"dc-boton-dorado"} -->
<div class="wp-block-button dc-boton-dorado"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $dc_insc ); ?>"><?php esc_html_e( 'Inscríbete aquí', 'decolores' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
<?php if ( '' !== $dc_datos['telefono'] ) : ?>

<!-- wp:buttons -->
<?php $dc_clase_tel = '' !== $dc_insc ? 'is-style-outline dc-boton-claro' : 'dc-boton-dorado'; ?>
<div class="wp-block-buttons"><!-- wp:button {"className":"<?php echo esc_attr( $dc_clase_tel ); ?>"} -->
<div class="wp-block-button <?php echo esc_attr( $dc_clase_tel ); ?>"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $dc_datos['tel_href'] ); ?>"><?php echo esc_html( trim( ( '' !== $dc_datos['contacto_nombre'] ? sprintf( /* translators: %s: persona de contacto */ __( 'Llamar a %s', 'decolores' ), $dc_datos['contacto_nombre'] ) . ' · ' : '' ) . $dc_datos['telefono'] ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<?php endif; ?>
<?php if ( '' !== $dc_datos['whatsapp'] || '' !== $dc_datos['email'] ) : ?>

<!-- wp:paragraph {"className":"dc-otros-contactos"} -->
<p class="dc-otros-contactos"><?php if ( '' !== $dc_datos['whatsapp'] ) : ?><a href="<?php echo esc_url( $dc_datos['whatsapp'] ); ?>"><?php esc_html_e( 'Escribir por WhatsApp', 'decolores' ); ?></a><?php endif; ?><?php if ( '' !== $dc_datos['email'] ) : ?> <a href="mailto:<?php echo esc_attr( antispambot( $dc_datos['email'] ) ); ?>"><?php esc_html_e( 'Escribir un correo', 'decolores' ); ?></a><?php endif; ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
