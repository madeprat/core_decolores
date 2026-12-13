<?php
/**
 * Lo que hace que la web se vea viva al entrar: la franja de novedades bajo el menú y la noticia destacada
 * en la bienvenida. Solo presenta lo que ya hay: entradas de WordPress y eventos de The Events Calendar.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

/**
 * Franja: un Cursillo en marcha, la próxima actividad y las últimas noticias, en el idioma de la página.
 * Se puede quitar en Apariencia → Personalizar → De Colores. Destacada: la última entrada marcada como
 * «Fijar en la parte superior del blog»; si no hay ninguna, no sale nada.
 */
final class Novedades {

	private const MOD_FRANJA = 'decolores_franja';
	private const VERSION    = 'decolores_franja_version';
	private const NOTICIAS   = 3;

	private static bool $pintada = false;

	public static function registrar(): void {
		add_action( 'kadence_after_header', array( self::class, 'franja' ) );
		add_action( 'wp_footer', array( self::class, 'respaldo' ), 1 );
		add_filter( 'render_block', array( self::class, 'destacada' ), 10, 2 );
		add_action( 'customize_register', array( self::class, 'personalizador' ) );
		add_action( 'save_post', array( self::class, 'renovar' ) );
		add_action( 'deleted_post', array( self::class, 'renovar' ) );
		add_action( 'update_option_sticky_posts', array( self::class, 'renovar' ) );
	}

	public static function personalizador( \WP_Customize_Manager $personalizador ): void {
		$personalizador->add_section(
			'decolores',
			array(
				'title'    => __( 'De Colores', 'decolores' ),
				'priority' => 30,
			)
		);
		$personalizador->add_setting(
			self::MOD_FRANJA,
			array(
				'default'           => true,
				'sanitize_callback' => static fn( $valor ): bool => (bool) $valor,
			)
		);
		$personalizador->add_control(
			self::MOD_FRANJA,
			array(
				'type'        => 'checkbox',
				'section'     => 'decolores',
				'label'       => __( 'Mostrar la franja de novedades bajo el menú', 'decolores' ),
				'description' => __( 'Pasan el Cursillo en marcha, la próxima actividad y las últimas noticias.', 'decolores' ),
			)
		);
	}

	/**
	 * Cualquier cambio en entradas o eventos renueva la franja.
	 */
	public static function renovar(): void {
		update_option( self::VERSION, (string) microtime( true ), false );
	}

	/**
	 * Si la cabecera no ha avisado (otra versión de Kadence, otra cabecera), la franja se pinta al final
	 * y se coloca justo detrás de la cabecera.
	 */
	public static function respaldo(): void {
		if ( self::$pintada ) {
			return;
		}
		ob_start();
		self::franja();
		$html = (string) ob_get_clean();
		if ( '' === $html ) {
			return;
		}
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado en franja().
		echo '<script>(function(){var f=document.querySelectorAll(".dc-novedades"),c=document.querySelector("#masthead,header.site-header,body>header");if(f.length&&c){c.after(f[f.length-1]);}})();</script>';
	}

	public static function franja(): void {
		if ( self::$pintada || ! get_theme_mod( self::MOD_FRANJA, true ) || is_admin() ) {
			return;
		}
		self::$pintada = true;
		$elementos = self::elementos();
		if ( ! $elementos ) {
			return;
		}
		$lista = '';
		foreach ( $elementos as $e ) {
			$lista .= '<li class="dc-novedades__item' . ( 'ahora' === $e['clase'] ? ' dc-novedades__item--ahora' : '' ) . '"><span class="dc-novedades__etiqueta">' . esc_html( $e['etiqueta'] ) . '</span> <a href="' . esc_url( $e['enlace'] ) . '">' . esc_html( $e['texto'] ) . '</a></li>';
		}
		$segundos = max( 20, 9 * count( $elementos ) );
		?>
		<div class="dc-novedades" role="region" aria-label="<?php esc_attr_e( 'Novedades', 'decolores' ); ?>" style="--dc-novedades-duracion:<?php echo (int) $segundos; ?>s">
			<div class="dc-novedades__pista">
				<ul class="dc-novedades__lista"><?php echo $lista; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba. ?></ul>
				<ul class="dc-novedades__lista" aria-hidden="true"><?php echo str_replace( '<a href=', '<a tabindex="-1" href=', $lista ); // phpcs:ignore WordPress.Security.EscapeOutput -- copia para el desplazamiento continuo. ?></ul>
			</div>
		</div>
		<?php
	}

