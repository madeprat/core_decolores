<?php
/**
 * Bloque «Próximo Cursillo». Un tema puede sustituirlo con decolores/proximo-cursillo.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;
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
		<?php if ( $datos['inicio_iso'] ) : ?>
			<?php require __DIR__ . '/parte-cuenta-atras.php'; ?>
		<?php endif; ?>
		<a class="decolores-boton" href="<?php echo esc_url( $datos['enlace'] ); ?>"><?php esc_html_e( 'Toda la información', 'decolores' ); ?></a>
	<?php endif; ?>
</section>
