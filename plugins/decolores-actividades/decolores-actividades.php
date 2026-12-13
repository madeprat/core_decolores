<?php
/**
 * Plugin Name:       De Colores · Actividades
 * Description:       Cursillos del servicio nacional del MCC España y actividades desde Excel como eventos de The Events Calendar, con página de evento, cuenta atrás, Cursillos de otras diócesis, calendario de suscripción y kit para redes.
 * Version:           0.18.1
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
 * @package DeColores\Actividades
 */

defined( 'ABSPATH' ) || exit;

// Protección contra doble carga (p. ej. dos copias del plugin instaladas).
if ( defined( 'DECOLORES_ACTIVIDADES_VERSION' ) ) {
	return;
}

define( 'DECOLORES_ACTIVIDADES_VERSION', '0.18.1' );
define( 'DECOLORES_ACTIVIDADES_FILE', __FILE__ );
define( 'DECOLORES_ACTIVIDADES_DIR', plugin_dir_path( __FILE__ ) );
define( 'DECOLORES_ACTIVIDADES_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'DeColores\\Actividades\\';
		if ( ! str_starts_with( $class, $prefix ) ) {
			return;
		}
		$file = DECOLORES_ACTIVIDADES_DIR . 'includes/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

register_activation_hook( __FILE__, array( DeColores\Actividades\Cron::class, 'activate' ) );
register_deactivation_hook( __FILE__, array( DeColores\Actividades\Cron::class, 'deactivate' ) );

// Prioridad 20: después de que The Events Calendar haya cargado.
add_action( 'plugins_loaded', array( DeColores\Actividades\Plugin::class, 'boot' ), 20 );
