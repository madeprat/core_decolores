<?php
/**
 * Al desinstalar se borran los ajustes, el registro y la tarea programada.
 * Los eventos creados son de The Events Calendar y se conservan.
 *
 * @package DeColores\Actividades
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'decolores_actividades' );
delete_option( 'decolores_actividades_registro' );
delete_option( 'decolores_actividades_ultima_sync' );
delete_option( 'decolores_actividades_organizador_id' );
delete_option( 'decolores_actividades_organizadores' );
delete_transient( 'decolores_actividades_sync_en_curso' );
delete_option( 'decolores_actividades_nacional_copia' );
delete_transient( 'decolores_actividades_nacional' );
delete_transient( 'decolores_actividades_nacional_espera' );
delete_transient( 'decolores_actividades_ical' );
delete_transient( 'decolores_actividades_proximos' );

// Fichas de diócesis guardadas en caché.
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_decolores\_diocesis\_%' OR option_name LIKE '\_transient\_timeout\_decolores\_diocesis\_%' OR option_name LIKE '\_transient\_decolores\_carga\_%' OR option_name LIKE '\_transient\_timeout\_decolores\_carga\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
wp_clear_scheduled_hook( 'decolores_actividades_sincronizar' );
wp_clear_scheduled_hook( 'decolores_actividades_redes' );

// Qué se ha publicado en redes y qué se ha avisado, por evento.
delete_post_meta_by_key( '_decolores_redes_hecho' );
delete_post_meta_by_key( '_decolores_redes_avisado' );

// Imágenes del kit para redes.
$kit = trailingslashit( wp_upload_dir()['basedir'] ) . 'decolores-kit';
foreach ( (array) glob( $kit . '/*.jpg' ) as $archivo ) {
	wp_delete_file( (string) $archivo );
}
@rmdir( $kit ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
