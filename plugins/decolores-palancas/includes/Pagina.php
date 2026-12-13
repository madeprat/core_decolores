<?php
/**
 * Página «Palancas»: la crea o la completa con los bloques de los plugins de palancas que estén activos.
 * Mismo código en decolores-mundo y decolores-palancas: cada uno funciona solo y, si están los dos, comparten página.
 *
 * @package DeColores\Palancas
 */

namespace DeColores\Palancas;

/**
 * La página se reconoce por el metadato _decolores_pagina = palancas. Con Polylang se hace en cada idioma,
 * enlazadas como traducciones. Si la página ya existe solo se le añaden los bloques que le falten: no se toca
 * nada de lo que se haya escrito en ella.
 */
final class Pagina {

	public const META  = '_decolores_pagina';
	public const VALOR = 'palancas';

	/** Bloques de la página, por orden. */
	private const BLOQUES = array( 'decolores/mundo-de-cursillo', 'decolores/cartas-palanca' );

	/**
	 * Página en el idioma principal (o la única), o 0.
	 */
	public static function id(): int {
		$ids = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page'   => 20,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => true,
				'lang'             => '',
				'meta_key'         => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'       => self::VALOR, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		foreach ( $ids as $id ) {
			if ( self::original( (int) $id ) === (int) $id ) {
				return (int) $id;
			}
		}
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Bloques que le faltan a la página (de los plugins activos).
	 *
	 * @return string[]
	 */
	public static function faltan( int $id ): array {
		$contenido = $id ? (string) get_post_field( 'post_content', $id ) : '';
		return array_values( array_filter( self::bloques(), static fn( string $b ): bool => ! has_block( $b, $contenido ) ) );
	}

	/**
	 * Crea o completa la página en todos los idiomas.
	 *
	 * @return string[] Líneas para el aviso.
	 */
	public static function hacer(): array {
		$resultado = array();
		$original  = self::id();
		$idiomas   = self::idiomas();
		$base      = $original && function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $original ) : '';
		$base      = '' !== $base ? $base : (string) array_key_first( $idiomas );
		$enlaces   = $original && function_exists( 'pll_get_post_translations' ) ? (array) pll_get_post_translations( $original ) : array();
		if ( $original && '' !== $base ) {
			$enlaces[ $base ] = $original;
		}

