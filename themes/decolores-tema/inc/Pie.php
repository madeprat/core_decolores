<?php
/**
 * Pie de la web, en todas las páginas: franja de colores, contacto y logotipo de la diócesis, enlaces («Descubre» y
 * «Vida de comunidad») y redes. Sustituye a la sección «Contacto» de la portada, que con el pie de Kadence
 * parecía un segundo pie. Debajo, en una sola línea, el año y los enlaces legales; el pie de Kadence se
 * oculta para no repetir el nombre del Secretariado.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

/**
 * Lleva el ancla «contacto», así el enlace «Contacto» del menú sigue funcionando.
 */
final class Pie {

	/** Logotipo de la diócesis (o archidiócesis) en el pie: identificador del adjunto. */
	public const MOD_LOGO = 'decolores_logo_diocesis';

	/** Adónde lleva ese logotipo (la web de la diócesis). */
	public const MOD_LOGO_ENLACE = 'decolores_logo_diocesis_enlace';

	public static function registrar(): void {
		add_action( 'get_footer', array( self::class, 'pintar' ) );
		add_action( 'customize_register', array( self::class, 'personalizador' ), 20 );
		// El pie de Kadence (copyright y enlaces legales) repetía lo que ya dice este pie: la línea legal va
		// aquí y el de Kadence se oculta.
		add_filter( 'body_class', static fn( array $clases ): array => array_merge( $clases, array( 'dc-pie-propio' ) ) );
		// Las portadas hechas antes llevan cosas que ya no van ahí (la sección «Contacto», que ahora está
		// en el pie, y los botones bajo la cuenta atrás): se dejan de pintar.
		add_filter( 'render_block', array( self::class, 'quitar_contacto' ), 10, 2 );
	}

