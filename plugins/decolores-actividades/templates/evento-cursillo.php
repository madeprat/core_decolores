<?php
/**
 * Página completa de un Cursillo o de una actividad. Sustituye a la plantilla de evento de The Events Calendar.
 * Un tema puede sustituirla con decolores/evento-cursillo.php.
 *
 * @package DeColores\Actividades
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$c   = $datos['contacto'];
$org = $datos['organizador'];
$ico = static function ( string $nombre ): string {
	$rutas = array(
		'calendario' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
		'lugar'      => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'telefono'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mensaje'    => '<path d="M4 5h16v11H8l-4 4z"/>',
		'correo'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'web'        => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
		'enlace'     => '<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
		'compartir'  => '<circle cx="18" cy="5" r="2.5"/><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="19" r="2.5"/><path d="m8.2 10.8 7.6-4.5M8.2 13.2l7.6 4.5"/>',
		'flecha'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'reloj'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	);
	return '<svg class="de-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ( $rutas[ $nombre ] ?? '' ) . '</svg>';
};
?>
<div id="decolores-evento" class="decolores-evento<?php echo $datos['cancelado'] ? ' is-cancelado' : ''; ?>" style="<?php echo esc_attr( $datos['estilo'] ); ?>">

	<header class="de-cabecera">
		<div class="de-cabecera__textos">
			<p class="de-antetitulo">
				<?php if ( $datos['es_cursillo'] ) : ?>
					<?php echo esc_html( implode( ' · ', array_filter( array( __( 'Cursillo de Cristiandad', 'decolores' ), $datos['tipo'], $datos['diocesis'] ? sprintf( /* translators: %s: diócesis */ __( 'Diócesis de %s', 'decolores' ), $datos['diocesis'] ) : '' ) ) ) ); ?>
				<?php else : ?>
					<?php echo esc_html( $datos['tipo'] ? $datos['tipo'] : __( 'Actividad', 'decolores' ) ); ?>
				<?php endif; ?>
			</p>
			<h1 class="de-titulo"><?php echo esc_html( $datos['titulo'] ); ?></h1>
			<?php if ( $datos['cancelado'] ) : ?>
				<p class="de-aviso-anulado"><?php echo esc_html( $datos['motivo'] ? $datos['motivo'] : ( $datos['es_cursillo'] ? __( 'Este Cursillo se ha anulado.', 'decolores' ) : __( 'Esta actividad se ha anulado.', 'decolores' ) ) ); ?></p>
			<?php endif; ?>
		</div>
		<div class="de-compartir" aria-label="<?php esc_attr_e( 'Compartir', 'decolores' ); ?>">
			<span class="de-compartir__titulo"><?php esc_html_e( 'Compartir', 'decolores' ); ?></span>
			<div class="de-compartir__botones">
				<a class="de-redes de-redes--whatsapp" href="<?php echo esc_url( $datos['compartir']['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'mensaje' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>WhatsApp</span></a>
				<a class="de-redes de-redes--facebook" href="<?php echo esc_url( $datos['compartir']['facebook'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'compartir' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>Facebook</span></a>
				<a class="de-redes de-redes--telegram" href="<?php echo esc_url( $datos['compartir']['telegram'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'mensaje' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>Telegram</span></a>
				<a class="de-redes de-redes--correo" href="<?php echo esc_url( $datos['compartir']['correo'] ); ?>"><?php echo $ico( 'correo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Correo', 'decolores' ); ?></span></a>
				<button type="button" class="de-redes de-redes--copiar" data-enlace="<?php echo esc_url( $datos['enlace'] ); ?>" data-copiado="<?php esc_attr_e( '¡Copiado!', 'decolores' ); ?>"><?php echo $ico( 'enlace' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Copiar enlace', 'decolores' ); ?></span></button>
			</div>
		</div>
	</header>

	<div class="de-rejilla">
		<div class="de-principal">

			<?php if ( $datos['imagen_grande'] ) : ?>
				<figure class="de-imagen"><?php echo wp_kses_post( $datos['imagen_grande'] ); ?></figure>
			<?php endif; ?>

			<dl class="de-datos">
				<div>
					<dt><?php echo esc_html( $datos['etiqueta_inicio'] ?? __( 'Empieza', 'decolores' ) ); ?></dt>
					<dd><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $datos['inicio_largo'] ); ?></dd>
				</div>
				<div>
					<dt><?php echo esc_html( $datos['etiqueta_fin'] ?? __( 'Termina', 'decolores' ) ); ?></dt>
					<dd><?php echo $ico( $datos['icono_fin'] ?? 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $datos['fin_largo'] ); ?></dd>
				</div>
				<div>
					<dt><?php esc_html_e( 'Lugar', 'decolores' ); ?></dt>
					<dd><?php echo $ico( 'lugar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $datos['lugar'] ? $datos['lugar'] : __( 'Por confirmar', 'decolores' ) ); ?></dd>
				</div>
			</dl>

			<?php if ( ! $datos['cancelado'] && $datos['inicio_iso'] ) : ?>
				<?php require __DIR__ . '/parte-cuenta-atras.php'; ?>
			<?php endif; ?>

			<?php if ( $datos['extracto'] || $datos['contenido'] ) : ?>
				<section class="de-seccion">
					<h2 class="de-seccion__titulo"><?php echo esc_html( $datos['es_cursillo'] ? __( 'Sobre este Cursillo', 'decolores' ) : __( 'Sobre esta actividad', 'decolores' ) ); ?></h2>
					<?php if ( $datos['extracto'] ) : ?>
						<p class="de-entradilla"><?php echo esc_html( $datos['extracto'] ); ?></p>
					<?php endif; ?>
					<?php if ( $datos['contenido'] ) : ?>
						<div class="de-contenido"><?php echo $datos['contenido']; // phpcs:ignore WordPress.Security.EscapeOutput -- contenido del editor ya filtrado por the_content. ?></div>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<?php
			// Otro plugin (De Colores · Inscripción) puede poner aquí su propia inscripción para este evento.
			$dc_inscripcion = $datos['cancelado'] ? '' : (string) apply_filters( 'decolores_inscripcion_evento', '', (int) $datos['id'], $datos ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
			?>
			<?php if ( '' !== $dc_inscripcion ) : ?>
				<?php echo $dc_inscripcion; // phpcs:ignore WordPress.Security.EscapeOutput -- HTML escapado por quien lo genera. ?>
			<?php elseif ( ! $datos['cancelado'] && ( $c['texto'] || $c['tel_href'] || $c['whatsapp'] || ! empty( $c['correo'] ) || $datos['web'] ) ) : ?>
				<section class="de-seccion de-inscripcion" id="inscripcion">
					<h2 class="de-seccion__titulo"><?php echo esc_html( $datos['es_cursillo'] ? __( 'Inscripción', 'decolores' ) : __( 'Más información', 'decolores' ) ); ?></h2>
					<?php if ( $c['texto'] ) : ?>
						<p><?php echo esc_html( $c['texto'] ); ?></p>
					<?php endif; ?>
					<div class="de-botones">
						<?php if ( $datos['web'] ) : ?>
							<a class="de-boton" href="<?php echo esc_url( $datos['web'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'web' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( ! empty( $datos['web_inscripcion'] ) ? __( 'Inscribirme', 'decolores' ) : __( 'Ver más información', 'decolores' ) ); ?></span></a>
						<?php endif; ?>
						<?php if ( $c['tel_href'] ) : ?>
							<a class="de-boton" href="<?php echo esc_url( $c['tel_href'], array( 'tel' ) ); ?>"><?php echo $ico( 'telefono' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $c['nombre'] ? sprintf( /* translators: %s: persona de contacto */ __( 'Llamar a %s', 'decolores' ), $c['nombre'] ) : __( 'Llamar', 'decolores' ) ); ?></span></a>
						<?php endif; ?>
						<?php if ( $c['whatsapp'] ) : ?>
							<a class="de-boton de-boton--secundario" href="<?php echo esc_url( $c['whatsapp'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'mensaje' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Escribir por WhatsApp', 'decolores' ); ?></span></a>
						<?php endif; ?>
						<?php if ( ! empty( $c['correo'] ) ) : ?>
							<a class="de-boton de-boton--secundario" href="<?php echo esc_url( $c['correo'], array( 'mailto' ) ); ?>"><?php echo $ico( 'correo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Escribir un correo', 'decolores' ); ?></span></a>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>
		</div>

		<aside class="de-lateral">
			<?php
			// Otro plugin (De Colores · Inscripción) puede poner arriba de la columna lateral su tarjeta.
			echo $datos['cancelado'] ? '' : (string) apply_filters( 'decolores_evento_lateral', '', (int) $datos['id'], $datos ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals, WordPress.Security.EscapeOutput -- HTML del plugin que lo añade, ya escapado.
			?>
			<?php if ( $datos['lugar'] ) : ?>
				<section class="de-tarjeta">
					<h2 class="de-tarjeta__titulo"><?php esc_html_e( 'Lugar', 'decolores' ); ?></h2>
					<p class="de-tarjeta__destacado"><?php echo esc_html( $datos['lugar'] ); ?></p>
					<?php if ( $datos['direccion'] ) : ?>
						<p><?php echo esc_html( $datos['direccion'] ); ?></p>
					<?php endif; ?>
					<?php if ( $datos['mapa'] ) : ?>
						<a class="de-enlace" href="<?php echo esc_url( $datos['mapa'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'lugar' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php esc_html_e( 'Cómo llegar', 'decolores' ); ?></a>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<section class="de-tarjeta">
				<h2 class="de-tarjeta__titulo"><?php esc_html_e( 'Detalles', 'decolores' ); ?></h2>
				<dl class="de-lista">
					<div><dt><?php esc_html_e( 'Fechas', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['fechas'] ); ?></dd></div>
					<?php if ( $datos['horario'] ) : ?>
						<div><dt><?php esc_html_e( 'Horario', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['horario'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $datos['tipo'] ) : ?>
						<div><dt><?php esc_html_e( 'Tipo', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['tipo'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $datos['numero'] ) : ?>
						<div><dt><?php esc_html_e( 'Número', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['numero'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( $datos['diocesis'] ) : ?>
						<div><dt><?php esc_html_e( 'Diócesis', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['diocesis'] ); ?></dd></div>
					<?php endif; ?>
					<div><dt><?php esc_html_e( 'Estado', 'decolores' ); ?></dt><dd><?php echo esc_html( $datos['cancelado'] ? __( 'Anulado', 'decolores' ) : __( 'Programado', 'decolores' ) ); ?></dd></div>
				</dl>
			</section>

			<?php if ( $org['nombre'] ) : ?>
				<section class="de-tarjeta">
					<h2 class="de-tarjeta__titulo"><?php esc_html_e( 'Organiza', 'decolores' ); ?></h2>
					<p class="de-tarjeta__destacado"><?php echo esc_html( $org['nombre'] ); ?></p>
					<ul class="de-contacto">
						<?php if ( $org['telefono'] ) : ?>
							<li><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $org['telefono'] ), array( 'tel' ) ); ?>"><?php echo $ico( 'telefono' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $org['telefono'] ); ?></a></li>
						<?php endif; ?>
						<?php if ( $org['email'] ) : ?>
							<li><a href="<?php echo esc_url( 'mailto:' . antispambot( $org['email'] ) ); ?>"><?php echo $ico( 'correo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( antispambot( $org['email'] ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $org['web'] ) : ?>
							<li><a href="<?php echo esc_url( $org['web'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'web' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( preg_replace( '#^https?://(www\.)?#', '', untrailingslashit( $org['web'] ) ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				</section>
			<?php endif; ?>

			<?php if ( ! $datos['cancelado'] && ( $datos['gcal'] || $datos['ical'] ) ) : ?>
				<section class="de-tarjeta">
					<h2 class="de-tarjeta__titulo"><?php esc_html_e( 'Añadir a mi calendario', 'decolores' ); ?></h2>
					<div class="de-botones de-botones--apilados">
						<?php if ( $datos['gcal'] ) : ?>
							<a class="de-boton de-boton--fino" href="<?php echo esc_url( $datos['gcal'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span>Google Calendar</span></a>
						<?php endif; ?>
						<?php if ( $datos['ical'] ) : ?>
							<a class="de-boton de-boton--fino" href="<?php echo esc_url( $datos['ical'] ); ?>"><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'iPhone, Outlook (iCal)', 'decolores' ); ?></span></a>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $datos['suscripcion'] ) ) : ?>
				<section class="de-tarjeta">
					<h2 class="de-tarjeta__titulo"><?php esc_html_e( 'Todos los Cursillos en tu calendario', 'decolores' ); ?></h2>
					<p><?php esc_html_e( 'Suscríbete y los próximos Cursillos aparecerán solos en tu agenda, con sus cambios y anulaciones.', 'decolores' ); ?></p>
					<div class="de-botones de-botones--apilados">
						<a class="de-boton de-boton--fino" href="<?php echo esc_url( $datos['suscripcion']['google'] ); ?>" target="_blank" rel="noopener"><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Suscribirme en Google Calendar', 'decolores' ); ?></span></a>
						<a class="de-boton de-boton--fino" href="<?php echo esc_url( $datos['suscripcion']['webcal'], array( 'webcal' ) ); ?>"><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php esc_html_e( 'Suscribirme en iPhone u Outlook', 'decolores' ); ?></span></a>
					</div>
				</section>
			<?php endif; ?>
		</aside>
	</div>

	<?php if ( $datos['otros'] ) : ?>
		<section class="de-otros">
			<h2 class="de-otros__titulo"><?php echo esc_html( $datos['es_cursillo'] ? __( 'Próximos Cursillos', 'decolores' ) : __( 'Próximas actividades', 'decolores' ) ); ?></h2>
			<div class="de-otros__lista">
				<?php foreach ( $datos['otros'] as $otro ) : ?>
					<a class="de-otro" href="<?php echo esc_url( $otro['enlace'] ); ?>">
						<?php if ( $otro['imagen'] ) : ?>
							<span class="de-otro__imagen"><?php echo wp_kses_post( $otro['imagen'] ); ?></span>
						<?php else : ?>
							<span class="de-otro__imagen de-otro__fecha" aria-hidden="true"><b><?php echo esc_html( $otro['fecha']['dia'] ?? '' ); ?></b> <?php echo esc_html( $otro['fecha']['mes'] ?? '' ); ?></span>
						<?php endif; ?>
						<span class="de-otro__titulo"><?php echo esc_html( $otro['titulo'] ); ?></span>
						<span class="de-otro__fechas"><?php echo $ico( 'calendario' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $otro['fechas'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</div>
