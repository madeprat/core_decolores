<?php
/**
 * «Últimas noticias» de la portada con Polylang: si en el idioma de la página aún no hay noticias,
 * se muestran las del idioma principal en lugar de dejar el apartado vacío.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

/**
 * Solo actúa sobre el bloque «Últimas entradas» con la clase dc-noticias que pone el tema.
 */
final class Noticias {

	private const CLASE = 'dc-noticias';

	/**
	 * Idioma de respaldo mientras se pinta el bloque ('' si no hace falta).
	 */
	private static string $respaldo = '';

	public static function registrar(): void {
		add_filter( 'render_block_data', array( self::class, 'antes' ) );
		add_action( 'parse_query', array( self::class, 'consulta' ), 1 );
		add_filter( 'render_block', array( self::class, 'despues' ), 10, 2 );
	}

	/**
	 * @param array<string, mixed> $bloque Bloque a punto de pintarse.
	 * @return array<string, mixed>
	 */
	public static function antes( array $bloque ): array {
		if ( ! self::es_nuestro( $bloque ) || ! function_exists( 'pll_current_language' ) || ! function_exists( 'pll_count_posts' ) ) {
			return $bloque;
		}
		$actual  = (string) pll_current_language();
		$defecto = (string) pll_default_language();
		if ( '' !== $actual && '' !== $defecto && $actual !== $defecto && 0 === (int) pll_count_posts( $actual, array( 'post_type' => 'post' ) ) ) {
			self::$respaldo = $defecto;
		}
		return $bloque;
	}

	/**
	 * La consulta del bloque pide las noticias del idioma de respaldo; Polylang respeta la variable «lang».
	 *
	 * @param \WP_Query $consulta Consulta.
	 */
	public static function consulta( $consulta ): void {
		if ( '' !== self::$respaldo && $consulta instanceof \WP_Query && ! $consulta->is_main_query() ) {
			$consulta->set( 'lang', self::$respaldo );
		}
	}

	/**
	 * Marca la lista con su idioma, para los lectores de pantalla y los buscadores.
	 *
	 * @param string               $html   HTML del bloque.
	 * @param array<string, mixed> $bloque Bloque.
	 */
	public static function despues( string $html, array $bloque ): string {
		if ( '' === self::$respaldo || ! self::es_nuestro( $bloque ) ) {
			return $html;
		}
		$locale         = function_exists( 'pll_default_language' ) ? (string) pll_default_language( 'locale' ) : '';
		self::$respaldo = '';
		if ( '' === $locale ) {
			return $html;
		}
		return (string) preg_replace( '/<ul\b/', '<ul lang="' . esc_attr( str_replace( '_', '-', $locale ) ) . '"', $html, 1 );
	}

	/**
	 * @param array<string, mixed> $bloque Bloque.
	 */
	private static function es_nuestro( array $bloque ): bool {
		return 'core/latest-posts' === ( $bloque['blockName'] ?? '' )
			&& str_contains( ' ' . (string) ( $bloque['attrs']['className'] ?? '' ) . ' ', ' ' . self::CLASE . ' ' );
	}
}
