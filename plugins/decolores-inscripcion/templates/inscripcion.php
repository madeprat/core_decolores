<?php
/**
 * Formulario de inscripción. Un tema puede sustituirla con decolores/inscripcion.php.
 *
 * @package DeColores\Inscripcion
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$v = $datos['valores'];
$o = $datos['opciones'];
$s = $datos['sitio'];
?>
<section class="decolores-inscripcion" id="decolores-inscripcion">
	<?php if ( $datos['recibida'] ) : ?>
		<div class="di-gracias" role="status">
			<p class="di-gracias__titulo"><?php esc_html_e( '¡Gracias! Hemos recibido tu inscripción.', 'decolores' ); ?></p>
			<p><?php esc_html_e( 'En los próximos días te llamaremos para contarte cómo es el Cursillo, resolver tus dudas y confirmar tu plaza. Si nos dejaste tu correo, te hemos enviado un acuse.', 'decolores' ); ?></p>
			<?php if ( '' !== $s['telefono'] && \DeColores\Inscripcion\Inscripciones::ajustes()['canal_telefono'] ) : ?>
				<?php /* translators: %s: teléfono */ ?>
				<p><?php echo esc_html( sprintf( __( 'Si prefieres adelantarte, llámanos al %s.', 'decolores' ), $s['telefono'] ) ); ?></p>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div class="di-cabecera">
			<h2 class="di-titulo"><?php echo esc_html( $datos['fijo'] ? __( 'Inscríbete en este Cursillo', 'decolores' ) : __( 'Inscríbete en un Cursillo', 'decolores' ) ); ?></h2>
			<?php if ( $datos['formulario'] && $datos['fijo'] ) : ?>
				<p class="di-intro"><?php esc_html_e( 'Son dos minutos: déjanos tu nombre y tu teléfono y te llamamos para contarte cómo es y reservar tu plaza. Sin compromiso.', 'decolores' ); ?></p>
			<?php elseif ( $datos['formulario'] ) : ?>
				<p class="di-intro"><?php esc_html_e( 'Déjanos tu nombre y tu teléfono y te llamamos: te contamos cómo es, resolvemos tus dudas y reservamos tu plaza. Sin compromiso.', 'decolores' ); ?></p>
			<?php else : ?>
				<p class="di-intro"><?php echo esc_html( '' !== $s['texto_inscripcion'] ? $s['texto_inscripcion'] : __( 'Para inscribirte o resolver cualquier duda, ponte en contacto con el Secretariado.', 'decolores' ) ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $datos['error'] ) : ?>
			<p class="di-aviso" role="alert"><?php echo esc_html( $datos['error'] ); ?></p>
		<?php endif; ?>

		<?php if ( ! $datos['formulario'] ) : ?>
			<div class="di-solo-canales"><?php echo $datos['canales']; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en Canales::html(). ?></div>
		<?php else : ?>
		<?php if ( $datos['fijo'] ) : ?>
		<details class="di-desplegable" id="di-desplegable"<?php echo $datos['abierto'] ? ' open' : ''; ?>>
			<summary class="di-abrir"><?php esc_html_e( 'Quiero inscribirme', 'decolores' ); ?></summary>
		<?php endif; ?>
		<div class="di-cuerpo">
			<form class="di-formulario" method="post" action="#decolores-inscripcion" novalidate>
				<input type="hidden" name="decolores_inscripcion" value="1">
				<input type="hidden" name="ficha" value="<?php echo esc_attr( $datos['ficha'] ); ?>">
				<p class="di-trampa" aria-hidden="true">
					<label><?php esc_html_e( 'Deja este campo vacío', 'decolores' ); ?> <input type="text" name="web" value="" tabindex="-1" autocomplete="off"></label>
				</p>

				<?php if ( $datos['fijo'] ) : ?>
					<input type="hidden" name="cursillo" value="<?php echo esc_attr( (string) $datos['fijo']['id'] ); ?>">
					<p class="di-fijo">
						<span><?php esc_html_e( 'Te inscribes en:', 'decolores' ); ?></span>
						<strong><?php echo esc_html( $datos['fijo']['nombre'] ); ?></strong>
						<?php if ( $datos['otra_fecha'] ) : ?>
							<a href="<?php echo esc_url( $datos['otra_fecha'] ); ?>"><?php esc_html_e( '¿Prefieres otra fecha?', 'decolores' ); ?></a>
						<?php endif; ?>
					</p>
				<?php else : ?>
				<fieldset class="di-grupo">
					<legend><?php esc_html_e( '¿A qué Cursillo quieres ir?', 'decolores' ); ?></legend>
					<div class="di-opciones di-opciones--cursillos">
						<?php foreach ( $datos['cursillos'] as $c ) : ?>
							<label class="di-opcion">
								<input type="radio" name="cursillo" value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php checked( (string) ( $v['cursillo'] ?? '' ), (string) $c['id'] ); ?>>
								<span><?php echo esc_html( $c['nombre'] ); ?></span>
							</label>
						<?php endforeach; ?>
						<label class="di-opcion">
							<input type="radio" name="cursillo" value="0" <?php checked( in_array( (string) ( $v['cursillo'] ?? '' ), array( '', '0' ), true ) ); ?>>
							<span><?php esc_html_e( 'Todavía no sé la fecha: quiero que me informéis', 'decolores' ); ?></span>
						</label>
					</div>
				</fieldset>
				<?php endif; ?>

				<fieldset class="di-grupo">
					<legend><?php esc_html_e( 'Tus datos', 'decolores' ); ?></legend>
					<p class="di-campo">
						<label for="di-nombre"><?php esc_html_e( 'Nombre', 'decolores' ); ?> <span class="di-obligatorio" aria-hidden="true">*</span></label>
						<input id="di-nombre" type="text" name="nombre" required maxlength="80" autocomplete="name" value="<?php echo esc_attr( (string) ( $v['nombre'] ?? '' ) ); ?>">
					</p>
					<p class="di-campo">
						<label for="di-telefono"><?php esc_html_e( 'Teléfono', 'decolores' ); ?> <span class="di-obligatorio" aria-hidden="true">*</span></label>
						<input id="di-telefono" type="tel" name="telefono" required maxlength="22" autocomplete="tel" inputmode="tel" value="<?php echo esc_attr( (string) ( $v['telefono'] ?? '' ) ); ?>">
					</p>
					<p class="di-campo">
						<label for="di-correo"><?php esc_html_e( 'Correo (si quieres recibir un acuse)', 'decolores' ); ?></label>
						<input id="di-correo" type="email" name="correo" maxlength="120" autocomplete="email" value="<?php echo esc_attr( (string) ( $v['correo'] ?? '' ) ); ?>">
					</p>
				</fieldset>

				<fieldset class="di-grupo">
					<legend><?php esc_html_e( '¿Cómo prefieres que te contactemos?', 'decolores' ); ?></legend>
					<div class="di-opciones di-opciones--fila">
						<?php foreach ( $o['contacto'] as $clave => $texto ) : ?>
							<label class="di-opcion di-opcion--corta">
								<input type="radio" name="contacto" value="<?php echo esc_attr( $clave ); ?>" <?php checked( (string) ( $v['contacto'] ?? 'llamada' ), $clave ); ?>>
								<span><?php echo esc_html( $texto ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
					<p class="di-subtitulo"><?php esc_html_e( '¿Cuándo te viene mejor?', 'decolores' ); ?></p>
					<div class="di-opciones di-opciones--fila">
						<?php foreach ( $o['franja'] as $clave => $texto ) : ?>
							<label class="di-opcion di-opcion--corta">
								<input type="radio" name="franja" value="<?php echo esc_attr( $clave ); ?>" <?php checked( (string) ( $v['franja'] ?? 'cualquiera' ), $clave ); ?>>
								<span><?php echo esc_html( $texto ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="di-grupo">
					<legend><?php esc_html_e( 'Si quieres, cuéntanos algo más', 'decolores' ); ?></legend>
					<p class="di-campo">
						<label for="di-origen"><?php esc_html_e( '¿Cómo nos has conocido?', 'decolores' ); ?></label>
						<select id="di-origen" name="origen">
							<option value=""><?php esc_html_e( 'Prefiero no decirlo', 'decolores' ); ?></option>
							<?php foreach ( $o['origen'] as $clave => $texto ) : ?>
								<option value="<?php echo esc_attr( $clave ); ?>" <?php selected( (string) ( $v['origen'] ?? '' ), $clave ); ?>><?php echo esc_html( $texto ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
					<p class="di-campo">
						<label for="di-comentario"><?php esc_html_e( 'Tu pregunta o comentario', 'decolores' ); ?></label>
						<textarea id="di-comentario" name="comentario" rows="3" maxlength="<?php echo esc_attr( (string) $datos['maximo'] ); ?>"><?php echo esc_textarea( (string) ( $v['comentario'] ?? '' ) ); ?></textarea>
						<span class="di-ayuda"><?php esc_html_e( 'No hace falta que nos cuentes nada personal: lo hablamos por teléfono.', 'decolores' ); ?></span>
					</p>
				</fieldset>

				<div class="di-privacidad">
					<p class="di-privacidad__titulo"><?php esc_html_e( 'Protección de datos', 'decolores' ); ?></p>
					<dl>
						<?php foreach ( $datos['informacion'] as $linea ) : ?>
							<dt><?php echo esc_html( $linea[0] ); ?></dt>
							<dd><?php echo esc_html( $linea[1] ); ?></dd>
						<?php endforeach; ?>
					</dl>
					<?php if ( $datos['politica'] ) : ?>
						<p><a href="<?php echo esc_url( $datos['politica'] ); ?>"><?php esc_html_e( 'Política de privacidad completa', 'decolores' ); ?></a></p>
					<?php endif; ?>
				</div>

				<p class="di-consentimiento">
					<label>
						<input type="checkbox" name="acepto" value="1" required <?php checked( '1', (string) ( $v['acepto'] ?? '' ) ); ?>>
						<span><?php echo esc_html( $datos['consentimiento'] ); ?></span>
					</label>
				</p>

				<p class="di-enviar"><button type="submit"><?php esc_html_e( 'Enviar mi inscripción', 'decolores' ); ?></button></p>
			</form>

			<?php if ( ! $datos['fijo'] ) : ?>
			<aside class="di-lateral">
				<p class="di-lateral__titulo"><?php esc_html_e( '¿Prefieres hablar ya?', 'decolores' ); ?></p>
				<div class="di-lateral__canales"><?php echo $datos['canales']; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en Canales::html(). ?></div>
				<ul class="di-pasos">
					<li><?php esc_html_e( 'Te llamamos y te contamos cómo es.', 'decolores' ); ?></li>
					<li><?php esc_html_e( 'Resolvemos tus dudas, sin compromiso.', 'decolores' ); ?></li>
					<li><?php esc_html_e( 'Si quieres, confirmamos tu plaza.', 'decolores' ); ?></li>
				</ul>
			</aside>
			<?php endif; ?>
		</div>
		<?php if ( $datos['fijo'] ) : ?>
		</details>
			<?php if ( '' !== trim( wp_strip_all_tags( $datos['canales'] ) ) ) : ?>
			<div class="di-canales-cerca">
				<p class="di-canales-cerca__titulo"><?php esc_html_e( '¿Prefieres hablar ya?', 'decolores' ); ?></p>
				<div class="di-canales-cerca__lista"><?php echo $datos['canales']; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en Canales::html(). ?></div>
			</div>
			<?php endif; ?>
		<?php endif; ?>
		<?php endif; ?>
	<?php endif; ?>
</section>