	/**
	 * Recuadro de la noticia destacada, al final de la bienvenida (bloque Portada con la clase dc-portada).
	 *
	 * @param string               $html   HTML del bloque.
	 * @param array<string, mixed> $bloque Bloque.
	 */
	public static function destacada( string $html, array $bloque ): string {
		if ( 'core/cover' !== ( $bloque['blockName'] ?? '' ) || ! str_contains( ' ' . (string) ( $bloque['attrs']['className'] ?? '' ) . ' ', ' dc-portada ' ) ) {
			return $html;
		}
		$fijadas = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
		if ( ! $fijadas ) {
			return $html;
		}
		$entradas = get_posts(
			array(
				'post_type'           => 'post',
				'post__in'            => $fijadas,
				'posts_per_page'      => 1,
				'ignore_sticky_posts' => true,
				'suppress_filters'    => false,
			)
		);
		$fin = strrpos( $html, '</div>' );
		$fin = false === $fin ? false : strrpos( substr( $html, 0, $fin ), '</div>' );
		if ( ! $entradas || false === $fin ) {
			return $html;
		}
		$recuadro = '<a class="dc-destacada" href="' . esc_url( (string) get_permalink( $entradas[0] ) ) . '"><span class="dc-destacada__etiqueta">' . esc_html__( 'Destacado', 'decolores' ) . '</span><span class="dc-destacada__titulo">' . esc_html( get_the_title( $entradas[0] ) ) . '</span><span class="dc-destacada__flecha" aria-hidden="true">→</span></a>';
		return substr( $html, 0, $fin ) . $recuadro . substr( $html, $fin );
	}

	/**
	 * @return array<int, array{clase: string, etiqueta: string, texto: string, enlace: string}>
	 */
	private static function elementos(): array {
		$idioma = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
		$clave  = 'decolores_franja_' . md5( $idioma . determine_locale() . get_option( self::VERSION, '' ) );
		$cache  = get_transient( $clave );
		if ( is_array( $cache ) ) {
			return $cache;
		}

		$elementos = array();
		$ahora     = current_time( 'mysql' );
		if ( post_type_exists( 'tribe_events' ) ) {
			$en_marcha = self::eventos(
				array(
					array( 'key' => '_EventStartDate', 'value' => $ahora, 'compare' => '<=', 'type' => 'DATETIME' ),
					array( 'key' => '_EventEndDate', 'value' => $ahora, 'compare' => '>=', 'type' => 'DATETIME' ),
				),
				true
			);
			foreach ( $en_marcha as $evento ) {
				$elementos[] = array(
					'clase'    => 'ahora',
					'etiqueta' => __( 'Ahora', 'decolores' ),
					'texto'    => get_the_title( $evento ) . ' · ' . __( 'Está en marcha. ¡Reza por quienes lo viven!', 'decolores' ),
					'enlace'   => (string) get_permalink( $evento ),
				);
			}
			$proximos = self::eventos(
				array(
					array( 'key' => '_EventStartDate', 'value' => $ahora, 'compare' => '>', 'type' => 'DATETIME' ),
				),
				false
			);
			foreach ( $proximos as $evento ) {
				$inicio      = strtotime( (string) get_post_meta( $evento->ID, '_EventStartDate', true ) );
				$elementos[] = array(
					'clase'    => 'proximo',
					'etiqueta' => __( 'Próximamente', 'decolores' ),
					'texto'    => get_the_title( $evento ) . ( $inicio ? ' · ' . wp_date( (string) get_option( 'date_format' ), $inicio, new \DateTimeZone( 'UTC' ) ) : '' ),
					'enlace'   => (string) get_permalink( $evento ),
				);
			}
		}
		$noticias = get_posts(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => self::NOTICIAS,
				'ignore_sticky_posts' => true,
				'suppress_filters'    => false,
			)
		);
		if ( ! $noticias && function_exists( 'pll_default_language' ) ) {
			$noticias = get_posts(
				array(
					'post_type'           => 'post',
					'posts_per_page'      => self::NOTICIAS,
					'ignore_sticky_posts' => true,
					'lang'                => (string) pll_default_language(),
				)
			);
		}
		foreach ( $noticias as $noticia ) {
			$elementos[] = array(
				'clase'    => 'noticia',
				'etiqueta' => __( 'Noticia', 'decolores' ),
				'texto'    => html_entity_decode( get_the_title( $noticia ), ENT_QUOTES, 'UTF-8' ),
				'enlace'   => (string) get_permalink( $noticia ),
			);
		}
		set_transient( $clave, $elementos, 15 * MINUTE_IN_SECONDS );
		return $elementos;
	}

	/**
	 * Eventos publicados y no anulados. En marcha: los de la categoría de Cursillos (todos los que haya);
	 * próximos: el siguiente, de cualquier categoría.
	 *
	 * @param array<int, array<string, string>> $fechas Condiciones de fecha.
	 * @return \WP_Post[]
	 */
	private static function eventos( array $fechas, bool $cursillos ): array {
		$args = array(
			'post_type'        => 'tribe_events',
			'post_status'      => 'publish',
			'posts_per_page'   => $cursillos ? 3 : 1,
			'suppress_filters' => false,
			'orderby'          => 'meta_value',
			'meta_key'         => '_EventStartDate', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_type'        => 'DATETIME',
			'order'            => 'ASC',
			'meta_query'       => array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				$fechas,
				array(
					array(
						'relation' => 'OR',
						array( 'key' => '_tribe_events_status', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_tribe_events_status', 'value' => 'canceled', 'compare' => '!=' ),
					),
				)
			),
		);
		if ( $cursillos ) {
			$ajustes           = get_option( 'decolores_actividades' );
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => 'tribe_events_cat',
					'field'    => 'name',
					'terms'    => is_array( $ajustes ) && ! empty( $ajustes['categoria'] ) ? (string) $ajustes['categoria'] : 'Cursillo',
				),
			);
		}
		return get_posts( $args );
	}
}
