<?php
/**
 * Plugin Name:       De Colores · Palancas
 * Description:       Cartas de palanca anónimas para los Cursillos de la diócesis: cada participante es un número, quien escribe necesita el código del Cursillo, y las cartas solo las ven los administradores para imprimirlas y se borran solas después del Cursillo.
 * Version:           0.2.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Requires Plugins:  the-events-calendar
 * Author:            Madelaine Rosalía Castro Taks
 * Author URI:        https://prat-cas.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://github.com/madeprat/core_decolores
 * Text Domain:       decolores
 * Domain Path:       /languages
 *
 * @package DeColores\Palancas
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'DECOLORES_PALANCAS_VERSION' ) ) {
	return;
}

define( 'DECOLORES_PALANCAS_VERSION', '0.2.0' );
define( 'DECOLORES_PALANCAS_FILE', __FILE__ );
define( 'DECOLORES_PALANCAS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DECOLORES_PALANCAS_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'DeColores\\Palancas\\';
		if ( ! str_starts_with( $class, $prefix ) ) {
			return;
		}
		$file = DECOLORES_PALANCAS_DIR . 'includes/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

register_activation_hook( __FILE__, array( DeColores\Palancas\Cartas::class, 'activar' ) );
register_deactivation_hook( __FILE__, array( DeColores\Palancas\Cartas::class, 'desactivar' ) );

add_action( 'plugins_loaded', array( DeColores\Palancas\Plugin::class, 'boot' ), 20 );
