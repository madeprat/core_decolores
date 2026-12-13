<?php
/**
 * Bloque «Próximos Cursillos». Un tema puede sustituirlo con decolores/proximos-cursillos.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="decolores-evento decolores-lista-cursillos" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<?php if ( $datos['cursillos'] ) : ?>
		<ul class="de-lista">
			<?php foreach ( $datos['cursillos'] as $c ) : ?>
				<li class="de-lista__item">
					<a class="de-lista__enlace" href="<?php echo esc_url( $c['enlace'] ); ?>">
						<span class="de-lista__fecha" aria-hidden="true">
							<span class="de-lista__dia"><?php echo esc_html( $c['dia'] ); ?></span>
							<span class="de-lista__mes"><?php echo esc_html( $c['mes'] ); ?></span>
						</span>
						<span class="de-lista__texto">
							<span class="de-lista__titulo"><?php echo esc_html( $c['titulo'] ); ?></span>
							<span class="de-lista__fechas"><?php echo esc_html( $c['fechas'] ); ?><?php echo $c['tipo'] ? ' · ' . esc_html( $c['tipo'] ) : ''; ?></span>
						</span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<p class="decolores-proximas__vacio"><?php echo esc_html( $datos['texto'] ); ?></p>
	<?php endif; ?>
</div>
