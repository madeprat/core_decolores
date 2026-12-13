<?php
/**
 * «Próximo Cursillo» en el tema De Colores: la tarjeta del plugin De Colores · Actividades con sus dos
 * acciones dentro, «Quiero inscribirme» (a la página «Inscripción» con el Cursillo elegido o, si no hay, al
 * recuadro de inscripción de la portada) y «Toda la información».
 *
 * @package DeColores\Tema
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

// La página «Inscripción» con este Cursillo ya elegido; sin ella, el recuadro de inscripción de la portada.
$dc_pagina      = \DeColores\Tema\pagina_inscripcion();
$dc_portada     = function_exists( 'pll_home_url' ) ? (string) pll_home_url() : home_url( '/' );
$dc_inscripcion = '' !== $dc_pagina
	? add_query_arg( 'cursillo', (int) ( $datos['id'] ?? 0 ), $dc_pagina ) . '#decolores-inscripcion'
	: ( is_front_page() ? '#inscripcion' : untrailingslashit( $dc_portada ) . '/#inscripcion' );
?>
<section class="decolores-proximo<?php echo empty( $datos['imagen'] ) ? '' : ' tiene-imagen'; ?>" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<?php if ( ! empty( $datos['imagen'] ) ) : ?>
		<a class="decolores-proximo__marco" href="<?php echo esc_url( $datos['enlace'] ); ?>" tabindex="-1" aria-hidden="true"><?php echo wp_kses_post( $datos['imagen'] ); ?></a>
	<?php endif; ?>
	<?php if ( ! empty( $datos['antetitulo'] ) ) : ?>
		<p class="decolores-proximo__antetitulo"><?php echo esc_html( $datos['antetitulo'] ); ?></p>
	<?php endif; ?>
	<?php if ( $datos['vacio'] ) : ?>
		<p class="decolores-proximo__vacio"><?php echo esc_html( $datos['texto'] ); ?></p>
	<?php else : ?>
		<h3 class="decolores-proximo__titulo"><a href="<?php echo esc_url( $datos['enlace'] ); ?>"><?php echo esc_html( $datos['titulo'] ); ?></a></h3>
		<p class="decolores-proximo__fechas">
			<?php echo esc_html( $datos['fechas'] ); ?>
			<?php if ( $datos['tipo'] ) : ?>
				<span class="decolores-proximo__tipo"><?php echo esc_html( $datos['tipo'] ); ?></span>
			<?php endif; ?>
		</p>
		<?php if ( $datos['inicio_iso'] && defined( 'DECOLORES_ACTIVIDADES_DIR' ) ) : ?>
			<?php require DECOLORES_ACTIVIDADES_DIR . 'templates/parte-cuenta-atras.php'; ?>
		<?php endif; ?>
		<p class="dc-proximo-acciones">
			<a class="decolores-boton dc-boton-inscribirme" href="<?php echo esc_url( $dc_inscripcion ); ?>"><?php esc_html_e( 'Quiero inscribirme', 'decolores' ); ?></a>
			<a class="decolores-boton dc-boton-info" href="<?php echo esc_url( $datos['enlace'] ); ?>"><?php esc_html_e( 'Toda la información', 'decolores' ); ?></a>
		</p>
	<?php endif; ?>
</section>
