<?php
/**
 * Tarjeta del Cursillo en su página. Un tema puede sustituirla con decolores/tarjeta-cursillo.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$c = $datos['contacto'];
?>
<section class="decolores-cursillo<?php echo $datos['cancelado'] ? ' is-cancelado' : ''; ?>" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<div class="decolores-cursillo__cabecera">
		<p class="decolores-cursillo__antetitulo">
			<?php esc_html_e( 'Cursillo de Cristiandad', 'decolores' ); ?>
			<?php if ( $datos['tipo'] ) : ?>
				<span class="decolores-cursillo__tipo"><?php echo esc_html( $datos['tipo'] ); ?></span>
			<?php endif; ?>
		</p>
		<p class="decolores-cursillo__fechas"><?php echo esc_html( $datos['fechas'] ); ?></p>
		<?php if ( $datos['diocesis'] ) : ?>
			<?php /* translators: %s: nombre de la diócesis */ ?>
			<p class="decolores-cursillo__diocesis"><?php echo esc_html( sprintf( __( 'Diócesis de %s', 'decolores' ), $datos['diocesis'] ) ); ?></p>
		<?php endif; ?>
		<?php if ( $datos['cancelado'] ) : ?>
			<p class="decolores-cursillo__estado"><?php echo esc_html( $datos['motivo'] ? $datos['motivo'] : __( 'Este Cursillo se ha anulado.', 'decolores' ) ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( ! $datos['cancelado'] && $datos['inicio_iso'] ) : ?>
		<?php require __DIR__ . '/parte-cuenta-atras.php'; ?>
	<?php endif; ?>

	<?php if ( $datos['lugar'] ) : ?>
		<p class="decolores-cursillo__lugar"><span><?php esc_html_e( 'Lugar', 'decolores' ); ?></span> <?php echo esc_html( $datos['lugar'] ); ?></p>
	<?php endif; ?>

	<?php if ( ! $datos['cancelado'] && ( $c['texto'] || $c['tel_href'] || $c['whatsapp'] ) ) : ?>
		<div class="decolores-cursillo__contacto">
			<?php if ( $c['texto'] ) : ?>
				<p><?php echo esc_html( $c['texto'] ); ?></p>
			<?php endif; ?>
			<div class="decolores-botones">
				<?php if ( $c['tel_href'] ) : ?>
					<a class="decolores-boton" href="<?php echo esc_url( $c['tel_href'], array( 'tel' ) ); ?>">
						<?php
						echo esc_html(
							$c['nombre']
								/* translators: %s: nombre de la persona de contacto */
								? sprintf( __( 'Llamar a %s', 'decolores' ), $c['nombre'] )
								: __( 'Llamar', 'decolores' )
						);
						?>
					</a>
				<?php endif; ?>
				<?php if ( $c['whatsapp'] ) : ?>
					<a class="decolores-boton decolores-boton--secundario" href="<?php echo esc_url( $c['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Escribir por WhatsApp', 'decolores' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
