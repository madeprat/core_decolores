<?php
/**
 * Plugin Name:       De Colores · El mundo está de Cursillo
 * Description:       Globo terráqueo que gira con los Cursillos de toda España (servicio nacional), los de la diócesis destacados, y palancas sin datos personales para los Cursillos de la diócesis; las de otras diócesis se remiten a su correo.
 * Version:           0.5.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Author:            Madelaine Rosalía Castro Taks
 * Author URI:        https://prat-cas.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Update URI:        https://github.com/madeprat/core_decolores
 * Text Domain:       decolores
 * Domain Path:       /languages
 *
 * @package DeColores\Mundo
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'DECOLORES_MUNDO_VERSION' ) ) {
	return;
}

define( 'DECOLORES_MUNDO_VERSION', '0.5.0' );
define( 'DECOLORES_MUNDO_FILE', __FILE__ );
define( 'DECOLORES_MUNDO_DIR', plugin_dir_path( __FILE__ ) );
define( 'DECOLORES_MUNDO_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'DeColores\\Mundo\\';
		if ( ! str_starts_with( $class, $prefix ) ) {
			return;
		}
		$file = DECOLORES_MUNDO_DIR . 'includes/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

register_deactivation_hook( __FILE__, array( DeColores\Mundo\Palancas::class, 'desactivar' ) );

add_action( 'plugins_loaded', array( DeColores\Mundo\Plugin::class, 'boot' ), 20 );
