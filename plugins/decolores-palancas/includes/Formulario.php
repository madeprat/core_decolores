<?php
/**
 * Formulario público para escribir una carta de palanca.
 *
 * @package DeColores\Palancas
 */

namespace DeColores\Palancas;

/**
 * Bloque «Cartas de palanca» y shortcode [decolores_cartas_palanca]. El envío se recibe en la misma página:
 * si todo va bien se redirige (para no enviar dos veces al recargar); si falla, el formulario vuelve con la carta
 * escrita y el motivo.
 */
final class Formulario {

	private const ENVIOS_POR_HORA = 10;

	/** @var array{error:string, valores:array<string,string>}|null */
	private ?array $resultado = null;

	public function registrar(): void {
		add_shortcode( 'decolores_cartas_palanca', array( $this, 'pintar' ) );
		add_action( 'init', array( $this, 'bloque' ) );
		add_action( 'template_redirect', array( $this, 'recibir' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'recursos' ) );
	}

	public function bloque(): void {
		register_block_type( DECOLORES_PALANCAS_DIR . 'blocks/cartas-palanca', array( 'render_callback' => fn() => $this->pintar() ) );
	}

	public function recursos(): void {
		wp_register_style( 'decolores-palancas', DECOLORES_PALANCAS_URL . 'assets/css/palancas.css', array(), DECOLORES_PALANCAS_VERSION );
	}

	private static function clave(): string {
		return wp_salt( 'nonce' ) . 'decolores-palancas';
	}

	/**
	 * Recibe un envío del formulario.
	 */
	public function recibir(): void {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['decolores_carta'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- formulario público: la protección es la ficha firmada, el código y el límite de envíos.
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		$valores = array(
			'cursillo' => sanitize_text_field( wp_unslash( (string) ( $_POST['cursillo'] ?? '' ) ) ),
			'codigo'   => sanitize_text_field( wp_unslash( (string) ( $_POST['codigo'] ?? '' ) ) ),
			'destino'  => sanitize_text_field( wp_unslash( (string) ( $_POST['destino'] ?? '' ) ) ),
			'carta'    => sanitize_textarea_field( wp_unslash( (string) ( $_POST['carta'] ?? '' ) ) ),
		);
		$trampa  = (string) ( $_POST['web'] ?? '' );
		$ficha   = sanitize_text_field( wp_unslash( (string) ( $_POST['ficha'] ?? '' ) ) );
		// phpcs:enable

		$error = $this->comprobar( $valores, $trampa, $ficha );
		if ( '' === $error ) {
			$cursillo = (int) $valores['cursillo'];
			$destino  = (int) Reglas::destino( $valores['destino'], Cartas::participantes( $cursillo ) );
			if ( Cartas::guardar( $cursillo, $destino, (string) Reglas::carta( $valores['carta'] ) ) ) {
				$pagina = (int) get_queried_object_id();
				$aqui   = $pagina ? (string) get_permalink( $pagina ) : home_url( '/' );
				wp_safe_redirect( add_query_arg( 'carta', 'enviada', remove_query_arg( 'carta', $aqui ) ) . '#decolores-cartas' );
				exit;
			}
			$error = __( 'No se ha podido guardar la carta. Vuelve a intentarlo dentro de un rato.', 'decolores' );
		}
		$this->resultado = array( 'error' => $error, 'valores' => $valores );
	}

	/**
	 * Motivo por el que no se acepta el envío, o '' si se acepta.
	 *
	 * @param array<string,string> $v Valores enviados.
	 */
	private function comprobar( array $v, string $trampa, string $ficha ): string {
		$generico = __( 'No se ha podido enviar la carta. Recarga la página y vuelve a intentarlo.', 'decolores' );
		if ( '' !== $trampa || ! Reglas::ficha_valida( $ficha, self::clave(), time() ) ) {
			return $generico;
		}
		if ( ! $this->dentro_del_limite() ) {
			return __( 'Se han enviado muchas cartas desde esta conexión. Espera una hora y vuelve a intentarlo.', 'decolores' );
		}
		$cursillo = (int) $v['cursillo'];
		if ( ! $cursillo || ! Cartas::es_cursillo( $cursillo ) || ! Cartas::abiertas( $cursillo ) ) {
			return __( 'Las cartas para ese Cursillo no están abiertas.', 'decolores' );
		}
		if ( ! Reglas::codigo_valido( $v['codigo'], (string) get_post_meta( $cursillo, Cartas::META_CODIGO, true ) ) ) {
			return __( 'El código del Cursillo no es correcto. Lo da a conocer el Secretariado junto con la lista de números.', 'decolores' );
		}
		if ( null === Reglas::destino( $v['destino'], Cartas::participantes( $cursillo ) ) ) {
			return __( 'Elige para quién es la carta.', 'decolores' );
		}
		if ( null === Reglas::carta( $v['carta'] ) ) {
			/* translators: %d: número máximo de caracteres */
			return sprintf( __( 'Escribe la carta (como mucho %d caracteres).', 'decolores' ), Reglas::MAX_CARTA );
		}
		return '';
	}

	/**
	 * Límite de envíos por conexión. La dirección IP no se guarda: solo una huella cifrada que caduca en una hora.
	 */
	private function dentro_del_limite(): bool {
		$ip    = sanitize_text_field( wp_unslash( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ) );
		$clave = 'decolores_palancas_' . substr( hash_hmac( 'sha256', $ip, self::clave() ), 0, 24 );
		$n     = (int) get_transient( $clave );
		if ( $n >= self::ENVIOS_POR_HORA ) {
			return false;
		}
		set_transient( $clave, $n + 1, HOUR_IN_SECONDS );
		return true;
	}

	/**
	 * Pinta el formulario.
	 */
	public function pintar(): string {
		wp_enqueue_style( 'decolores-palancas' );
		$abiertos = array_values( array_filter( Cartas::cursillos(), static fn( \WP_Post $c ): bool => Cartas::abiertas( $c->ID ) ) );
		$datos    = array(
			'cursillos' => array_map(
				static fn( \WP_Post $c ): array => array(
					'id'            => $c->ID,
					'titulo'        => get_the_title( $c ),
					'participantes' => Cartas::participantes( $c->ID ),
				),
				$abiertos
			),
			'enviada'   => isset( $_GET['carta'] ) && 'enviada' === $_GET['carta'], // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			'error'     => $this->resultado['error'] ?? '',
			'valores'   => $this->resultado['valores'] ?? array(),
			'ficha'     => Reglas::ficha( time(), self::clave() ),
			'dias'      => Cartas::dias(),
			'maximo'    => Reglas::MAX_CARTA,
		);
		$archivo  = locate_template( 'decolores/cartas-palanca.php' );
		$archivo  = $archivo ? $archivo : DECOLORES_PALANCAS_DIR . 'templates/cartas-palanca.php';
		ob_start();
		( static function ( string $archivo, array $datos ): void {
			include $archivo;
		} )( $archivo, $datos );
		return (string) ob_get_clean();
	}
}
