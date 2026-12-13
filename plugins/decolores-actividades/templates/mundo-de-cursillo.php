<?php
/**
 * «El mundo está de Cursillo». Un tema puede sustituirla con decolores/mundo-de-cursillo.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$tarjeta = static function ( array $c, bool $ahora ): void {
	?>
	<li class="de-mundo__cursillo<?php echo $c['propia'] ? ' is-propia' : ''; ?>">
		<p class="de-mundo__diocesis"><?php echo esc_html( $c['diocesis'] ); ?></p>
		<p class="de-mundo__titulo">
			<?php
			echo esc_html(
				null === $c['numero']
					? __( 'Cursillo', 'decolores' )
					/* translators: %d: número del Cursillo */
					: sprintf( __( 'Cursillo nº %d', 'decolores' ), $c['numero'] )
			);
			?>
			<?php if ( $c['tipo'] ) : ?>
				<span class="de-mundo__tipo"><?php echo esc_html( $c['tipo'] ); ?></span>
			<?php endif; ?>
		</p>
		<p class="de-mundo__fechas"><?php echo esc_html( $c['fechas'] ); ?></p>
		<?php if ( $ahora ) : ?>
			<p class="de-mundo__dia">
				<?php
				/* translators: 1: día del Cursillo, 2: días que dura */
				echo esc_html( sprintf( __( 'Día %1$d de %2$d', 'decolores' ), $c['dia'], $c['total'] ) );
				?>
			</p>
		<?php endif; ?>
		<?php if ( $c['correo'] ) : ?>
			<a class="de-mundo__palanca" href="<?php echo esc_attr( 'mailto:' . $c['correo'] . '?subject=' . rawurlencode( $c['asunto'] ) ); ?>"><?php esc_html_e( 'Enviar una palanca', 'decolores' ); ?></a>
		<?php endif; ?>
	</li>
	<?php
};
?>
<section class="decolores-mundo" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<?php if ( $datos['texto'] ) : ?>
		<p class="de-mundo__intro"><?php echo esc_html( $datos['texto'] ); ?></p>
	<?php endif; ?>

	<?php if ( ! $datos['leido'] ) : ?>
		<p class="de-mundo__vacio"><?php esc_html_e( 'Ahora mismo no podemos consultar los Cursillos de toda España. Vuelve a intentarlo más tarde.', 'decolores' ); ?></p>
	<?php else : ?>
		<h3 class="de-mundo__seccion"><span class="de-mundo__punto" aria-hidden="true"></span><?php esc_html_e( 'De Cursillo ahora', 'decolores' ); ?></h3>
		<?php if ( $datos['ahora'] ) : ?>
			<ul class="de-mundo__lista">
				<?php foreach ( $datos['ahora'] as $c ) : ?>
					<?php $tarjeta( $c, true ); ?>
				<?php endforeach; ?>
			</ul>
		<?php else : ?>
			<p class="de-mundo__vacio"><?php esc_html_e( 'Hoy no se está celebrando ningún Cursillo en España.', 'decolores' ); ?></p>
		<?php endif; ?>

		<?php if ( $datos['pronto'] ) : ?>
			<h3 class="de-mundo__seccion"><?php esc_html_e( 'Empiezan esta semana', 'decolores' ); ?></h3>
			<ul class="de-mundo__lista">
				<?php foreach ( $datos['pronto'] as $c ) : ?>
					<?php $tarjeta( $c, false ); ?>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<p class="de-mundo__nota"><?php esc_html_e( 'El botón «Enviar una palanca» abre tu correo con un mensaje para la intendencia de esa diócesis. Esta web no guarda ni envía nada.', 'decolores' ); ?></p>
	<?php endif; ?>
</section>
