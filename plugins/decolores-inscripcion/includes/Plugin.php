<?php
/**
 * Arranque del plugin.
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Engancha las piezas a WordPress.
 */
final class Plugin {

	public static function boot(): void {
		self::cargar_traducciones();
		add_action( 'pll_language_defined', array( self::class, 'cargar_traducciones' ), 6 );
		// El tema y los otros plugins comparten el dominio «decolores»: cuando se cargan sus traducciones,
		// se cargan también las de este plugin.
		add_action( 'load_textdomain', array( self::class, 'acompanar_traducciones' ), 10, 2 );

		Inscripciones::registrar();
		Privacidad::registrar();
		( new Formulario() )->registrar();
		if ( is_admin() ) {
			( new Panel() )->registrar();
		}
	}

	public static function cargar_traducciones(): void {
		load_plugin_textdomain( 'decolores', false, dirname( plugin_basename( DECOLORES_INSCRIPCION_FILE ) ) . '/languages' );
	}

	public static function acompanar_traducciones( string $dominio, string $archivo ): void {
		static $cargando = false;
		if ( 'decolores' !== $dominio || $cargando ) {
			return;
		}
		$locale = preg_replace( '/^decolores-/', '', basename( $archivo, '.mo' ) );
		$propio = DECOLORES_INSCRIPCION_DIR . 'languages/decolores-' . $locale . '.mo';
		if ( wp_normalize_path( $archivo ) === wp_normalize_path( $propio ) || ! is_readable( $propio ) ) {
			return;
		}
		$cargando = true;
		load_textdomain( 'decolores', $propio, $locale );
		$cargando = false;
	}
}
