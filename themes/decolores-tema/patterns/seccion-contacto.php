<?php
/**
 * Title: Contacto
 * Slug: decolores/seccion-contacto
 * Categories: decolores
 * Post Types: page
 * Description: Contacto del Secretariado y redes, con los datos de la diócesis.
 *
 * @package DeColores\Tema
 */

use function DeColores\Tema\datos_sitio;

defined( 'ABSPATH' ) || exit;

$dc_datos = datos_sitio();
$dc_redes = array_filter(
	array(
		'whatsapp'  => $dc_datos['whatsapp'],
		'facebook'  => $dc_datos['facebook'],
		'instagram' => $dc_datos['instagram'],
	)
);
?>
<!-- wp:html -->
<div class="dc-franja alignfull" aria-hidden="true"><span style="background:#b83c3c"></span><span style="background:#c88a28"></span><span style="background:#327a4e"></span><span style="background:#6ba3d6"></span><span style="background:#fcf8d3"></span></div>
<!-- /wp:html -->

<!-- wp:group {"anchor":"contacto","align":"full","className":"dc-seccion dc-oscuro dc-contacto","layout":{"type":"default"}} -->
<div id="contacto" class="wp-block-group alignfull dc-seccion dc-oscuro dc-contacto"><!-- wp:columns {"className":"dc-contenedor"} -->
<div class="wp-block-columns dc-contenedor"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'Contacto', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php /* translators: %s: nombre de la diócesis */ echo esc_html( sprintf( __( 'Cursillos de Cristiandad · Diócesis de %s', 'decolores' ), $dc_datos['diocesis'] ) ); ?></h3>
<!-- /wp:heading -->
<?php if ( '' !== $dc_datos['direccion'] ) : ?>

<!-- wp:paragraph -->
<p><?php echo esc_html( $dc_datos['direccion'] ); ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>
<?php if ( '' !== $dc_datos['telefono'] || '' !== $dc_datos['email'] ) : ?>

<!-- wp:paragraph -->
<p><?php if ( '' !== $dc_datos['telefono'] ) : ?><a href="<?php echo esc_url( $dc_datos['tel_href'] ); ?>"><?php echo esc_html( $dc_datos['telefono'] ); ?></a><?php endif; ?><?php echo '' !== $dc_datos['telefono'] && '' !== $dc_datos['email'] ? ' · ' : ''; ?><?php if ( '' !== $dc_datos['email'] ) : ?><a href="mailto:<?php echo esc_attr( antispambot( $dc_datos['email'] ) ); ?>"><?php echo esc_html( antispambot( $dc_datos['email'] ) ); ?></a><?php endif; ?></p>
<!-- /wp:paragraph -->
<?php endif; ?></div>
<!-- /wp:column -->
<?php if ( $dc_redes ) : ?>

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"dc-etiqueta"} -->
<p class="dc-etiqueta"><?php esc_html_e( 'Síguenos', 'decolores' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:social-links {"className":"is-style-logos-only"} -->
<ul class="wp-block-social-links is-style-logos-only"><?php foreach ( $dc_redes as $dc_servicio => $dc_url ) : ?><!-- wp:social-link {"url":<?php echo wp_json_encode( esc_url_raw( $dc_url ) ); ?>,"service":"<?php echo esc_attr( $dc_servicio ); ?>"} /--><?php endforeach; ?></ul>
<!-- /wp:social-links --></div>
<!-- /wp:column -->
<?php endif; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
