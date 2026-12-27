<?php
/**
 * Lo que necesita una aplicación móvil para entregar una palanca aquí (REST: GET /decolores-mundo/v1/app).
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * La aplicación lee los Cursillos del servicio nacional, encuentra la web de la diócesis y pregunta aquí. Si esta ruta
 * no existe, la web no tiene el plugin y la palanca va por correo. Si existe, la entrega con POST /palanca, igual que
 * el globo. Solo da datos que ya son públicos en la página «Palancas».
 */
final class App {

	/** Versión del formato de la respuesta: solo sube si deja de ser compatible con las aplicaciones publicadas. */
	public const FORMATO = 1;

	public static function ruta(): void {
		register_rest_route(
			'decolores-mundo/v1',
			'/app',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'responder' ),
				'permission_callback' => '__return_true',
				'args'                => array(
					'idioma' => array( 'type' => 'string', 'default' => '' ),
				),
			)
		);
	}

	/**
	 * @param \WP_REST_Request $peticion Petición.
	 */
	public static function responder( $peticion ): \WP_REST_Response {
		$idioma    = sanitize_key( (string) $peticion['idioma'] );
		$respuesta = new \WP_REST_Response(
			array(
				'formato'   => self::FORMATO,
				'ficha'     => Reglas::ficha( time(), Api::clave() ),
				'cursillos' => self::cursillos( Datos::todos( current_datetime()->format( 'Y-m-d' ) ), self::pagina( $idioma ) ),
				'mensajes'  => array_map( static fn( string $m ): string => self::traducir( $m, $idioma ), Palancas::mensajes() ),
				'diocesis'  => Lugares::lista_diocesis(),
				'paises'    => array_keys( Lugares::PAISES ),
			),
			200
		);
		// La ficha caduca: que ninguna caché guarde la respuesta.
		$respuesta->header( 'Cache-Control', 'no-store, max-age=0' );
		return $respuesta;
	}

	/**
	 * Cursillos de la diócesis que reciben palancas hoy, con el enlace que los abre en el globo. Sin WordPress.
	 *
	 * @param array<int, array<string, mixed>> $todos  Lista de Datos::todos().
	 * @param string                           $pagina Dirección de la página «Palancas», o ''.
	 * @return array<int, array{clave:string, numero:?int, tipo:string, inicio:string, fin:string, enlace:string}>
	 */
	public static function cursillos( array $todos, string $pagina ): array {
		$lista = array();
		foreach ( $todos as $c ) {
			if ( ! $c['propio'] || ! $c['abierto'] ) {
				continue;
			}
			$lista[] = array(
				'clave'  => (string) $c['clave'],
				'numero' => $c['numero'],
				'tipo'   => (string) $c['tipo'],
				'inicio' => (string) $c['inicio'],
				'fin'    => (string) $c['fin'],
				'enlace' => '' === $pagina ? '' : $pagina . ( str_contains( $pagina, '?' ) ? '&' : '?' ) . 'cursillo=' . rawurlencode( (string) $c['clave'] ),
			);
		}
		return $lista;
	}

	/**
	 * Dirección de la página «Palancas» en el idioma pedido (o en el principal), si está publicada y tiene el globo.
	 */
	private static function pagina( string $idioma ): string {
		$id = Pagina::id();
		if ( $id && '' !== $idioma && function_exists( 'pll_get_post' ) ) {
			$traducida = (int) pll_get_post( $id, $idioma );
			$id        = $traducida && 'publish' === get_post_status( $traducida ) ? $traducida : $id;
		}
		if ( ! $id || 'publish' !== get_post_status( $id ) || ! has_block( 'decolores/mundo-de-cursillo', (string) get_post_field( 'post_content', $id ) ) ) {
			return '';
		}
		return (string) get_permalink( $id );
	}

	private static function traducir( string $mensaje, string $idioma ): string {
		return '' !== $idioma && function_exists( 'pll_translate_string' ) ? (string) pll_translate_string( $mensaje, $idioma ) : $mensaje;
	}
}
