<?php
/**
 * Plugin Name:       De Colores · Inscripción
 * Description:       Inscripción a los Cursillos de la diócesis: un formulario corto («te llamamos»), avisos al Secretariado, seguimiento de cada persona hasta confirmar su plaza y borrado automático de los datos.
 * Version:           0.1.0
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
 * @package DeColores\Inscripcion
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'DECOLORES_INSCRIPCION_VERSION' ) ) {
	return;
}

define( 'DECOLORES_INSCRIPCION_VERSION', '0.1.0' );
define( 'DECOLORES_INSCRIPCION_FILE', __FILE__ );
define( 'DECOLORES_INSCRIPCION_DIR', plugin_dir_path( __FILE__ ) );
define( 'DECOLORES_INSCRIPCION_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'DeColores\\Inscripcion\\';
		if ( ! str_starts_with( $class, $prefix ) ) {
			return;
		}
		$file = DECOLORES_INSCRIPCION_DIR . 'includes/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

register_activation_hook( __FILE__, array( DeColores\Inscripcion\Inscripciones::class, 'activar' ) );
register_deactivation_hook( __FILE__, array( DeColores\Inscripcion\Inscripciones::class, 'desactivar' ) );

add_action( 'plugins_loaded', array( DeColores\Inscripcion\Plugin::class, 'boot' ), 20 );
