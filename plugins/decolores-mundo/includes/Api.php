<?php
/**
 * Envío de una palanca desde el globo (REST: POST /decolores-mundo/v1/palanca).
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Ruta pública: no hay sesión. La protegen la ficha firmada, el campo trampa, la lista cerrada de Cursillos,
 * orígenes y mensajes, y un máximo de envíos por hora y conexión.
 */
final class Api {

	private const ENVIOS_POR_HORA = 20;

	public static function registrar(): void {
		add_action( 'rest_api_init', array( self::class, 'rutas' ) );
	}

	public static function clave(): string {
		return wp_salt( 'nonce' ) . 'decolores-mundo';
	}

	public static function rutas(): void {
		register_rest_route(
			'decolores-mundo/v1',
			'/palanca',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'recibir' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'clave'   => array( 'type' => 'string', 'required' => true ),
					'origen'  => array( 'type' => 'string', 'required' => true ),
					'mensaje' => array( 'type' => 'string', 'required' => true ),
					'ficha'   => array( 'type' => 'string', 'required' => true ),
					'web'     => array( 'type' => 'string', 'default' => '' ),
				),
			)
		);
	}

	/**
	 * @param \WP_REST_Request $peticion Petición.
	 */
	public static function recibir( $peticion ) {
		$error = static fn( string $texto, int $estado = 400 ) => new \WP_REST_Response( array( 'ok' => false, 'error' => $texto ), $estado );

		if ( '' !== (string) $peticion['web'] || ! Reglas::ficha_valida( (string) $peticion['ficha'], self::clave(), time() ) ) {
			return $error( __( 'No se ha podido enviar la palanca. Recarga la página y vuelve a intentarlo.', 'decolores' ) );
		}
		if ( ! self::dentro_del_limite() ) {
			return $error( __( 'Se han enviado muchas palancas desde esta conexión. Espera una hora y vuelve a intentarlo.', 'decolores' ), 429 );
		}

		$fuente   = Datos::leer();
		$hoy      = current_datetime()->format( 'Y-m-d' );
		$cursillo = null;
		foreach ( Datos::cursillos( $fuente['json'], $hoy, $fuente['propia'] ) as $c ) {
			if ( $c['clave'] === (string) $peticion['clave'] ) {
				$cursillo = $c;
				break;
			}
		}
		if ( ! $cursillo || ! $cursillo['abierto'] ) {
			return $error( __( 'Este Cursillo no recibe palancas desde esta web.', 'decolores' ) );
		}

		$origen   = Reglas::origen( sanitize_text_field( (string) $peticion['origen'] ) );
		$mensajes = Palancas::mensajes();
		$indice   = Reglas::mensaje( sanitize_text_field( (string) $peticion['mensaje'] ), $mensajes );
		if ( null === $origen || null === $indice ) {
			return $error( __( 'Elige desde dónde rezas y tu mensaje.', 'decolores' ) );
		}

		if ( ! Palancas::guardar( $cursillo, $origen, $mensajes[ $indice ] ) ) {
			return $error( __( 'No se ha podido guardar la palanca. Vuelve a intentarlo dentro de un rato.', 'decolores' ), 500 );
		}
		return new \WP_REST_Response( array( 'ok' => true, 'resumen' => Bloque::resumen_publico() ), 200 );
	}

	/**
	 * La dirección IP no se guarda: solo una huella cifrada que caduca en una hora.
	 */
	private static function dentro_del_limite(): bool {
		$ip    = sanitize_text_field( wp_unslash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
		$clave = 'decolores_mundo_' . substr( hash_hmac( 'sha256', $ip, self::clave() ), 0, 24 );
		$n     = (int) get_transient( $clave );
		if ( $n >= self::ENVIOS_POR_HORA ) {
			return false;
		}
		set_transient( $clave, $n + 1, HOUR_IN_SECONDS );
		return true;
	}
}
