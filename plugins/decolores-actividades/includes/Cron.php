<?php
/**
 * Sincronización diaria programada.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Cron {

	public const HOOK = 'decolores_actividades_sincronizar';

	public static function activate(): void {
		if ( ! wp_next_scheduled( self::HOOK ) ) {
			// Primera ejecución a los pocos minutos de activar; después, cada día.
			wp_schedule_event( time() + 5 * MINUTE_IN_SECONDS, 'daily', self::HOOK );
		}
	}

	public static function deactivate(): void {
		wp_clear_scheduled_hook( self::HOOK );
		KitRedes::desprogramar();
	}
}
