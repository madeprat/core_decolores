<?php
/**
 * Tema hijo De Colores (padre: Kadence).
 *
 * Este archivo solo carga lo propio del tema hijo: su hoja de estilos, sus traducciones, la
 * categoría de sus patrones y el asistente que crea las páginas de las secciones y el menú. Los patrones están en patterns/ y WordPress los registra solo.
 * Los datos y la lógica viven en los plugins; aquí no se añade nada más.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.4.0';

require __DIR__ . '/inc/Configurador.php';

if ( is_admin() ) {
	( new Configurador() )->registrar();
}

add_action(
	'after_setup_theme',
	static function (): void {
		load_child_theme_textdomain( 'decolores', get_stylesheet_directory() . '/languages' );
	}
);

// Kadence no carga la hoja del tema hijo: se añade después de las suyas.
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		wp_enqueue_style( 'decolores-tema', get_stylesheet_uri(), array(), VERSION );
	},
	20
);

add_action(
	'init',
	static function (): void {
		register_block_pattern_category(
			'decolores',
			array( 'label' => __( 'De Colores', 'decolores' ) )
		);
	}
);

/**
 * Dirección de una página por su ruta, o la ruta tal cual si aún no existe.
 */
function enlace_pagina( string $ruta ): string {
	$pagina = get_page_by_path( $ruta );
	return $pagina ? (string) get_permalink( $pagina ) : home_url( '/' . $ruta . '/' );
}

/**
 * Dirección del calendario de The Events Calendar.
 */
function enlace_calendario(): string {
	return function_exists( 'tribe_get_events_link' ) ? (string) tribe_get_events_link() : home_url( '/eventos/' );
}
