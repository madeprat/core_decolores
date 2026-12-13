<?php
/**
 * Contacto al pie de las páginas interiores: la misma sección «Contacto» de la portada (patrón
 * decolores/seccion-contacto), para que desde cualquier página se pueda llamar, escribir o seguir las redes.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

/**
 * En la portada no se pinta: ya la lleva. Se puede quitar en Apariencia → Personalizar → De Colores.
 */
final class Pie {

	private const MOD = 'decolores_pie_contacto';

	public static function registrar(): void {
		add_action( 'get_footer', array( self::class, 'pintar' ) );
		add_action( 'customize_register', array( self::class, 'personalizador' ), 20 );
	}

	public static function personalizador( \WP_Customize_Manager $personalizador ): void {
		if ( ! $personalizador->get_section( 'decolores' ) ) {
			return;
		}
		$personalizador->add_setting(
			self::MOD,
			array(
				'default'           => true,
				'sanitize_callback' => static fn( $valor ): bool => (bool) $valor,
			)
		);
		$personalizador->add_control(
			self::MOD,
			array(
				'type'    => 'checkbox',
				'section' => 'decolores',
				'label'   => __( 'Mostrar el contacto al pie de las páginas interiores', 'decolores' ),
			)
		);
	}

	public static function pintar(): void {
		if ( is_front_page() || is_admin() || ! get_theme_mod( self::MOD, true ) ) {
			return;
		}
		$patron = \WP_Block_Patterns_Registry::get_instance()->get_registered( 'decolores/seccion-contacto' );
		if ( ! $patron || empty( $patron['content'] ) ) {
			return;
		}
		echo '<div class="dc-pie-contacto">' . do_blocks( (string) $patron['content'] ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- patrón del tema, escapado en el propio patrón.
	}
}
