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
		$mensajes = Reglas::mensajes( sanitize_textarea_field( wp_unslash( (string) ( $_POST['mensajes'] ?? '' ) ) ) );
		update_option(
			Palancas::OPCION,
			array(
				'mensajes' => implode( "\n", $mensajes ),
				'dias'     => max( 1, min( 365, absint( $_POST['dias'] ?? 30 ) ) ),
			),
			false
		);
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGINA, 'aviso' => 'guardado' ), admin_url( 'edit.php?post_type=tribe_events' ) ) );
		exit;
	}

	public static function pantalla(): void {
		if ( ! current_user_can( self::CAPACIDAD ) ) {
			return;
		}
		$ajustes = Palancas::ajustes();
		$todas   = Palancas::todas();
		$fuente  = Datos::leer();
		$nombres = array();
		foreach ( Datos::cursillos( $fuente['json'], '1970-01-01', $fuente['propia'] ) as $c ) {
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
			<?php if ( isset( $_GET['aviso'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Cambios guardados.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Palancas enviadas desde el globo «El mundo está de Cursillo» para los Cursillos de la diócesis. Se pueden enviar desde 30 días antes de cada Cursillo hasta su último día. No llevan nombre ni correo: solo el lugar desde el que se reza y un mensaje de la lista.', 'decolores' ); ?></p>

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
						<th scope="row"><label for="dm-dias"><?php esc_html_e( 'Borrar las palancas', 'decolores' ); ?></label></th>
						<td><input id="dm-dias" type="number" min="1" max="365" class="small-text" name="dias" value="<?php echo esc_attr( (string) $ajustes['dias'] ); ?>"> <?php esc_html_e( 'días después de terminar cada Cursillo.', 'decolores' ); ?></td>
					</tr>
				</table>
				<?php submit_button( __( 'Guardar', 'decolores' ) ); ?>
			</form>
		</div>
		<?php
	}
}
