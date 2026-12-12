<?php
/**
 * Plugin Name:       De Colores · Actividades
 * Description:       Sincroniza los Cursillos de la diócesis desde el servicio nacional del MCC España como eventos de The Events Calendar y les añade el diseño corporativo, la cuenta atrás y el bloque «Próximo Cursillo».
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.2
 * Requires Plugins:  the-events-calendar
 * Author:            Madelaine Rosalía Castro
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

define( 'DECOLORES_ACTIVIDADES_VERSION', '0.1.0' );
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
