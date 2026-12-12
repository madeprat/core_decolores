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
wp_clear_scheduled_hook( 'decolores_actividades_sincronizar' );
