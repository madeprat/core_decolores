<?php
/**
 * Tema hijo De Colores (padre: Kadence).
 *
 * Este archivo solo carga lo propio del tema hijo: su hoja de estilos, sus traducciones, la
 * categoría de sus patrones, el asistente que crea las páginas de las secciones y el menú, y la presentación
 * de las novedades (franja bajo el menú y noticia destacada) y del pie de la web. Los patrones están en patterns/ y WordPress los registra solo.
 * Los datos y la lógica viven en los plugins; aquí no se añade nada más.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

const VERSION = '0.24.0';

require __DIR__ . '/inc/Configurador.php';
require __DIR__ . '/inc/Noticias.php';
require __DIR__ . '/inc/Novedades.php';
require __DIR__ . '/inc/Pie.php';

Noticias::registrar();
Novedades::registrar();
Pie::registrar();

if ( is_admin() ) {
	( new Configurador() )->registrar();
}

add_action(
	'after_setup_theme',
	static function (): void {
		load_child_theme_textdomain( 'decolores', get_stylesheet_directory() . '/languages' );
	}
);

// Con Polylang, el idioma de la página se conoce después: se cargan también las de ese idioma
// (el plugin De Colores · Actividades recarga antes las suyas, con prioridad 5).
add_action(
	'pll_language_defined',
	static function (): void {
		load_child_theme_textdomain( 'decolores', get_stylesheet_directory() . '/languages' );
	},
	10
);

// El plugin De Colores · Actividades comparte el dominio «decolores» y WordPress solo recuerda una carpeta
// por dominio: cada vez que se cargan las traducciones del plugin, se cargan también las del tema.
add_action(
	'load_textdomain',
	static function ( string $dominio, string $archivo ): void {
		static $cargando = false;
		if ( 'decolores' !== $dominio || $cargando ) {
			return;
		}
		$locale = preg_replace( '/^decolores-/', '', basename( $archivo, '.mo' ) );
		$propio = get_stylesheet_directory() . '/languages/' . $locale . '.mo';
		if ( wp_normalize_path( $archivo ) === wp_normalize_path( $propio ) || ! is_readable( $propio ) ) {
			return;
		}
		$cargando = true;
		load_textdomain( 'decolores', $propio, $locale );
		$cargando = false;
	},
	10,
	2
);

// Kadence no carga la hoja del tema hijo: se añade después de las suyas.
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		wp_enqueue_style( 'decolores-tema', get_stylesheet_uri(), array(), VERSION );
		// En el ordenador, los botones de teléfono copian el número; en el móvil, llaman.
		wp_enqueue_script( 'decolores-tema-telefono', get_theme_file_uri( 'assets/js/telefono.js' ), array(), VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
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

// La página de cada Cursillo o actividad usa el ancho normal del sitio, no la columna estrecha de Kadence: la
// plantilla del plugin ya tiene su columna lateral.
add_filter(
	'kadence_post_layout',
	static function ( $diseno ) {
		if ( is_array( $diseno ) && is_singular( 'tribe_events' ) ) {
			$diseno['layout']  = 'normal';
			$diseno['sidebar'] = 'none';
		}
		return $diseno;
	},
	20
);

/**
 * Enlace de «Leer más» de una sección: la página elegida en «Configurar De Colores» o, si no hay,
 * el ancla de la sección en la portada.
 */
function enlace_pagina( string $clave ): string {
	return Configurador::enlace( $clave );
}

/**
 * Dirección, en el idioma de la página, de la página que crea un plugin De Colores (su clase Pagina, con id()):
 * «Inscripción», «Palancas»… '' si el plugin no está o la página no existe.
 *
 * @param string[] $clases Clases candidatas, por orden.
 */
function pagina_de_plugin( array $clases ): string {
	foreach ( $clases as $clase ) {
		if ( ! class_exists( $clase ) || ! method_exists( $clase, 'id' ) ) {
			continue;
		}
		$id = (int) call_user_func( array( $clase, 'id' ) );
		if ( $id && function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) ) {
			$traducida = (int) pll_get_post( $id, (string) pll_current_language() );
			$id        = $traducida ? $traducida : $id;
		}
		return $id && 'publish' === get_post_status( $id ) ? (string) get_permalink( $id ) : '';
	}
	return '';
}

/**
 * Página «Inscripción» (plugin De Colores · Inscripción) o ''.
 */
function pagina_inscripcion(): string {
	return pagina_de_plugin( array( '\\DeColores\\Inscripcion\\Pagina' ) );
}

/**
 * Dirección de una imagen incluida en el tema (assets/imagenes/).
 */
function imagen( string $archivo ): string {
	return get_theme_file_uri( 'assets/imagenes/' . $archivo );
}

/**
 * Datos de la diócesis que da el plugin De Colores · Actividades (filtro «decolores_datos_sitio»):
 * nombre de la diócesis, dirección, teléfono, correo, WhatsApp, redes, canal de WhatsApp y texto de inscripción.
 * Sin el plugin, todo vacío y el nombre del sitio como diócesis.
 *
 * @return array<string,string>
 */
function datos_sitio(): array {
	$base           = array_fill_keys( array( 'diocesis', 'direccion', 'telefono', 'tel_href', 'email', 'whatsapp', 'contacto_nombre', 'facebook', 'instagram', 'canal_whatsapp', 'web', 'texto_inscripcion' ), '' );
	$base['idioma'] = Configurador::idioma();
	$datos          = apply_filters( 'decolores_datos_sitio', $base ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	$datos = array_map( 'strval', array_merge( $base, is_array( $datos ) ? $datos : array() ) );
	if ( '' === $datos['diocesis'] ) {
		$datos['diocesis'] = (string) get_bloginfo( 'name' );
	}
	return $datos;
}

/**
 * Dirección del calendario de The Events Calendar.
 */
function enlace_calendario(): string {
	return function_exists( 'tribe_get_events_link' ) ? (string) tribe_get_events_link() : home_url( '/eventos/' );
}