	public static function personalizador( \WP_Customize_Manager $personalizador ): void {
		if ( ! $personalizador->get_section( 'decolores' ) ) {
			$personalizador->add_section( 'decolores', array( 'title' => __( 'De Colores', 'decolores' ), 'priority' => 30 ) );
		}
		$personalizador->add_setting( self::MOD_LOGO, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$personalizador->add_control(
			new \WP_Customize_Media_Control(
				$personalizador,
				self::MOD_LOGO,
				array(
					'section'     => 'decolores',
					'mime_type'   => 'image',
					'label'       => __( 'Logotipo de la diócesis en el pie', 'decolores' ),
					'description' => __( 'El de la diócesis o archidiócesis. Sale en el pie de todas las páginas, sobre un fondo blanco. Mejor un PNG de fondo transparente.', 'decolores' ),
				)
			)
		);
		$personalizador->add_setting( self::MOD_LOGO_ENLACE, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$personalizador->add_control(
			self::MOD_LOGO_ENLACE,
			array(
				'type'        => 'url',
				'section'     => 'decolores',
				'label'       => __( 'Enlace del logotipo de la diócesis', 'decolores' ),
				'description' => __( 'La web de la diócesis. Vacío: el logotipo no lleva enlace.', 'decolores' ),
			)
		);
	}

	/**
	 * Logotipo de la diócesis, con su enlace si lo tiene; vacío si no se ha elegido.
	 *
	 * @param string $diocesis Nombre de la diócesis, para el texto alternativo.
	 */
	private static function logo( string $diocesis ): string {
		$id = (int) get_theme_mod( self::MOD_LOGO, 0 );
		if ( ! $id || ! wp_attachment_is_image( $id ) ) {
			return '';
		}
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		if ( '' === $alt ) {
			/* translators: %s: nombre de la diócesis */
			$alt = sprintf( __( 'Diócesis de %s', 'decolores' ), $diocesis );
		}
		$img = wp_get_attachment_image( $id, 'medium', false, array( 'class' => 'dc-pie__logo-img', 'alt' => $alt, 'loading' => 'lazy' ) );
		if ( '' === $img ) {
			return '';
		}
		$enlace = (string) get_theme_mod( self::MOD_LOGO_ENLACE, '' );
		return '' !== $enlace
			? '<a class="dc-pie__logo" href="' . esc_url( $enlace ) . '" rel="noopener">' . $img . '</a>'
			: '<span class="dc-pie__logo">' . $img . '</span>';
	}

	/**
	 * @param string               $html   HTML del bloque.
	 * @param array<string, mixed> $bloque Bloque.
	 */
	public static function quitar_contacto( string $html, array $bloque ): string {
		$nombre = (string) ( $bloque['blockName'] ?? '' );
		$clase  = ' ' . (string) ( $bloque['attrs']['className'] ?? '' ) . ' ';
		if ( 'core/group' === $nombre && str_contains( $clase, ' dc-contacto ' ) ) {
			return '';
		}
		if ( 'core/html' === $nombre && str_contains( $html, 'dc-franja alignfull' ) ) {
			return '';
		}
		// Los botones bajo la cuenta atrás de la 0.15.0: ahora van dentro de la tarjeta del próximo Cursillo.
		if ( 'core/buttons' === $nombre && str_contains( $clase, ' dc-botones-centro ' ) ) {
			return '';
		}
		return $html;
	}

	public static function pintar(): void {
		if ( is_admin() ) {
			return;
		}
		$d     = datos_sitio();
		$redes = array_filter(
			array(
				// El canal de WhatsApp, si lo hay; si no, el WhatsApp de contacto.
				'whatsapp'  => '' !== $d['canal_whatsapp'] ? $d['canal_whatsapp'] : $d['whatsapp'],
				'facebook'  => $d['facebook'],
				'instagram' => $d['instagram'],
			)
		);

		$descubre = array(
			array( __( 'El Movimiento', 'decolores' ), self::enlace( 'el-movimiento', '#movimiento' ) ),
			array( __( 'Próximos Cursillos', 'decolores' ), self::enlace( '', '#proximo' ) ),
		);
		$inscripcion = pagina_inscripcion();
		if ( $inscripcion ) {
			$descubre[] = array( __( 'Inscripción', 'decolores' ), $inscripcion );
		}
		$palancas = pagina_de_plugin( array( '\\DeColores\\Mundo\\Pagina', '\\DeColores\\Palancas\\Pagina' ) );
		if ( $palancas ) {
			$descubre[] = array( __( 'Palancas', 'decolores' ), $palancas );
		}
		$comunidad = array(
			array( __( 'Ultreyas', 'decolores' ), self::enlace( 'postcursillo', '#postcursillo' ) ),
			array( __( 'Escuela', 'decolores' ), self::enlace( 'escuela', '#postcursillo' ) ),
			array( __( 'Calendario', 'decolores' ), enlace_calendario() ),
		);
		$colabora = Configurador::pagina_de( 'colabora' );
		if ( $colabora ) {
			$comunidad[] = array( __( 'Colabora', 'decolores' ), (string) get_permalink( self::traducida( $colabora ) ) );
		}
		?>
		<footer id="contacto" class="dc-pie">
			<div class="dc-franja" aria-hidden="true"><span style="background:#b83c3c"></span><span style="background:#c88a28"></span><span style="background:#327a4e"></span><span style="background:#6ba3d6"></span><span style="background:#fcf8d3"></span></div>
			<div class="dc-pie__columnas">
				<div class="dc-pie__columna">
					<h2 class="dc-pie__titulo"><?php esc_html_e( 'Cursillos de Cristiandad', 'decolores' ); ?></h2>
					<?php $logo = self::logo( (string) $d['diocesis'] ); ?>
					<?php if ( '' !== $logo ) : ?>
						<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput -- imagen de WordPress y dirección escapada. ?>
					<?php else : ?>
						<?php /* translators: %s: nombre de la diócesis */ ?>
						<p><?php echo esc_html( sprintf( __( 'Diócesis de %s', 'decolores' ), $d['diocesis'] ) ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $d['direccion'] ) : ?>
						<p><?php echo esc_html( $d['direccion'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $d['telefono'] ) : ?>
						<p><a href="<?php echo esc_url( $d['tel_href'] ); ?>"><?php echo esc_html( $d['telefono'] ); ?></a></p>
					<?php endif; ?>
					<?php if ( '' !== $d['email'] ) : ?>
						<p><a href="mailto:<?php echo esc_attr( antispambot( $d['email'] ) ); ?>"><?php echo esc_html( antispambot( $d['email'] ) ); ?></a></p>
					<?php endif; ?>
				</div>
				<?php self::lista( __( 'Descubre', 'decolores' ), $descubre ); ?>
				<?php self::lista( __( 'Vida de comunidad', 'decolores' ), $comunidad ); ?>
				<?php if ( $redes ) : ?>
					<div class="dc-pie__columna">
						<h2 class="dc-pie__titulo"><?php esc_html_e( 'Síguenos', 'decolores' ); ?></h2>
						<?php
						$enlaces = '';
						foreach ( $redes as $servicio => $url ) {
							$enlaces .= '<!-- wp:social-link {"url":' . wp_json_encode( esc_url_raw( $url ) ) . ',"service":"' . esc_attr( $servicio ) . '"} /-->';
						}
						echo do_blocks( '<!-- wp:social-links {"className":"is-style-logos-only"} --><ul class="wp-block-social-links is-style-logos-only">' . $enlaces . '</ul><!-- /wp:social-links -->' ); // phpcs:ignore WordPress.Security.EscapeOutput -- bloque de WordPress con direcciones escapadas.
						?>
						<?php if ( '' !== $d['canal_whatsapp'] ) : ?>
							<p class="dc-pie__canal"><a href="<?php echo esc_url( $d['canal_whatsapp'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Sigue nuestro canal de WhatsApp', 'decolores' ); ?></a></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="dc-pie__legal">
				<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?></span>
				<?php echo self::legales(); // phpcs:ignore WordPress.Security.EscapeOutput -- enlaces de Complianz o de WordPress, ya escapados. ?>
			</div>
		</footer>
		<?php
	}

	/**
	 * Enlaces legales: la política de privacidad de Ajustes → Privacidad y la política de cookies (la página
	 * publicada que contiene el documento de cookies de Complianz), en el idioma de la página.
	 */
	private static function legales(): string {
		$enlaces    = array();
		$privacidad = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $privacidad && 'publish' === get_post_status( $privacidad ) ) {
			$enlaces[] = array( get_the_title( self::traducida( $privacidad ) ), (string) get_permalink( self::traducida( $privacidad ) ) );
		}
		$cookies = self::pagina_cookies();
		if ( $cookies && $cookies !== $privacidad ) {
			$enlaces[] = array( get_the_title( self::traducida( $cookies ) ), (string) get_permalink( self::traducida( $cookies ) ) );
		}
		if ( ! $enlaces ) {
			return '';
		}
		$html = '';
		foreach ( $enlaces as $enlace ) {
			$html .= '<a href="' . esc_url( $enlace[1] ) . '">' . esc_html( $enlace[0] ) . '</a>';
		}
		return '<span class="dc-pie__documentos">' . $html . '</span>';
	}

	/**
	 * La página de la política de cookies: la publicada que lleva el documento «cookie-statement» de Complianz
	 * (bloque o shortcode). Se guarda medio día para no buscarla en cada visita.
	 */
	private static function pagina_cookies(): int {
		$guardada = get_transient( 'decolores_pagina_cookies' );
		if ( false !== $guardada ) {
			return (int) $guardada;
		}
		$ids = get_posts(
			array(
				'post_type'        => 'page',
				'post_status'      => 'publish',
				's'                => 'cookie-statement',
				'lang'             => '',
				'orderby'          => 'ID',
				'order'            => 'ASC',
				'numberposts'      => 1,
				'fields'           => 'ids',
				'suppress_filters' => false,
			)
		);
		$id  = $ids ? (int) $ids[0] : 0;
		set_transient( 'decolores_pagina_cookies', $id, 12 * HOUR_IN_SECONDS );
		return $id;
	}

	/**
	 * @param array<int, array{0: string, 1: string}> $enlaces Texto y dirección.
	 */
	private static function lista( string $titulo, array $enlaces ): void {
		?>
		<nav class="dc-pie__columna" aria-label="<?php echo esc_attr( $titulo ); ?>">
			<h2 class="dc-pie__titulo"><?php echo esc_html( $titulo ); ?></h2>
			<ul>
				<?php foreach ( $enlaces as $e ) : ?>
					<li><a href="<?php echo esc_url( $e[1] ); ?>"><?php echo esc_html( $e[0] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php
	}

	/**
	 * La página elegida en el asistente para esa clave, en el idioma de la página; si no hay, la sección de la portada.
	 */
	private static function enlace( string $clave, string $ancla ): string {
		$id = '' !== $clave ? Configurador::pagina_de( $clave ) : 0;
		if ( $id ) {
			return (string) get_permalink( self::traducida( $id ) );
		}
		$portada = function_exists( 'pll_home_url' ) ? (string) pll_home_url() : home_url( '/' );
		return untrailingslashit( $portada ) . '/' . $ancla;
	}

	private static function traducida( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) ) {
			$traducida = (int) pll_get_post( $id, (string) pll_current_language() );
			return $traducida ? $traducida : $id;
		}
		return $id;
	}
}