		// Primero el idioma principal, para que las traducciones se enlacen a él.
		uksort( $idiomas, static fn( string $a, string $b ): int => ( $b === $base ) <=> ( $a === $base ) );
		foreach ( $idiomas as $codigo => $idioma ) {
			$id = '' === $codigo ? $original : (int) ( $enlaces[ $codigo ] ?? 0 );
			$id = $id && get_post( $id ) && 'trash' !== get_post_status( $id ) ? $id : 0;
			if ( $id ) {
				$faltan = self::faltan( $id );
				if ( $faltan ) {
					$contenido = rtrim( (string) get_post_field( 'post_content', $id ) ) . "\n\n" . self::contenido( $faltan );
					wp_update_post( array( 'ID' => $id, 'post_content' => trim( $contenido ) ) );
				}
				update_post_meta( $id, self::META, self::VALOR );
				/* translators: %s: idioma */
				$resultado[] = $faltan ? sprintf( __( 'Página «Palancas» (%s): bloques añadidos.', 'decolores' ), $idioma[0] ) : sprintf( __( 'Página «Palancas» (%s): ya tenía los bloques.', 'decolores' ), $idioma[0] );
			} else {
				$hecho = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => self::titulo( $idioma[1] ),
						'post_content' => self::contenido( self::bloques() ),
					),
					true
				);
				if ( is_wp_error( $hecho ) ) {
					/* translators: 1: idioma, 2: motivo */
					$resultado[] = sprintf( __( 'No se ha podido crear la página «Palancas» (%1$s): %2$s', 'decolores' ), $idioma[0], $hecho->get_error_message() );
					continue;
				}
				$id = (int) $hecho;
				update_post_meta( $id, self::META, self::VALOR );
				/* translators: %s: idioma */
				$resultado[] = sprintf( __( 'Página «Palancas» (%s) creada.', 'decolores' ), $idioma[0] );
			}
			if ( '' !== $codigo ) {
				pll_set_post_language( $id, $codigo );
				$enlaces[ $codigo ] = $id;
			}
		}
		if ( count( $enlaces ) > 1 && function_exists( 'pll_save_post_translations' ) ) {
			pll_save_post_translations( $enlaces );
		}
		return $resultado;
	}

	/**
	 * Recuadro para el panel del plugin.
	 */
	public static function recuadro( string $accion ): void {
		$id     = self::id();
		$faltan = $id ? self::faltan( $id ) : self::bloques();
		?>
		<h2><?php esc_html_e( 'Página «Palancas»', 'decolores' ); ?></h2>
		<?php if ( $id ) : ?>
			<p>
				<a href="<?php echo esc_url( (string) get_permalink( $id ) ); ?>"><?php esc_html_e( 'Ver la página', 'decolores' ); ?></a> ·
				<a href="<?php echo esc_url( (string) get_edit_post_link( $id ) ); ?>"><?php esc_html_e( 'Editarla', 'decolores' ); ?></a>
			</p>
		<?php endif; ?>
		<?php if ( ! $id || $faltan ) : ?>
			<p><?php echo esc_html( $id ? __( 'A la página le faltan bloques de palancas. Se añaden al final, sin tocar lo demás, en todos los idiomas.', 'decolores' ) : __( 'Crea la página «Palancas» con los bloques «El mundo está de Cursillo» y «Cartas de palanca» (los de los plugins activos), en todos los idiomas. Después puedes añadirla al menú.', 'decolores' ) ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( $accion ); ?>">
				<?php wp_nonce_field( $accion ); ?>
				<?php submit_button( $id ? __( 'Añadir los bloques', 'decolores' ) : __( 'Crear la página', 'decolores' ), 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
		<?php
	}

	/**
	 * @return string[]
	 */
	private static function bloques(): array {
		$registro = \WP_Block_Type_Registry::get_instance();
		return array_values( array_filter( self::BLOQUES, static fn( string $b ): bool => $registro->is_registered( $b ) ) );
	}

	/**
	 * @param string[] $bloques Nombres de bloque.
	 */
	private static function contenido( array $bloques ): string {
		return implode( "\n\n", array_map( static fn( string $b ): string => '<!-- wp:' . $b . ' /-->', $bloques ) );
	}

	/**
	 * Idiomas: código de Polylang => [nombre, configuración regional]. Sin Polylang, uno solo con código ''.
	 *
	 * @return array<string, array{0: string, 1: string}>
	 */
	private static function idiomas(): array {
		if ( ! function_exists( 'pll_languages_list' ) || ! function_exists( 'pll_set_post_language' ) ) {
			return array( '' => array( __( 'sin idiomas', 'decolores' ), determine_locale() ) );
		}
		$codigos = (array) pll_languages_list( array( 'fields' => 'slug' ) );
		$nombres = (array) pll_languages_list( array( 'fields' => 'name' ) );
		$locales = (array) pll_languages_list( array( 'fields' => 'locale' ) );
		$lista   = array();
		foreach ( $codigos as $i => $codigo ) {
			$lista[ (string) $codigo ] = array( (string) ( $nombres[ $i ] ?? $codigo ), (string) ( $locales[ $i ] ?? '' ) );
		}
		return $lista ? $lista : array( '' => array( __( 'sin idiomas', 'decolores' ), determine_locale() ) );
	}

	/**
	 * «Palancas» en el idioma de la página, con las traducciones de este plugin, sin tocar las cargadas.
	 */
	private static function titulo( string $locale ): string {
		$titulo  = __( 'Palancas', 'decolores' );
		$archivo = dirname( __DIR__ ) . '/languages/decolores-' . $locale . '.mo';
		if ( '' === $locale || ! is_readable( $archivo ) ) {
			return 'Palancas';
		}
		load_textdomain( 'decolores_pagina', $archivo, $locale );
		$titulo = translate( 'Palancas', 'decolores_pagina' ); // phpcs:ignore WordPress.WP.I18n -- dominio temporal con el .mo de ese idioma.
		unload_textdomain( 'decolores_pagina' );
		return $titulo;
	}

	private static function original( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
			$original = (int) pll_get_post( $id, (string) pll_default_language() );
			return $original > 0 ? $original : $id;
		}
		return $id;
	}
}
