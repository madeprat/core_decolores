<?php
/**
 * Formulario de cartas de palanca. Un tema puede sustituirla con decolores/cartas-palanca.php.
 *
 * @package DeColores\Palancas
 * @var array<string,mixed> $datos
 */

defined( 'ABSPATH' ) || exit;

$v = $datos['valores'];
?>
<section class="decolores-cartas" id="decolores-cartas">
	<h2 class="de-cartas__titulo"><?php esc_html_e( 'Cartas de palanca', 'decolores' ); ?></h2>
	<p class="de-cartas__intro"><?php esc_html_e( 'Escribe una carta a quienes viven un Cursillo de nuestra diócesis: a un participante por su número, nunca por su nombre, o a todos. La recibirán impresa durante el Cursillo.', 'decolores' ); ?></p>
	<?php if ( $datos['enviada'] ) : ?>
		<p class="de-cartas__aviso is-ok" role="status"><?php esc_html_e( 'Tu carta ha llegado. La Intendencia la imprimirá y la entregará durante el Cursillo. ¡De Colores!', 'decolores' ); ?></p>
	<?php endif; ?>

	<?php if ( ! $datos['cursillos'] ) : ?>
		<p class="de-cartas__vacio"><?php esc_html_e( 'Las cartas se abren unos días antes de cada Cursillo de nuestra diócesis. Ahora mismo no hay ninguno abierto: vuelve a esta página cuando se acerque el próximo.', 'decolores' ); ?></p>
	<?php else : ?>
		<?php if ( $datos['error'] ) : ?>
			<p class="de-cartas__aviso is-error" role="alert"><?php echo esc_html( $datos['error'] ); ?></p>
		<?php endif; ?>
		<form class="de-cartas__formulario" method="post" action="#decolores-cartas">
			<input type="hidden" name="decolores_carta" value="1">
			<input type="hidden" name="ficha" value="<?php echo esc_attr( $datos['ficha'] ); ?>">
			<p class="de-cartas__trampa" aria-hidden="true">
				<label><?php esc_html_e( 'Deja este campo vacío', 'decolores' ); ?> <input type="text" name="web" value="" tabindex="-1" autocomplete="off"></label>
			</p>

			<p class="de-cartas__campo">
				<label for="de-cartas-cursillo"><?php esc_html_e( 'Cursillo', 'decolores' ); ?></label>
				<select id="de-cartas-cursillo" name="cursillo" required>
					<?php foreach ( $datos['cursillos'] as $c ) : ?>
						<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" data-participantes="<?php echo esc_attr( (string) $c['participantes'] ); ?>" <?php selected( (string) ( $v['cursillo'] ?? '' ), (string) $c['id'] ); ?>><?php echo esc_html( $c['titulo'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>

			<p class="de-cartas__campo">
				<label for="de-cartas-codigo"><?php esc_html_e( 'Código del Cursillo', 'decolores' ); ?></label>
				<input id="de-cartas-codigo" name="codigo" type="text" required autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="12" value="<?php echo esc_attr( $v['codigo'] ?? '' ); ?>">
				<span class="de-cartas__ayuda"><?php esc_html_e( 'Lo da a conocer el Secretariado en la Ultreya, junto con la lista de números.', 'decolores' ); ?></span>
			</p>

			<p class="de-cartas__campo">
				<label for="de-cartas-destino"><?php esc_html_e( 'Para', 'decolores' ); ?></label>
				<?php $maximo = max( array_column( $datos['cursillos'], 'participantes' ) ); ?>
				<select id="de-cartas-destino" name="destino" required>
					<option value="0" <?php selected( (string) ( $v['destino'] ?? '0' ), '0' ); ?>><?php esc_html_e( 'Todos los participantes', 'decolores' ); ?></option>
					<?php for ( $n = 1; $n <= $maximo; $n++ ) : ?>
						<option value="<?php echo esc_attr( (string) $n ); ?>" <?php selected( (string) ( $v['destino'] ?? '' ), (string) $n ); ?>>
							<?php
							/* translators: %d: número del participante */
							echo esc_html( sprintf( __( 'Participante nº %d', 'decolores' ), $n ) );
							?>
						</option>
					<?php endfor; ?>
				</select>
				<span class="de-cartas__ayuda"><?php esc_html_e( 'Cada participante tiene un número. Aquí nunca aparece su nombre.', 'decolores' ); ?></span>
			</p>

			<p class="de-cartas__campo">
				<label for="de-cartas-carta"><?php esc_html_e( 'Tu carta', 'decolores' ); ?></label>
				<textarea id="de-cartas-carta" name="carta" rows="9" required maxlength="<?php echo esc_attr( (string) $datos['maximo'] ); ?>"><?php echo esc_textarea( $v['carta'] ?? '' ); ?></textarea>
				<span class="de-cartas__ayuda"><?php esc_html_e( 'Fírmala al final como quieras: con tu nombre, tus iniciales o «Un hermano en Cristo».', 'decolores' ); ?></span>
			</p>

			<p class="de-cartas__privacidad">
				<?php
				/* translators: %d: días */
				echo esc_html( sprintf( __( 'Solo guardamos el texto de la carta y el número al que va. No guardamos tu nombre, tu correo ni tu dirección IP. La leen únicamente quienes la imprimen, y se borra %d días después del Cursillo.', 'decolores' ), $datos['dias'] ) );
				?>
			</p>

			<p><button type="submit" class="de-cartas__enviar"><?php esc_html_e( 'Enviar la carta', 'decolores' ); ?></button></p>
		</form>
		<script>
		( function () {
			var c = document.getElementById( 'de-cartas-cursillo' ), d = document.getElementById( 'de-cartas-destino' );
			if ( ! c || ! d ) { return; }
			function ajustar() {
				var n = parseInt( c.options[ c.selectedIndex ].getAttribute( 'data-participantes' ), 10 ) || 0;
				for ( var i = 1; i < d.options.length; i++ ) { d.options[ i ].hidden = d.options[ i ].disabled = parseInt( d.options[ i ].value, 10 ) > n; }
				if ( d.options[ d.selectedIndex ].disabled ) { d.value = '0'; }
			}
			c.addEventListener( 'change', ajustar );
			ajustar();
		} )();
		</script>
	<?php endif; ?>
</section>
