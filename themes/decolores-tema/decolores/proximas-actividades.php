<?php
/**
 * «Próximas actividades» en el tema De Colores: como la del plugin De Colores · Actividades, con la fecha en
 * el mismo recuadro que la lista de Cursillos también sobre la foto, para que todas las fechas se lean igual.
 *
 * @package DeColores\Tema
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="decolores-evento decolores-proximas" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<?php if ( $datos['otros'] ) : ?>
		<div class="de-otros">
			<div class="de-otros__lista">
				<?php foreach ( $datos['otros'] as $otro ) : ?>
					<a class="de-otro" href="<?php echo esc_url( $otro['enlace'] ); ?>">
						<?php if ( $otro['imagen'] ) : ?>
							<span class="de-otro__imagen dc-con-fecha"><?php echo wp_kses_post( $otro['imagen'] ); ?><span class="dc-fecha" aria-hidden="true"><b><?php echo esc_html( $otro['fecha']['dia'] ?? '' ); ?></b> <?php echo esc_html( $otro['fecha']['mes'] ?? '' ); ?></span></span>
						<?php else : ?>
							<span class="de-otro__imagen de-otro__fecha" aria-hidden="true"><b><?php echo esc_html( $otro['fecha']['dia'] ?? '' ); ?></b> <?php echo esc_html( $otro['fecha']['mes'] ?? '' ); ?></span>
						<?php endif; ?>
						<?php if ( $otro['tipo'] ) : ?>
							<span class="de-otro__tipo"><?php echo esc_html( $otro['tipo'] ); ?></span>
						<?php endif; ?>
						<span class="de-otro__titulo"><?php echo esc_html( $otro['titulo'] ); ?></span>
						<span class="de-otro__fechas"><?php echo esc_html( $otro['fechas'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php else : ?>
		<p class="decolores-proximas__vacio"><?php esc_html_e( 'No hay actividades programadas en las próximas semanas.', 'decolores' ); ?></p>
	<?php endif; ?>
	<?php if ( $datos['calendario'] ) : ?>
		<p class="decolores-proximas__calendario"><a class="de-boton" href="<?php echo esc_url( $datos['calendario'] ); ?>"><?php esc_html_e( 'Ver el calendario', 'decolores' ); ?></a></p>
	<?php endif; ?>
</div>
