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
		self::cargar_traducciones();
		// Con Polylang, el idioma de la página se conoce después: se recargan en ese idioma.
		add_action( 'pll_language_defined', array( self::class, 'recargar_traducciones' ), 5 );
		// El tema De Colores comparte el dominio «decolores» y WordPress solo recuerda una carpeta por dominio:
		// cada vez que se cargan las traducciones del tema (también cuando Polylang las recarga), se cargan las del plugin.
		add_action( 'load_textdomain', array( self::class, 'acompanar_traducciones' ), 10, 2 );

		if ( ! self::tec_activo() ) {
			add_action( 'admin_notices', array( self::class, 'aviso_sin_tec' ) );
			return;
		}

		$ajustes = new Ajustes();

		add_action( 'admin_init', array( $ajustes, 'registrar' ) );
		add_action( 'init', array( $ajustes, 'registrar_cadenas' ) );
		add_action( 'admin_menu', array( $ajustes, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( $ajustes, 'recursos' ) );
		add_action( 'admin_post_' . self::ACCION_SYNC, array( self::class, 'sincronizar_desde_panel' ) );
		add_action( Cron::HOOK, array( self::class, 'sincronizar_programado' ) );

		add_action( 'add_meta_boxes_' . AlmacenTec::POST_TYPE, array( self::class, 'recuadro_datos' ) );

		( new Presentacion( $ajustes ) )->registrar();
		( new Calendario( $ajustes ) )->registrar();
		( new Importador( $ajustes ) )->registrar();
		( new KitRedes( $ajustes ) )->registrar();
	}

	/**
	 * The Events Calendar registra su tipo de contenido en `init`, después de este arranque,
	 * así que se comprueba por su clase principal o su API.
	 */
	/**
	 * Recuadro de solo lectura con los datos que vienen del servicio nacional.
	 */
	public static function recuadro_datos( \WP_Post $post ): void {
		if ( AlmacenTec::ORIGEN_MCC !== get_post_meta( $post->ID, AlmacenTec::META_ORIGEN, true ) ) {
			return;
		}
		add_meta_box( 'decolores-datos-servicio', __( 'Datos del servicio nacional', 'decolores' ), array( self::class, 'pintar_recuadro_datos' ), null, 'side', 'high' );
	}

	public static function pintar_recuadro_datos( \WP_Post $post ): void {
		$m      = fn( string $k ): string => (string) get_post_meta( $post->ID, $k, true );
		$ultima = (int) get_option( self::OPCION_ULTIMA_SYNC, 0 );
		$filas  = array(
			__( 'Número', 'decolores' )  => '' !== $m( AlmacenTec::META_NUMERO ) ? $m( AlmacenTec::META_NUMERO ) : '—',
			__( 'Tipo', 'decolores' )    => '' !== $m( AlmacenTec::META_TIPO ) ? $m( AlmacenTec::META_TIPO ) : '—',
			__( 'Fechas', 'decolores' )  => Fechas::intervalo( substr( $m( '_EventStartDate' ), 0, 10 ), substr( $m( '_EventEndDate' ), 0, 10 ) ),
			__( 'Anulado', 'decolores' ) => '1' === $m( AlmacenTec::META_ANULADO ) ? __( 'Sí', 'decolores' ) : __( 'No', 'decolores' ),
			__( 'Correo de palancas', 'decolores' ) => '' !== $m( AlmacenTec::META_EMAIL ) ? $m( AlmacenTec::META_EMAIL ) : '—',
		);
		echo '<table class="widefat striped" style="border:0"><tbody>';
		foreach ( $filas as $etiqueta => $valor ) {
			echo '<tr><th style="width:45%">' . esc_html( $etiqueta ) . '</th><td>' . esc_html( $valor ) . '</td></tr>';
		}
		echo '</tbody></table>';
		if ( $ultima ) {
			/* translators: %s: fecha y hora */
			echo '<p class="description">' . esc_html( sprintf( __( 'Última sincronización: %s.', 'decolores' ), wp_date( 'j/m/Y H:i', $ultima ) ) ) . '</p>';
		}
		echo '<p class="description">' . esc_html__( 'Estos datos llegan del servicio nacional y se corrigen allí. Si se cambian aquí, la próxima sincronización los volverá a poner como estén en el servicio. La casa, el organizador, la imagen y el texto del evento sí se gestionan aquí.', 'decolores' ) . '</p>';
	}

	public static function cargar_traducciones(): void {
		load_plugin_textdomain( 'decolores', false, dirname( plugin_basename( DECOLORES_ACTIVIDADES_FILE ) ) . '/languages' );
	}

	/**
	 * Vuelve a cargar las traducciones en el idioma que ha fijado Polylang. El tema De Colores, que comparte
	 * el dominio «decolores», recarga las suyas después (prioridad 10).
	 */
	public static function acompanar_traducciones( string $dominio, string $archivo ): void {
		static $cargando = false;
		if ( 'decolores' !== $dominio || $cargando ) {
			return;
		}
		$locale = preg_replace( '/^decolores-/', '', basename( $archivo, '.mo' ) );
		$propio = dirname( DECOLORES_ACTIVIDADES_FILE ) . '/languages/decolores-' . $locale . '.mo';
		if ( wp_normalize_path( $archivo ) === wp_normalize_path( $propio ) || ! is_readable( $propio ) ) {
			return;
		}
		$cargando = true;
		load_textdomain( 'decolores', $propio, $locale );
		$cargando = false;
	}

	public static function recargar_traducciones(): void {
		unload_textdomain( 'decolores', true );
		self::cargar_traducciones();
	}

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
		$inicio = microtime( true );
		if ( function_exists( 'set_time_limit' ) ) {
			@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- algunos hostings no lo permiten.
		}

		try {
			$ajustes   = new Ajustes();
			$cliente   = new ClienteServicio( $ajustes, new Parser() );
			$cursillos = $cliente->cursillos();

			$almacen   = new AlmacenTec( $ajustes );
			$hoy       = current_datetime();
			$resultado = ( new Sincronizador( $almacen ) )->sincronizar( $cursillos, $hoy->format( 'Y-m-d' ) );

			// Completar organizador, casa, imagen y extracto en los Cursillos futuros que no los tengan.
			$completador = new Completador( $ajustes );
			$completados = 0;
			foreach ( $almacen->sincronizados_entre( $hoy->format( 'Y-m-d' ), $hoy->modify( '+3 years' )->format( 'Y-m-d' ) ) as $id ) {
				if ( $completador->completar( $id ) ) {
					++$completados;
				}
			}

			// La misma respuesta trae los Cursillos de toda España: se guarda para la página de otras diócesis.
			Nacional::guardar( $cliente->ultimo_json );
			$todos = ( new Parser() )->parse( $cliente->ultimo_json, '' );
			// Las fichas de otras diócesis, solo con el tiempo que quede (como mucho 20 segundos desde el
			// principio): el hosting corta las peticiones largas y la sincronización ya está hecha.
			$completador->precargar_fichas( array_map( fn( Cursillo $c ) => $c->diocesis_id, Agenda::proximos( $todos, $hoy->format( 'Y-m-d' ) ) ), 10, $inicio + 20 );

			$avisos = $cliente->avisos();
			foreach ( $resultado['desaparecidos'] as $clave ) {
				/* translators: %s: diócesis y fecha de inicio del Cursillo */
				$avisos[] = sprintf( __( 'El Cursillo %s ya no aparece en el servicio nacional. No se ha borrado: revísalo.', 'decolores' ), $clave );
			}

			$mensaje = sprintf(
				/* translators: 1: recibidos, 2: creados, 3: actualizados, 4: sin cambios, 5: anulados, 6: en la papelera, 7: completados */
				__( 'Recibidos: %1$d. Creados: %2$d · Actualizados: %3$d · Sin cambios: %4$d · Anulados: %5$d · En la papelera, sin tocar: %6$d · Completados con organizador, casa, imagen o extracto: %7$d.', 'decolores' ),
				count( $cursillos ),
				$resultado['creados'],
				$resultado['actualizados'],
				$resultado['sin_cambios'],
				$resultado['anulados'],
				$resultado['descartados'],
				$completados
			);
			if ( $avisos ) {
				$mensaje .= "\n" . implode( "\n", $avisos );
			}

			Calendario::vaciar();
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
