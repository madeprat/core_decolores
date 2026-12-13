<?php
/**
 * Arranque del plugin.
 *
 * @package DeColores\Mundo
 */

namespace DeColores\Mundo;

/**
 * Engancha las piezas a WordPress.
 */
final class Plugin {

	public static function boot(): void {
		self::cargar_traducciones();
		add_action( 'pll_language_defined', array( self::class, 'cargar_traducciones' ), 6 );
		// Comparte el dominio «decolores» con el tema y los otros plugins: cuando se cargan sus traducciones,
		// se cargan también las de este.
		add_action( 'load_textdomain', array( self::class, 'acompanar_traducciones' ), 10, 2 );

		Palancas::registrar();
		Api::registrar();
		Bloque::registrar();
		if ( is_admin() ) {
			Panel::registrar();
		}
	}

	public static function cargar_traducciones(): void {
		load_plugin_textdomain( 'decolores', false, dirname( plugin_basename( DECOLORES_MUNDO_FILE ) ) . '/languages' );
	}

	public static function acompanar_traducciones( string $dominio, string $archivo ): void {
		static $cargando = false;
		if ( 'decolores' !== $dominio || $cargando ) {
			return;
		}
		$locale = preg_replace( '/^decolores-/', '', basename( $archivo, '.mo' ) );
		$propio = DECOLORES_MUNDO_DIR . 'languages/decolores-' . $locale . '.mo';
		if ( wp_normalize_path( $archivo ) === wp_normalize_path( $propio ) || ! is_readable( $propio ) ) {
			return;
		}
		$cargando = true;
		load_textdomain( 'decolores', $propio, $locale );
		$cargando = false;
	}
}
