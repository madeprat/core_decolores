<?php
/**
 * Próximos Cursillos de toda España. Un tema puede sustituirla con decolores/cursillos-espana.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$f = $datos['filtros'];
?>
<section class="decolores-espana" style="<?php echo esc_attr( $datos['estilo'] ); ?>">
	<?php if ( $datos['texto'] ) : ?>
		<p class="de-espana__intro"><?php echo esc_html( $datos['texto'] ); ?></p>
	<?php endif; ?>

	<?php if ( ! $datos['grupos'] ) : ?>
		<p class="de-espana__vacio"><?php esc_html_e( 'Ahora mismo no podemos mostrar los Cursillos de otras diócesis. Vuelve a intentarlo más tarde.', 'decolores' ); ?></p>
	<?php else : ?>
		<form class="de-filtros" hidden>
			<label>
				<span><?php esc_html_e( 'Mes', 'decolores' ); ?></span>
				<select data-filtro="mes">
					<option value=""><?php esc_html_e( 'Todos', 'decolores' ); ?></option>
					<?php foreach ( $f['meses'] as $valor => $nombre ) : ?>
						<option value="<?php echo esc_attr( $valor ); ?>"><?php echo esc_html( $nombre ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<span><?php esc_html_e( 'Diócesis', 'decolores' ); ?></span>
				<select data-filtro="diocesis">
					<option value=""><?php esc_html_e( 'Todas', 'decolores' ); ?></option>
					<?php foreach ( $f['diocesis'] as $valor => $nombre ) : ?>
						<option value="<?php echo esc_attr( $valor ); ?>"><?php echo esc_html( $nombre ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<?php if ( count( $f['tipos'] ) > 1 ) : ?>
				<label>
					<span><?php esc_html_e( 'Tipo', 'decolores' ); ?></span>
					<select data-filtro="tipo">
						<option value=""><?php esc_html_e( 'Todos', 'decolores' ); ?></option>
						<?php foreach ( $f['tipos'] as $valor => $nombre ) : ?>
							<option value="<?php echo esc_attr( $valor ); ?>"><?php echo esc_html( $nombre ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php endif; ?>
		</form>

		<?php /* translators: %d: número de Cursillos */ ?>
		<p class="de-espana__cuenta" aria-live="polite" data-plantilla="<?php echo esc_attr( __( '%d Cursillos', 'decolores' ) ); ?>" data-plantilla-uno="<?php echo esc_attr( __( '1 Cursillo', 'decolores' ) ); ?>">
			<?php echo esc_html( sprintf( _n( '%d Cursillo', '%d Cursillos', (int) $datos['total'], 'decolores' ), (int) $datos['total'] ) ); ?>
		</p>

		<?php foreach ( $datos['grupos'] as $grupo ) : ?>
			<div class="de-espana__mes" data-grupo>
				<h3 class="de-espana__titulo-mes"><?php echo esc_html( $grupo['titulo'] ); ?></h3>
				<ol class="de-espana__lista">
					<?php foreach ( $grupo['cursillos'] as $c ) : ?>
						<li class="de-esp<?php echo $c['anulado'] ? ' is-anulado' : ''; ?><?php echo $c['propia'] ? ' is-propia' : ''; ?>" data-mes="<?php echo esc_attr( $c['mes'] ); ?>" data-diocesis="<?php echo esc_attr( $c['diocesis_id'] ); ?>" data-tipo="<?php echo esc_attr( $c['tipo_clave'] ); ?>">
							<div class="de-esp__fecha" aria-hidden="true">
								<span class="de-esp__dia"><?php echo esc_html( $c['fecha']['dia'] ); ?></span>
								<span class="de-esp__mes"><?php echo esc_html( $c['fecha']['mes'] ); ?></span>
							</div>
							<div class="de-esp__cuerpo">
								<p class="de-esp__etiquetas">
									<?php if ( $c['tipo'] ) : ?>
										<span class="de-esp__etiqueta"><?php echo esc_html( $c['tipo'] ); ?></span>
									<?php endif; ?>
									<?php if ( $c['propia'] ) : ?>
										<span class="de-esp__etiqueta de-esp__etiqueta--propia"><?php esc_html_e( 'Nuestra diócesis', 'decolores' ); ?></span>
									<?php endif; ?>
									<?php if ( $c['anulado'] ) : ?>
										<span class="de-esp__etiqueta de-esp__etiqueta--anulado"><?php esc_html_e( 'Anulado', 'decolores' ); ?></span>
									<?php elseif ( $c['en_curso'] ) : ?>
										<span class="de-esp__etiqueta de-esp__etiqueta--curso"><?php esc_html_e( 'Se está celebrando', 'decolores' ); ?></span>
									<?php endif; ?>
								</p>
								<h4 class="de-esp__diocesis">
									<?php /* translators: %s: nombre de la diócesis */ ?>
									<?php echo esc_html( sprintf( __( 'Diócesis de %s', 'decolores' ), $c['diocesis'] ) ); ?>
									<?php if ( $c['numero'] ) : ?>
										<?php /* translators: %d: número del Cursillo */ ?>
										<span class="de-esp__numero"><?php echo esc_html( sprintf( __( 'Cursillo nº %d', 'decolores' ), $c['numero'] ) ); ?></span>
									<?php endif; ?>
								</h4>
								<p class="de-esp__fechas"><?php echo esc_html( $c['fechas'] ); ?></p>
								<?php if ( ! $c['anulado'] && ! $c['propia'] && ( $c['email'] || $c['telefono'] || $c['web'] ) ) : ?>
									<ul class="de-esp__contacto">
										<?php if ( $c['email'] ) : ?>
											<li><a href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></li>
										<?php endif; ?>
										<?php if ( $c['telefono'] ) : ?>
											<li><a href="<?php echo esc_url( $c['tel_href'], array( 'tel' ) ); ?>"><?php echo esc_html( $c['telefono'] ); ?></a></li>
										<?php endif; ?>
										<?php if ( $c['web'] ) : ?>
											<li><a href="<?php echo esc_url( $c['web'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Web del Secretariado', 'decolores' ); ?></a></li>
										<?php endif; ?>
									</ul>
								<?php endif; ?>
							</div>
							<?php if ( $c['enlace'] && ! $c['anulado'] ) : ?>
								<a class="de-esp__accion" href="<?php echo esc_url( $c['enlace'] ); ?>"><?php esc_html_e( 'Ver el Cursillo', 'decolores' ); ?></a>
							<?php elseif ( $c['email'] && ! $c['anulado'] && ! $c['propia'] ) : ?>
								<a class="de-esp__accion de-esp__accion--secundaria" href="<?php echo esc_url( 'mailto:' . $c['email'] ); ?>"><?php esc_html_e( 'Escribir al Secretariado', 'decolores' ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>
		<?php endforeach; ?>

		<p class="de-espana__vacio" data-sin-resultados hidden><?php esc_html_e( 'No hay Cursillos con esos filtros.', 'decolores' ); ?></p>
	<?php endif; ?>

	<?php if ( $datos['fecha'] ) : ?>
		<?php /* translators: %s: fecha de la última actualización */ ?>
		<p class="de-espana__fuente"><?php echo esc_html( sprintf( __( 'Datos del servicio nacional del Movimiento de Cursillos de Cristiandad de España, actualizados el %s.', 'decolores' ), wp_date( 'j/m/Y', (int) $datos['fecha'] ) ) ); ?></p>
	<?php endif; ?>
</section>
