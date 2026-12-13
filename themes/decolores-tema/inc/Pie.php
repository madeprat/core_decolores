<?php
/**
 * Pie de la web, en todas las páginas: franja de colores, contacto de la diócesis, enlaces («Descubre» y
 * «Vida de comunidad») y redes. Sustituye a la sección «Contacto» de la portada, que con el pie de Kadence
 * parecía un segundo pie. Debajo queda la fila de Kadence con el copyright y los enlaces legales, con el
 * mismo fondo.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

/**
 * Lleva el ancla «contacto», así el enlace «Contacto» del menú sigue funcionando.
 */
final class Pie {

	public static function registrar(): void {
		add_action( 'get_footer', array( self::class, 'pintar' ) );
		// Las portadas hechas antes llevan cosas que ya no van ahí (la sección «Contacto», que ahora está
		// en el pie, y los botones bajo la cuenta atrás): se dejan de pintar.
		add_filter( 'render_block', array( self::class, 'quitar_contacto' ), 10, 2 );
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
				'whatsapp'  => $d['whatsapp'],
				'facebook'  => $d['facebook'],
				'instagram' => $d['instagram'],
			)
		);

		$descubre = array(
			array( __( 'El Movimiento', 'decolores' ), self::enlace( 'el-movimiento', '#movimiento' ) ),
			array( __( 'Próximos Cursillos', 'decolores' ), self::enlace( '', '#proximo' ) ),
		);
		$palancas = self::palancas();
		if ( $palancas ) {
			$descubre[] = array( __( 'Palancas', 'decolores' ), $palancas );
		}
		$comunidad = array(
			array( __( 'Ultreyas', 'decolores' ), self::enlace( 'postcursillo', '#postcursillo' ) ),
			array( __( 'Escuela', 'decolores' ), self::enlace( 'escuela', '#postcursillo' ) ),
			array( __( 'Calendario', 'decolores' ), enlace_calendario() ),
		);
		?>
		<footer id="contacto" class="dc-pie">
			<div class="dc-franja" aria-hidden="true"><span style="background:#b83c3c"></span><span style="background:#c88a28"></span><span style="background:#327a4e"></span><span style="background:#6ba3d6"></span><span style="background:#fcf8d3"></span></div>
			<div class="dc-pie__columnas">
				<div class="dc-pie__columna">
					<h2 class="dc-pie__titulo"><?php esc_html_e( 'Cursillos de Cristiandad', 'decolores' ); ?></h2>
					<?php /* translators: %s: nombre de la diócesis */ ?>
					<p><?php echo esc_html( sprintf( __( 'Diócesis de %s', 'decolores' ), $d['diocesis'] ) ); ?></p>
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
					</div>
				<?php endif; ?>
			</div>
		</footer>
		<?php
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

	/**
	 * Página «Palancas» (de decolores-mundo o decolores-palancas), o ''.
	 */
	private static function palancas(): string {
		foreach ( array( '\\DeColores\\Mundo\\Pagina', '\\DeColores\\Palancas\\Pagina' ) as $clase ) {
			if ( class_exists( $clase ) && method_exists( $clase, 'id' ) ) {
				$id = (int) call_user_func( array( $clase, 'id' ) );
				return $id && 'publish' === get_post_status( $id ) ? (string) get_permalink( self::traducida( $id ) ) : '';
			}
		}
		return '';
	}

	private static function traducida( int $id ): int {
		if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) ) {
			$traducida = (int) pll_get_post( $id, (string) pll_current_language() );
			return $traducida ? $traducida : $id;
		}
		return $id;
	}
}
