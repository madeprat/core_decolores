<?php
/**
 * Eventos → Palancas del mundo: mensajes de la lista, plazo de borrado y palancas de cada Cursillo.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Solo administradores (manage_options).
 */
final class Panel {

	public const PAGINA     = 'decolores-mundo';
	private const CAPACIDAD = 'manage_options';

	public static function registrar(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ), 31 );
		add_action( 'admin_post_decolores_mundo_guardar', array( self::class, 'guardar' ) );
		add_action( 'admin_post_decolores_mundo_pagina', array( self::class, 'pagina' ) );
	}

	public static function pagina(): void {
		if ( ! current_user_can( self::CAPACIDAD ) || ! current_user_can( 'publish_pages' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( 'decolores_mundo_pagina' );
		set_transient( 'decolores_mundo_pagina_' . get_current_user_id(), Pagina::hacer(), MINUTE_IN_SECONDS * 5 );
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGINA ), admin_url( 'edit.php?post_type=tribe_events' ) ) );
		exit;
	}

	public static function menu(): void {
		add_submenu_page(
			'edit.php?post_type=tribe_events',
			__( 'Palancas del mundo', 'decolores' ),
			__( 'Palancas del mundo', 'decolores' ),
			self::CAPACIDAD,
			self::PAGINA,
			array( self::class, 'pantalla' )
		);
	}

	public static function guardar(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( 'decolores_mundo_guardar' );
		$mensajes    = Reglas::mensajes( sanitize_textarea_field( wp_unslash( (string) ( $_POST['mensajes'] ?? '' ) ) ) );
		$coordenadas = trim( sanitize_text_field( wp_unslash( (string) ( $_POST['coordenadas'] ?? '' ) ) ) );
		$punto       = Reglas::coordenadas( $coordenadas );
		update_option(
			Palancas::OPCION,
			array(
				'mensajes'    => implode( "\n", $mensajes ),
				'dias'        => max( 1, min( 365, absint( $_POST['dias'] ?? 30 ) ) ),
				'nombre'      => mb_substr( sanitize_text_field( wp_unslash( (string) ( $_POST['nombre'] ?? '' ) ) ), 0, 80 ),
				'coordenadas' => $punto ? $punto[0] . ', ' . $punto[1] : '',
			),
			false
		);
		$aviso = '' !== $coordenadas && ! $punto ? 'coordenadas' : 'guardado';
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGINA, 'aviso' => $aviso ), admin_url( 'edit.php?post_type=tribe_events' ) ) );
		exit;
	}

	public static function pantalla(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			return;
		}
		$ajustes = Palancas::ajustes();
		$todas   = Palancas::todas();
		$nombres = array();
		foreach ( Datos::todos( current_datetime()->format( 'Y-m-d' ), '1970-01-01' ) as $c ) {
			$nombres[ $c['clave'] ] = ( null === $c['numero'] ? __( 'Cursillo', 'decolores' ) : sprintf( /* translators: %d: número */ __( 'Cursillo nº %d', 'decolores' ), $c['numero'] ) ) . ' · ' . $c['diocesis'];
		}
		$por_cursillo = array();
		foreach ( $todas as $p ) {
			$por_cursillo[ $p['clave'] ][] = $p;
		}
		$lugar = static function ( string $origen ): string {
			if ( str_starts_with( $origen, 'd:' ) ) {
				return Lugares::lista_diocesis()[ substr( $origen, 2 ) ] ?? $origen;
			}
			return substr( $origen, 2 );
		};
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Palancas del mundo', 'decolores' ); ?></h1>
			<?php $aviso = isset( $_GET['aviso'] ) ? sanitize_key( wp_unslash( $_GET['aviso'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<?php if ( 'guardado' === $aviso ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cambios guardados.', 'decolores' ); ?></p></div>
			<?php elseif ( 'coordenadas' === $aviso ) : ?>
				<div class="notice notice-warning is-dismissible"><p><?php esc_html_e( 'Cambios guardados, pero las coordenadas no eran válidas y se han dejado vacías. Cópialas de nuevo desde Google Maps: dos números separados por una coma.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<?php self::resultado_pagina( 'decolores_mundo_pagina_' ); ?>
			<p><?php esc_html_e( 'Palancas enviadas desde el globo «El mundo está de Cursillo» o desde una aplicación móvil para los Cursillos de la diócesis. Se pueden enviar desde 30 días antes de cada Cursillo hasta su último día. No llevan nombre ni correo: solo el lugar desde el que se reza y un mensaje de la lista.', 'decolores' ); ?></p>

			<?php if ( ! $por_cursillo ) : ?>
				<p><em><?php esc_html_e( 'Todavía no ha llegado ninguna palanca.', 'decolores' ); ?></em></p>
			<?php endif; ?>
			<?php foreach ( $por_cursillo as $clave => $lista ) : ?>
				<h2><?php echo esc_html( $nombres[ $clave ] ?? $clave ); ?> — <?php echo esc_html( sprintf( /* translators: %d: número de palancas */ _n( '%d palanca', '%d palancas', count( $lista ), 'decolores' ), count( $lista ) ) ); ?></h2>
				<table class="widefat striped" style="max-width:900px">
					<thead><tr><th><?php esc_html_e( 'Fecha', 'decolores' ); ?></th><th><?php esc_html_e( 'Desde', 'decolores' ); ?></th><th><?php esc_html_e( 'Mensaje', 'decolores' ); ?></th></tr></thead>
					<tbody>
						<?php foreach ( $lista as $p ) : ?>
							<tr>
								<td><?php echo esc_html( wp_date( get_option( 'date_format' ), strtotime( $p['fecha'] ) ) ); ?></td>
								<td><?php echo esc_html( $lugar( $p['origen'] ) ); ?></td>
								<td><?php echo esc_html( $p['mensaje'] ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endforeach; ?>

			<?php Pagina::recuadro( 'decolores_mundo_pagina' ); ?>

			<h2><?php esc_html_e( 'Ajustes', 'decolores' ); ?></h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="decolores_mundo_guardar">
				<?php wp_nonce_field( 'decolores_mundo_guardar' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="dm-mensajes"><?php esc_html_e( 'Mensajes que se pueden elegir', 'decolores' ); ?></label></th>
						<td>
							<textarea id="dm-mensajes" name="mensajes" rows="8" class="large-text"><?php echo esc_textarea( $ajustes['mensajes'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Uno por línea, como mucho 12. Quien envía una palanca elige uno: no puede escribir texto libre. Sus traducciones, en Idiomas → Traducciones, grupo «De Colores».', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="dm-nombre"><?php esc_html_e( 'Nombre de la diócesis', 'decolores' ); ?></label></th>
						<td>
							<input id="dm-nombre" type="text" class="regular-text" name="nombre" maxlength="80" value="<?php echo esc_attr( $ajustes['nombre'] ); ?>">
							<p class="description"><?php esc_html_e( 'Cómo se llama esta diócesis en el globo. Vacío: el nombre que da el servicio nacional o, si la diócesis no está en él, el nombre de la web.', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="dm-coordenadas"><?php esc_html_e( 'Lugar en el globo', 'decolores' ); ?></label></th>
						<td>
							<input id="dm-coordenadas" type="text" class="regular-text" name="coordenadas" placeholder="15.7300, -88.5900" value="<?php echo esc_attr( $ajustes['coordenadas'] ); ?>">
							<p class="description"><?php esc_html_e( 'Solo hace falta si la diócesis no es de España. En Google Maps, pulsa con el botón derecho sobre la ciudad de la diócesis y haz clic en los dos números que aparecen arriba: se copian. Pégalos aquí.', 'decolores' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="dm-dias"><?php esc_html_e( 'Borrar las palancas', 'decolores' ); ?></label></th>
						<td><input id="dm-dias" type="number" min="1" max="365" class="small-text" name="dias" value="<?php echo esc_attr( (string) $ajustes['dias'] ); ?>"> <?php esc_html_e( 'días después de terminar cada Cursillo.', 'decolores' ); ?></td>
					</tr>
				</table>
				<?php submit_button( __( 'Guardar', 'decolores' ) ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Lo que se ha hecho al crear la página, una vez.
	 */
	private static function resultado_pagina( string $prefijo ): void {
		$lineas = get_transient( $prefijo . get_current_user_id() );
		if ( ! is_array( $lineas ) ) {
			return;
		}
		delete_transient( $prefijo . get_current_user_id() );
		echo '<div class="notice notice-success is-dismissible"><p>' . implode( '<br>', array_map( 'esc_html', $lineas ) ) . '</p></div>';
	}
}
