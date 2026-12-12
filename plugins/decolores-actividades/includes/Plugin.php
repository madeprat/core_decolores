<?php
/**
 * Arranque del plugin y orquestación de la sincronización.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	public const ACCION_SYNC        = 'decolores_sincronizar';
	public const OPCION_ULTIMA_SYNC = 'decolores_actividades_ultima_sync';
	private const BLOQUEO           = 'decolores_actividades_sync_en_curso';

	public static function boot(): void {
		load_plugin_textdomain( 'decolores', false, dirname( plugin_basename( DECOLORES_ACTIVIDADES_FILE ) ) . '/languages' );

		if ( ! self::tec_activo() ) {
			add_action( 'admin_notices', array( self::class, 'aviso_sin_tec' ) );
			return;
		}

		$ajustes = new Ajustes();

		add_action( 'admin_init', array( $ajustes, 'registrar' ) );
		add_action( 'admin_menu', array( $ajustes, 'menu' ) );
		add_action( 'admin_post_' . self::ACCION_SYNC, array( self::class, 'sincronizar_desde_panel' ) );
		add_action( Cron::HOOK, array( self::class, 'sincronizar_programado' ) );

		( new Presentacion( $ajustes ) )->registrar();
	}

	/**
	 * The Events Calendar registra su tipo de contenido en `init`, después de este arranque,
	 * así que se comprueba por su clase principal o su API.
	 */
	public static function tec_activo(): bool {
		return class_exists( 'Tribe__Events__Main' ) || function_exists( 'tribe_events' );
	}

	public static function aviso_sin_tec(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'De Colores · Actividades necesita el plugin The Events Calendar instalado y activado.', 'decolores' ) . '</p></div>';
	}

	public static function sincronizar_programado(): void {
		if ( '1' !== ( new Ajustes() )->get( 'sincronizacion' ) ) {
			return;
		}
		self::sincronizar();
	}

	public static function sincronizar_desde_panel(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( self::ACCION_SYNC );

		$ok = self::sincronizar();

		wp_safe_redirect(
			add_query_arg(
				array(
					'post_type'      => AlmacenTec::POST_TYPE,
					'page'           => Ajustes::PAGINA,
					'decolores_sync' => $ok ? 'ok' : 'error',
				),
				admin_url( 'edit.php' )
			)
		);
		exit;
	}

	/**
	 * Lee el servicio y sincroniza. Si el servicio falla o su respuesta no es válida, no se toca ningún evento.
	 *
	 * @return bool Si terminó sin errores.
	 */
	public static function sincronizar(): bool {
		$registro = new Registro();

		if ( get_transient( self::BLOQUEO ) ) {
			$registro->anotar( 'error', __( 'Ya había una sincronización en curso. Inténtalo de nuevo en unos minutos.', 'decolores' ) );
			return false;
		}
		set_transient( self::BLOQUEO, 1, 5 * MINUTE_IN_SECONDS );

		try {
			$ajustes   = new Ajustes();
			$cliente   = new ClienteServicio( $ajustes, new Parser() );
			$cursillos = $cliente->cursillos();

			$resultado = ( new Sincronizador( new AlmacenTec( $ajustes ) ) )->sincronizar( $cursillos, current_datetime()->format( 'Y-m-d' ) );

			$avisos = $cliente->avisos();
			foreach ( $resultado['desaparecidos'] as $clave ) {
				/* translators: %s: diócesis y fecha de inicio del Cursillo */
				$avisos[] = sprintf( __( 'El Cursillo %s ya no aparece en el servicio nacional. No se ha borrado: revísalo.', 'decolores' ), $clave );
			}

			$mensaje = sprintf(
				/* translators: 1: recibidos, 2: creados, 3: actualizados, 4: sin cambios, 5: anulados, 6: en la papelera */
				__( 'Recibidos: %1$d. Creados: %2$d · Actualizados: %3$d · Sin cambios: %4$d · Anulados: %5$d · En la papelera, sin tocar: %6$d.', 'decolores' ),
				count( $cursillos ),
				$resultado['creados'],
				$resultado['actualizados'],
				$resultado['sin_cambios'],
				$resultado['anulados'],
				$resultado['descartados']
			);
			if ( $avisos ) {
				$mensaje .= "\n" . implode( "\n", $avisos );
			}

			$registro->anotar( $avisos ? 'aviso' : 'ok', $mensaje );
			update_option( self::OPCION_ULTIMA_SYNC, time(), false );
			return true;
		} catch ( \Throwable $e ) {
			$registro->anotar( 'error', $e->getMessage() );
			return false;
		} finally {
			delete_transient( self::BLOQUEO );
		}
	}
}
