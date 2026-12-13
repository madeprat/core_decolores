<?php
/**
 * Asistente de configuración: pone el diseño De Colores en la página de inicio (portada de una sola
 * página con sus secciones), elige a qué páginas existentes llevan los «Leer más» de cada sección y
 * añade al menú de la cabecera los enlaces a las secciones.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

final class Configurador {

	public const PAGINA = 'decolores-configurar';
	private const ACCION = 'decolores_configurar';
	private const MOD    = 'decolores_secciones';
	private const MENU   = 'Principal';
	private const MOD_V  = 'decolores_portada_version';
	private const META_H = '_decolores_hecha';

	/**
	 * Idioma de Polylang (código, p. ej. «va») con el que se está generando una portada traducida; vacío si no.
	 */
	private static string $idioma = '';

	public static function idioma(): string {
		return self::$idioma;
	}

	private static function polylang(): bool {
		return function_exists( 'pll_languages_list' ) && function_exists( 'pll_set_post_language' ) && function_exists( 'pll_save_post_translations' );
	}

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::ACCION, array( $this, 'configurar' ) );
		add_action( 'admin_notices', array( $this, 'aviso' ) );
	}

	/**
	 * Enlaces «Leer más» de la portada: clave => [qué es, ancla de la portada si no hay página].
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function enlaces(): array {
		return array(
			'el-movimiento'  => array( __( 'El Movimiento («Conoce el Movimiento»)', 'decolores' ), '#movimiento' ),
			'precursillo'    => array( __( 'Qué es un Cursillo', 'decolores' ), '#precursillo' ),
			'stop'           => array( __( 'Haz un Stop en tu vida', 'decolores' ), '#precursillo' ),
			'cristo'         => array( __( 'Conoce a Cristo', 'decolores' ), '#precursillo' ),
			'iglesia'        => array( __( 'Conoce a la Iglesia', 'decolores' ), '#precursillo' ),
			'vida'           => array( __( 'Lánzate hacia una vida mejor', 'decolores' ), '#precursillo' ),
			'otras-diocesis' => array( __( 'Cursillos en otras diócesis', 'decolores' ), '#precursillo' ),
			'postcursillo'   => array( __( 'La Ultreya', 'decolores' ), '#postcursillo' ),
			'escuela'        => array( __( 'La Escuela', 'decolores' ), '#postcursillo' ),
			'oracion'        => array( __( 'Oración', 'decolores' ), '#tripode' ),
			'formacion'      => array( __( 'Formación', 'decolores' ), '#tripode' ),
			'accion'         => array( __( 'Acción', 'decolores' ), '#tripode' ),
			'actualidad'     => array( __( 'Noticias', 'decolores' ), '#actualidad' ),
			'colabora'       => array( __( 'Colabora (en el pie)', 'decolores' ), '' ),
		);
	}

	/**
	 * Secciones de la portada que van al menú: ancla => título. «Inicio» no va: el logotipo ya lleva a la portada
	 * y así el menú cabe en una línea con el botón «Palancas».
	 *
	 * @return array<string,string>
	 */
	public static function menu_secciones(): array {
		return array(
			'#movimiento'   => __( 'El Movimiento', 'decolores' ),
			'#precursillo'  => __( 'El Cursillo', 'decolores' ),
			'#postcursillo' => __( 'Después del Cursillo', 'decolores' ),
			'#actualidad'   => __( 'Actualidad', 'decolores' ),
			'#contacto'     => __( 'Contacto', 'decolores' ),
		);
	}

	/**
	 * Nombres de antes de las secciones del menú (en cualquier idioma): si el menú los conserva, el asistente
	 * los cambia por los de ahora; si alguien los cambió a mano, no los toca.
	 *
	 * @return array<string,string[]>
	 */
	private static function nombres_antiguos(): array {
		return array(
			'#precursillo'  => array( 'Precursillo', 'Before the Cursillo' ),
			'#postcursillo' => array( 'Postcursillo', 'After the Cursillo' ),
		);
	}

	/**
	 * Página elegida para una clave, o 0.
	 */
	public static function pagina_de( string $clave ): int {
		$asignadas = (array) get_theme_mod( self::MOD, array() );
		$id        = absint( $asignadas[ $clave ] ?? 0 );
		if ( $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ) {
			return $id;
		}
		// Sin página elegida, «Cursillos en otras diócesis» lleva a la página que tenga esa lista, si hay una, y
		// «Colabora», a la página con esa dirección (…/colabora/), si existe.
		if ( 'colabora' === $clave ) {
			$pagina = get_page_by_path( 'colabora' );
			return $pagina instanceof \WP_Post && 'publish' === $pagina->post_status ? (int) $pagina->ID : 0;
		}
		return 'otras-diocesis' === $clave ? self::pagina_otras_diocesis() : 0;
	}

	/**
	 * Primera página publicada con el bloque o el shortcode de los Cursillos de otras diócesis, o 0.
	 */
	public static function pagina_otras_diocesis(): int {
		static $id = null;
		if ( null === $id ) {
			global $wpdb;
			$id = (int) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'publish' AND ( post_content LIKE %s OR post_content LIKE %s ) ORDER BY ID ASC LIMIT 1",
					'%' . $wpdb->esc_like( '<!-- wp:decolores/cursillos-espana' ) . '%',
					'%' . $wpdb->esc_like( '[decolores_cursillos_espana' ) . '%'
				)
			);
			if ( $id && function_exists( 'pll_get_post' ) && function_exists( 'pll_default_language' ) ) {
				$original = (int) pll_get_post( $id, (string) pll_default_language() );
				$id       = $original ? $original : $id;
			}
		}
		return $id;
	}

	/**
	 * Crea la página «Cursillos en otras diócesis» con su bloque si no hay ninguna. Devuelve su id o 0.
	 */
	private static function crear_otras_diocesis(): int {
		if ( ! \WP_Block_Type_Registry::get_instance()->is_registered( 'decolores/cursillos-espana' ) || self::pagina_otras_diocesis() ) {
			return 0;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => __( 'Cursillos en otras diócesis', 'decolores' ),
				'post_content' => '<!-- wp:decolores/cursillos-espana /-->',
			),
			true
		);
		return is_wp_error( $id ) ? 0 : (int) $id;
	}

	/**
	 * Dirección de un «Leer más»: la página elegida o el ancla de su sección en la portada.
	 */
	public static function enlace( string $clave ): string {
		$id = self::pagina_de( $clave );
		if ( $id && '' !== self::$idioma && function_exists( 'pll_get_post' ) ) {
			// Si la página aún no está traducida, se enlaza la original en lugar de dejar el enlace sin destino.
			$traducida = (int) pll_get_post( $id, self::$idioma );
			$id        = $traducida ? $traducida : $id;
		}
		if ( $id ) {
			return (string) get_permalink( $id );
		}
		$enlaces = self::enlaces();
		return $enlaces[ $clave ][1] ?? '#inicio';
	}

	private function puede(): bool {
		return current_user_can( 'edit_theme_options' ) && current_user_can( 'publish_pages' );
	}

	public function menu(): void {
		add_theme_page(
			__( 'Configurar De Colores', 'decolores' ),
			__( 'Configurar De Colores', 'decolores' ),
			'edit_theme_options',
			self::PAGINA,
			array( $this, 'pantalla' )
		);
	}

	private function portada_hecha(): bool {
		$id = (int) get_option( 'page_on_front' );
		return $id && str_contains( (string) get_post_field( 'post_content', $id ), 'dc-portada' );
	}

	/**
	 * Anota que el asistente acaba de escribir la página, para reconocer después si alguien la ha cambiado a mano.
	 */
	private static function marcar_hecha( int $id ): void {
		clean_post_cache( $id );
		update_post_meta( $id, self::META_H, (string) get_post_field( 'post_modified_gmt', $id ) );
	}

	/**
	 * La página se ha cambiado a mano desde que el asistente la escribió (o no consta que la escribiera él).
	 */
	public static function editada( int $id ): bool {
		$hecha = (string) get_post_meta( $id, self::META_H, true );
		return '' === $hecha || (string) get_post_field( 'post_modified_gmt', $id ) !== $hecha;
	}

	/**
	 * La portada se montó con una versión anterior del tema: su diseño se puede actualizar.
	 */
	private function portada_antigua(): bool {
		return $this->portada_hecha() && VERSION !== (string) get_theme_mod( self::MOD_V, '' );
	}

	/**
	 * Aviso en el escritorio y en Temas mientras la portada no tenga el diseño De Colores.
	 */
	public function aviso(): void {
		$pantalla = get_current_screen();
		if ( ! $pantalla || ! in_array( $pantalla->id, array( 'dashboard', 'themes' ), true ) || ! $this->puede() ) {
			return;
		}
		if ( $this->portada_hecha() && ( ! $this->portada_antigua() || self::editada( (int) get_option( 'page_on_front' ) ) ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
			$this->portada_antigua()
				? esc_html__( 'Hay una versión nueva del diseño de la portada De Colores. Actualízala para ver las mejoras.', 'decolores' )
				: esc_html__( 'El tema De Colores puede montar la portada con todas sus secciones y el menú.', 'decolores' ),
			esc_url( admin_url( 'themes.php?page=' . self::PAGINA ) ),
			esc_html__( 'Configurar', 'decolores' )
		);
	}

	/**
	 * Páginas publicadas, para elegirlas.
	 *
	 * @return \WP_Post[]
	 */
	private function paginas(): array {
		return get_pages( array( 'sort_column' => 'post_title' ) );
	}

	/**
	 * Opciones de un desplegable de páginas.
	 *
	 * @param \WP_Post[] $paginas Páginas.
	 */
	private function opciones( array $paginas, int $actual ): void {
		foreach ( $paginas as $p ) {
			printf(
				'<option value="%1$d" %2$s>%3$s</option>',
				(int) $p->ID,
				selected( $actual, $p->ID, false ),
				esc_html( ( '' !== $p->post_title ? $p->post_title : '#' . $p->ID ) . ' — /' . $p->post_name . '/' )
			);
		}
	}

	public function pantalla(): void {
		if ( ! $this->puede() ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ) );
		}
		$clave     = 'decolores_configurar_' . get_current_user_id();
		$resultado = get_transient( $clave );
		delete_transient( $clave );
		$portada  = (int) get_option( 'page_on_front' );
		$inicio   = $portada ? $portada : (int) ( get_page_by_path( 'inicio', OBJECT, 'page' )->ID ?? 0 );
		$paginas  = $this->paginas();
		$menus    = wp_get_nav_menus();
		$cabecera = $this->ubicaciones_cabecera();
		$en_cab   = $cabecera ? (int) ( get_nav_menu_locations()[ $cabecera[0] ] ?? 0 ) : 0;
		$datos    = datos_sitio();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Configurar De Colores', 'decolores' ); ?></h1>
			<?php if ( is_array( $resultado ) && $resultado ) : ?>
				<div class="notice notice-success"><ul>
					<?php foreach ( $resultado as $linea ) : ?>
						<li><?php echo esc_html( $linea ); ?></li>
					<?php endforeach; ?>
				</ul></div>
			<?php endif; ?>
			<p><?php /* translators: %s: nombre de la diócesis */ echo esc_html( sprintf( __( 'La portada se monta con los datos de la diócesis de %s (nombre, contacto y redes del servicio nacional y de los ajustes de De Colores · Actividades). Después, cualquier texto o foto se cambia editando la página.', 'decolores' ), $datos['diocesis'] ) ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION ); ?>">
				<?php wp_nonce_field( self::ACCION ); ?>
				<h2><?php esc_html_e( 'Portada', 'decolores' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="decolores-inicio"><?php esc_html_e( 'Página de inicio', 'decolores' ); ?></label></th>
						<td>
							<select id="decolores-inicio" name="inicio">
								<option value="0"><?php esc_html_e( 'Crear una página nueva «Inicio»', 'decolores' ); ?></option>
								<?php $this->opciones( $paginas, $inicio ); ?>
							</select>
							<?php $editada = $this->portada_hecha() && self::editada( (int) get_option( 'page_on_front' ) ); ?>
							<p><label><input type="checkbox" name="diseno" value="1" <?php checked( ! $this->portada_hecha() || ( $this->portada_antigua() && ! $editada ) ); ?>> <?php esc_html_e( 'Poner en ella el diseño De Colores con todas las secciones. Si la página ya tenía contenido, se sustituye; la versión anterior queda en sus revisiones.', 'decolores' ); ?></label></p>
							<?php if ( $editada ) : ?>
								<p class="description"><strong><?php esc_html_e( 'La portada tiene cambios hechos a mano. Deja esta casilla sin marcar para conservarlos: si la marcas, se sustituyen por el diseño original.', 'decolores' ); ?></strong></p>
							<?php endif; ?>
							<p><label><input type="checkbox" name="portada" value="1" checked> <?php esc_html_e( 'Usarla como portada de la web', 'decolores' ); ?></label></p>
						</td>
					</tr>
				</table>

				<h2><?php esc_html_e( 'Enlaces «Leer más»', 'decolores' ); ?></h2>
				<p><?php esc_html_e( 'Cada sección de la portada enlaza a la página que ya tenga ese contenido. Sin página, el enlace lleva a la propia sección.', 'decolores' ); ?></p>
				<table class="form-table" role="presentation">
					<?php foreach ( self::enlaces() as $clave_enlace => $enlace ) : ?>
						<tr>
							<th scope="row"><label for="decolores-<?php echo esc_attr( $clave_enlace ); ?>"><?php echo esc_html( $enlace[0] ); ?></label></th>
							<td>
								<select id="decolores-<?php echo esc_attr( $clave_enlace ); ?>" name="enlaces[<?php echo esc_attr( $clave_enlace ); ?>]">
									<option value="0"><?php echo esc_html( 'colabora' === $clave_enlace ? __( '— Ninguna: no sale en el pie —', 'decolores' ) : __( '— Ninguna: lleva a la sección —', 'decolores' ) ); ?></option>
									<?php $this->opciones( $paginas, self::pagina_de( $clave_enlace ) ); ?>
								</select>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>

				<?php if ( class_exists( '\\DeColores\\Inscripcion\\Pagina' ) ) : ?>
					<h2><?php esc_html_e( 'Inscripción', 'decolores' ); ?></h2>
					<p><label><input type="checkbox" name="inscripcion" value="1" checked> <?php esc_html_e( 'Crear la página «Inscripción» con el formulario en todos los idiomas (o añadírselo si le falta). Los botones «Quiero inscribirme» llevan a ella.', 'decolores' ); ?></label></p>
				<?php endif; ?>

				<?php if ( '' !== self::clase_palancas() ) : ?>
					<h2><?php esc_html_e( 'Palancas', 'decolores' ); ?></h2>
					<p><label><input type="checkbox" name="palancas" value="1" checked> <?php esc_html_e( 'Crear la página «Palancas» con «El mundo está de Cursillo» y «Cartas de palanca» (o añadirle los bloques que le falten) en todos los idiomas, y ponerla en el menú como botón.', 'decolores' ); ?></label></p>
				<?php endif; ?>

				<h2><?php esc_html_e( 'Menú', 'decolores' ); ?></h2>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="decolores-menu"><?php esc_html_e( 'Menú de la cabecera', 'decolores' ); ?></label></th>
						<td>
							<select id="decolores-menu" name="menu">
								<option value="-1"><?php esc_html_e( 'No tocar los menús', 'decolores' ); ?></option>
								<option value="0"><?php esc_html_e( 'Crear un menú nuevo «Principal»', 'decolores' ); ?></option>
								<?php foreach ( $menus as $m ) : ?>
									<option value="<?php echo esc_attr( (string) $m->term_id ); ?>" <?php selected( $en_cab, $m->term_id ); ?>><?php echo esc_html( $m->name ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Se ponen los enlaces a las secciones de la portada (El Movimiento, El Cursillo, Después del Cursillo, Actualidad y Contacto) y, si existe la página «Palancas», su botón. El enlace «Inicio» se quita: lo hace el logotipo. Lo demás no se toca.', 'decolores' ); ?></p>
							<p><label><input type="checkbox" name="cabecera" value="1" checked> <?php esc_html_e( 'Poner este menú en la cabecera (escritorio y móvil)', 'decolores' ); ?></label></p>
						</td>
					</tr>
				</table>
				<?php if ( self::polylang() ) : ?>
					<h2><?php esc_html_e( 'Idiomas', 'decolores' ); ?></h2>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><?php esc_html_e( 'Otros idiomas', 'decolores' ); ?></th>
							<td>
								<label><input type="checkbox" name="idiomas" value="1" checked> <?php /* translators: %s: idiomas de Polylang */ echo esc_html( sprintf( __( 'Crear o actualizar la portada traducida y su menú en: %s', 'decolores' ), implode( ', ', $this->otros_idiomas_nombres() ) ) ); ?></label>
								<p><label><input type="checkbox" name="idiomas_editadas" value="1"> <?php esc_html_e( 'Sustituir también las portadas traducidas que tengan cambios hechos a mano', 'decolores' ); ?></label></p>
								<p class="description"><?php esc_html_e( 'Usa las traducciones del tema y las de Idiomas → Traducciones de cadenas. Los «Leer más» llevan a la traducción de cada página si existe. Cada menú se pone en la cabecera de su idioma.', 'decolores' ); ?></p>
							</td>
						</tr>
					</table>
				<?php endif; ?>
				<?php submit_button( __( 'Guardar y configurar', 'decolores' ) ); ?>
			</form>
		</div>
		<?php
	}

	public function configurar(): void {
		if ( ! $this->puede() ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( self::ACCION );

		$resultado = array();

		// Primero los enlaces: el diseño de la portada los usa.
		$elegidos  = isset( $_POST['enlaces'] ) && is_array( $_POST['enlaces'] ) ? array_map( 'absint', wp_unslash( $_POST['enlaces'] ) ) : array();
		$asignados = array();
		foreach ( array_keys( self::enlaces() ) as $clave ) {
			$id = absint( $elegidos[ $clave ] ?? 0 );
			if ( $id && 'page' === get_post_type( $id ) ) {
				$asignados[ $clave ] = $id;
			}
		}
		if ( empty( $asignados['otras-diocesis'] ) ) {
			$otras = self::crear_otras_diocesis();
			if ( $otras ) {
				$asignados['otras-diocesis'] = $otras;
				$resultado[]                 = __( 'Página «Cursillos en otras diócesis» creada.', 'decolores' );
			}
		}
		set_theme_mod( self::MOD, $asignados );
		$resultado[] = __( 'Enlaces «Leer más» guardados.', 'decolores' );

		$inicio = isset( $_POST['inicio'] ) ? absint( $_POST['inicio'] ) : 0;
		if ( ! $inicio || 'page' !== get_post_type( $inicio ) ) {
			$inicio = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => __( 'Inicio', 'decolores' ),
					'post_name'   => 'inicio',
				),
				true
			);
			if ( is_wp_error( $inicio ) ) {
				/* translators: %s: motivo */
				$resultado[] = sprintf( __( 'No se ha podido crear la página de inicio: %s', 'decolores' ), $inicio->get_error_message() );
				$inicio      = 0;
			} else {
				$resultado[] = __( 'Página «Inicio» creada.', 'decolores' );
				$_POST['diseno'] = '1';
			}
		}

		if ( $inicio && ! empty( $_POST['diseno'] ) ) {
			// Una página en modo Elementor muestra lo que guardó Elementor y no su contenido (D-04).
			// Se quita solo el modo; sus datos se quedan por si se quiere volver.
			if ( 'builder' === get_post_meta( $inicio, '_elementor_edit_mode', true ) ) {
				delete_post_meta( $inicio, '_elementor_edit_mode' );
				$resultado[] = __( 'La página de inicio estaba hecha con Elementor: ahora muestra el diseño De Colores (lo de Elementor no se ha borrado).', 'decolores' );
			}
			$hecho = wp_update_post(
				array(
					'ID'           => $inicio,
					'post_content' => $this->contenido_portada(),
				),
				true
			);
			if ( is_wp_error( $hecho ) ) {
				/* translators: %s: motivo */
				$resultado[] = sprintf( __( 'No se ha podido poner el diseño en la página de inicio: %s', 'decolores' ), $hecho->get_error_message() );
			} else {
				// Ajustes de página de Kadence: ancho completo, sin título ni caja.
				update_post_meta( $inicio, '_kad_post_layout', 'fullwidth' );
				update_post_meta( $inicio, '_kad_post_title', 'hide' );
				update_post_meta( $inicio, '_kad_post_content_style', 'unboxed' );
				update_post_meta( $inicio, '_kad_post_vertical_padding', 'hide' );
				set_theme_mod( self::MOD_V, VERSION );
				self::marcar_hecha( (int) $inicio );
				/* translators: 1: título de la página, 2: versión del tema */
				$resultado[] = sprintf( __( 'Diseño De Colores %2$s puesto en la página «%1$s».', 'decolores' ), get_the_title( $inicio ), VERSION );
			}
		}

		if ( $inicio && ! empty( $_POST['portada'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $inicio );
			if ( (int) get_option( 'page_for_posts' ) === $inicio ) {
				update_option( 'page_for_posts', 0 );
			}
			$resultado[] = __( 'La página de inicio es ahora la portada.', 'decolores' );
		}

		if ( class_exists( '\\DeColores\\Inscripcion\\Pagina' ) && ! empty( $_POST['inscripcion'] ) ) {
			$resultado = array_merge( $resultado, (array) \DeColores\Inscripcion\Pagina::hacer() );
		}

		$pagina_palancas = self::clase_palancas();
		if ( '' !== $pagina_palancas && ! empty( $_POST['palancas'] ) ) {
			$resultado = array_merge( $resultado, (array) call_user_func( array( $pagina_palancas, 'hacer' ) ) );
		}

		$menu = isset( $_POST['menu'] ) ? (int) $_POST['menu'] : -1;
		if ( $menu >= 0 ) {
			$resultado = array_merge( $resultado, $this->completar_menu( $menu, ! empty( $_POST['cabecera'] ) ) );
		}

		if ( $inicio && ! empty( $_POST['idiomas'] ) && self::polylang() ) {
			$resultado = array_merge( $resultado, $this->traducir_portada( (int) $inicio ) );
		}

		set_transient( 'decolores_configurar_' . get_current_user_id(), $resultado, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=' . self::PAGINA ) );
		exit;
	}

	/**
	 * Idiomas de Polylang distintos del de la portada: código => [nombre, configuración regional].
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	private function otros_idiomas( int $inicio = 0 ): array {
		if ( ! self::polylang() ) {
			return array();
		}
		$base    = $inicio && function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $inicio ) : '';
		$base    = '' !== $base ? $base : (string) pll_default_language();
		$codigos = (array) pll_languages_list( array( 'fields' => 'slug' ) );
		$nombres = (array) pll_languages_list( array( 'fields' => 'name' ) );
		$locales = (array) pll_languages_list( array( 'fields' => 'locale' ) );
		$otros   = array();
		foreach ( $codigos as $i => $codigo ) {
			if ( $codigo !== $base ) {
				$otros[ (string) $codigo ] = array( (string) ( $nombres[ $i ] ?? $codigo ), (string) ( $locales[ $i ] ?? '' ) );
			}
		}
		return $otros;
	}

	/**
	 * @return string[]
	 */
	private function otros_idiomas_nombres(): array {
		return array_map( static fn( $idioma ) => $idioma[0], $this->otros_idiomas( (int) get_option( 'page_on_front' ) ) );
	}

	/**
	 * Carga las traducciones del tema y del plugin (dominio «decolores») de una configuración regional.
	 * Se cargan a mano porque los dos comparten dominio y WordPress solo recuerda una carpeta por dominio.
	 */
	private static function cargar_traducciones( string $locale ): void {
		unload_textdomain( 'decolores', true );
		load_textdomain( 'decolores', get_stylesheet_directory() . '/languages/' . $locale . '.mo', $locale );
		if ( defined( 'DECOLORES_ACTIVIDADES_DIR' ) ) {
			load_textdomain( 'decolores', DECOLORES_ACTIVIDADES_DIR . 'languages/decolores-' . $locale . '.mo', $locale );
		}
	}

	/**
	 * Crea o actualiza la portada en cada idioma de Polylang, enlazada como traducción de la de origen,
	 * y un menú «Principal (idioma)» con los enlaces a sus secciones.
	 *
	 * @return string[] Líneas para el resultado.
	 */
	private function traducir_portada( int $inicio ): array {
		$resultado = array();
		$base      = function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $inicio ) : '';
		if ( '' === $base ) {
			$base = (string) pll_default_language();
			pll_set_post_language( $inicio, $base );
		}
		$traducciones          = function_exists( 'pll_get_post_translations' ) ? (array) pll_get_post_translations( $inicio ) : array();
		$traducciones[ $base ] = $inicio;
		$locale_actual         = determine_locale();

		foreach ( $this->otros_idiomas( $inicio ) as $codigo => $idioma ) {
			self::cargar_traducciones( $idioma[1] );
			self::$idioma = $codigo;
			$titulo       = __( 'Inicio', 'decolores' );
			$contenido    = $this->contenido_portada();
			$secciones    = self::menu_secciones();
			$menu_nombre  = sprintf( 'Principal (%s)', $idioma[0] );
			self::$idioma = '';
			self::cargar_traducciones( $locale_actual );

			$id        = (int) ( $traducciones[ $codigo ] ?? 0 );
			$sin_tocar = false;
			if ( $id && get_post( $id ) && self::editada( $id ) && empty( $_POST['idiomas_editadas'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification -- comprobado en configurar().
				/* translators: %s: idioma */
				$resultado[] = sprintf( __( 'Portada en %s sin tocar: tiene cambios hechos a mano.', 'decolores' ), $idioma[0] );
				$hecho     = $id;
				$sin_tocar = true;
			} elseif ( $id && get_post( $id ) ) {
				delete_post_meta( $id, '_elementor_edit_mode' );
				$hecho = wp_update_post( array( 'ID' => $id, 'post_content' => $contenido ), true );
			} else {
				$hecho = wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_title'   => $titulo,
						'post_content' => $contenido,
					),
					true
				);
				$id    = is_wp_error( $hecho ) ? 0 : (int) $hecho;
			}
			if ( is_wp_error( $hecho ) || ! $id ) {
				/* translators: 1: idioma, 2: motivo */
				$resultado[] = sprintf( __( 'No se ha podido hacer la portada en %1$s: %2$s', 'decolores' ), $idioma[0], is_wp_error( $hecho ) ? $hecho->get_error_message() : '' );
				continue;
			}
			pll_set_post_language( $id, $codigo );
			$traducciones[ $codigo ] = $id;
			update_post_meta( $id, '_kad_post_layout', 'fullwidth' );
			update_post_meta( $id, '_kad_post_title', 'hide' );
			update_post_meta( $id, '_kad_post_content_style', 'unboxed' );
			update_post_meta( $id, '_kad_post_vertical_padding', 'hide' );
			if ( ! $sin_tocar ) {
				self::marcar_hecha( $id );
				/* translators: %s: idioma */
				$resultado[] = sprintf( __( 'Portada en %s hecha.', 'decolores' ), $idioma[0] );
			}

			// Menú del idioma, con enlaces a las secciones de su portada.
			$menu    = wp_get_nav_menu_object( $menu_nombre );
			$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_nombre );
			if ( is_wp_error( $menu_id ) || ! $menu_id ) {
				continue;
			}
			// Cada sección se reconoce por su ancla (#movimiento…): si ya está en el menú se actualiza su enlace y
			// se quitan las repetidas, aunque la dirección de la portada haya cambiado entre una vez y otra.
			$ya = array();
			foreach ( (array) wp_get_nav_menu_items( (int) $menu_id ) as $item ) {
				if ( 'custom' !== ( $item->type ?? '' ) ) {
					continue;
				}
				$fragmento = (string) wp_parse_url( (string) ( $item->url ?? '' ), PHP_URL_FRAGMENT );
				if ( '' === $fragmento && empty( $item->menu_item_parent ) && self::es_portada( (string) ( $item->url ?? '' ) ) ) {
					wp_delete_post( (int) $item->ID, true ); // El enlace «Inicio» de versiones anteriores.
					continue;
				}
				$clave = '' !== $fragmento ? '#' . $fragmento : null;
				if ( null === $clave || ! isset( $secciones[ $clave ] ) ) {
					continue;
				}
				if ( isset( $ya[ $clave ] ) ) {
					wp_delete_post( (int) $item->ID, true );
					continue;
				}
				$ya[ $clave ] = $item;
			}
			$portada = function_exists( 'pll_home_url' ) ? (string) pll_home_url( $codigo ) : home_url( '/' );
			foreach ( $secciones as $ancla => $nombre ) {
				$url  = untrailingslashit( $portada ) . '/' . $ancla;
				$item = $ya[ $ancla ] ?? null;
				wp_update_nav_menu_item(
					(int) $menu_id,
					$item ? (int) $item->ID : 0,
					array(
						'menu-item-position' => $item ? (int) $item->menu_order : 0,
						'menu-item-title'    => $nombre,
						'menu-item-url'      => $url,
						'menu-item-type'     => 'custom',
						'menu-item-status'   => 'publish',
					)
				);
			}
			self::ordenar_secciones( (int) $menu_id, $portada );
			self::boton_palancas( (int) $menu_id, $codigo );
			self::selector_idioma( (int) $menu_id );
			self::asignar_cabecera( (int) $menu_id, $codigo, $this->ubicaciones_cabecera() );
			/* translators: %s: nombre del menú */
			$resultado[] = sprintf( __( 'Menú «%s» listo y puesto en la cabecera de su idioma.', 'decolores' ), $menu_nombre );
		}
		pll_save_post_translations( $traducciones );
		return $resultado;
	}

	/**
	 * Contenido del patrón «Inicio», generado ahora para que lleve los enlaces y datos recién guardados.
	 */
	private function contenido_portada(): string {
		ob_start();
		include dirname( __DIR__ ) . '/patterns/inicio.php';
		return (string) ob_get_clean();
	}

	/**
	 * Ubicaciones de la cabecera de escritorio y de móvil de Kadence; si el tema padre las llama
	 * de otra forma, la primera que haya.
	 *
	 * @return string[]
	 */
	private function ubicaciones_cabecera(): array {
		$ubicaciones = array_keys( get_registered_nav_menus() );
		$destino     = array_values( array_intersect( array( 'primary', 'mobile' ), $ubicaciones ) );
		return $destino ? $destino : array_slice( $ubicaciones, 0, 1 );
	}

	/**
	 * Añade al menú elegido (o a uno nuevo) los enlaces a las secciones de la portada que no tenga
	 * y, si se pide, lo pone en la cabecera.
	 *
	 * @return string[] Líneas para el resultado.
	 */
	private function completar_menu( int $menu_id, bool $cabecera ): array {
		$resultado = array();
		$menu      = $menu_id ? wp_get_nav_menu_object( $menu_id ) : false;
		if ( ! $menu ) {
			$existente = wp_get_nav_menu_object( self::MENU );
			$nuevo     = $existente ? (int) $existente->term_id : wp_create_nav_menu( self::MENU );
			if ( is_wp_error( $nuevo ) || ! $nuevo ) {
				return array( __( 'No se ha podido crear el menú «Principal».', 'decolores' ) );
			}
			if ( ! $existente ) {
				$resultado[] = __( 'Menú «Principal» creado.', 'decolores' );
			}
			$menu = wp_get_nav_menu_object( (int) $nuevo );
			if ( ! $menu ) {
				return $resultado;
			}
		}
		$menu_id = (int) $menu->term_id;

		$ya = array();
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( 'custom' === ( $item->type ?? '' ) && empty( $item->menu_item_parent ) && self::es_portada( (string) ( $item->url ?? '' ) ) ) {
				wp_delete_post( (int) $item->ID, true ); // El enlace «Inicio» de versiones anteriores: lo hace el logotipo.
				continue;
			}
			if ( isset( $item->url ) ) {
				$ya[] = untrailingslashit( (string) $item->url );
				$fragmento = '#' . (string) wp_parse_url( (string) $item->url, PHP_URL_FRAGMENT );
				$antiguos  = self::nombres_antiguos();
				$nuevos    = self::menu_secciones();
				if ( isset( $antiguos[ $fragmento ], $nuevos[ $fragmento ] ) && in_array( trim( (string) $item->title ), $antiguos[ $fragmento ], true ) ) {
					wp_update_post( array( 'ID' => (int) $item->ID, 'post_title' => $nuevos[ $fragmento ] ) );
				}
			}
		}
		$anadidas = 0;
		foreach ( self::menu_secciones() as $ancla => $titulo ) {
			$url = home_url( '/' . $ancla );
			if ( in_array( untrailingslashit( $url ), $ya, true ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'  => $titulo,
					'menu-item-url'    => $url,
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
				)
			);
			++$anadidas;
		}
		self::ordenar_secciones( $menu_id, home_url( '/' ) );
		if ( self::boton_palancas( $menu_id, self::polylang() ? (string) pll_default_language() : '' ) ) {
			$resultado[] = __( 'Botón «Palancas» puesto en el menú.', 'decolores' );
		}
		self::selector_idioma( $menu_id );
		/* translators: 1: número de secciones, 2: nombre del menú */
		$resultado[] = sprintf( _n( '%1$d sección añadida al menú «%2$s».', '%1$d secciones añadidas al menú «%2$s».', $anadidas, 'decolores' ), $anadidas, $menu->name );

		if ( $cabecera ) {
			$asignadas = (array) get_theme_mod( 'nav_menu_locations', array() );
			foreach ( $this->ubicaciones_cabecera() as $ubicacion ) {
				$asignadas[ $ubicacion ] = $menu_id;
			}
			set_theme_mod( 'nav_menu_locations', $asignadas );
			if ( self::polylang() ) {
				self::asignar_cabecera( $menu_id, (string) pll_default_language(), $this->ubicaciones_cabecera() );
			}
			/* translators: %s: nombre del menú */
			$resultado[] = sprintf( __( 'Menú «%s» puesto en la cabecera.', 'decolores' ), $menu->name );
		}
		return $resultado;
	}

	/**
	 * Pone los enlaces a las secciones de la portada en el orden de menu_secciones(), en los mismos huecos que
	 * ocupaban: el resto de elementos del menú no se mueve.
	 */
	private static function ordenar_secciones( int $menu_id, string $portada ): void {
		$base   = untrailingslashit( $portada );
		$orden  = array_flip( array_keys( self::menu_secciones() ) );
		$items  = array();
		$huecos = array();
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( 'custom' !== ( $item->type ?? '' ) || ! empty( $item->menu_item_parent ) ) {
				continue;
			}
			$url   = untrailingslashit( (string) ( $item->url ?? '' ) );
			$clave = $url === $base ? '' : ( str_starts_with( $url, $base . '/#' ) ? substr( $url, strlen( $base ) + 1 ) : null );
			if ( null === $clave || ! isset( $orden[ $clave ] ) || isset( $items[ $clave ] ) ) {
				continue;
			}
			$items[ $clave ] = $item;
			$huecos[]        = (int) $item->menu_order;
		}
		sort( $huecos );
		uksort( $items, static fn( string $a, string $b ): int => $orden[ $a ] <=> $orden[ $b ] );
		foreach ( array_values( $items ) as $i => $item ) {
			if ( (int) $item->menu_order !== $huecos[ $i ] ) {
				wp_update_post( array( 'ID' => (int) $item->ID, 'menu_order' => $huecos[ $i ] ) );
			}
		}
	}

	/**
	 * Clase que crea la página «Palancas» (de decolores-mundo o de decolores-palancas), o '' si no hay ninguno.
	 */
	private static function clase_palancas(): string {
		foreach ( array( '\\DeColores\\Mundo\\Pagina', '\\DeColores\\Palancas\\Pagina' ) as $clase ) {
			if ( class_exists( $clase ) && method_exists( $clase, 'hacer' ) && method_exists( $clase, 'id' ) ) {
				return $clase;
			}
		}
		return '';
	}

	/**
	 * Pone al final del menú el botón «Palancas» (la página del idioma), si la página existe y no está ya.
	 */
	private static function boton_palancas( int $menu_id, string $idioma ): bool {
		$clase = self::clase_palancas();
		$id    = '' !== $clase ? (int) call_user_func( array( $clase, 'id' ) ) : 0;
		if ( $id && '' !== $idioma && function_exists( 'pll_get_post' ) ) {
			$id = (int) pll_get_post( $id, $idioma );
		}
		if ( ! $id || 'publish' !== get_post_status( $id ) ) {
			return false;
		}
		foreach ( (array) wp_get_nav_menu_items( $menu_id ) as $item ) {
			if ( 'post_type' === ( $item->type ?? '' ) && (int) $item->object_id === $id ) {
				return false;
			}
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $id,
				'menu-item-type'      => 'post_type',
				'menu-item-classes'   => 'dc-menu-boton',
				'menu-item-status'    => 'publish',
			)
		);
		return true;
	}

	/**
	 * Con Polylang, cada idioma tiene su menú en la cabecera: se guarda donde lo guarda Polylang
	 * (opción «polylang», nav_menus → tema → ubicación → idioma), lo mismo que hace su pantalla de ubicaciones.
	 *
	 * @param string[] $ubicaciones Ubicaciones de la cabecera.
	 */
	private static function asignar_cabecera( int $menu_id, string $idioma, array $ubicaciones ): void {
		$opciones = get_option( 'polylang' );
		if ( '' === $idioma || ! is_array( $opciones ) ) {
			return;
		}
		$tema = get_stylesheet();
		foreach ( $ubicaciones as $ubicacion ) {
			$opciones['nav_menus'][ $tema ][ $ubicacion ][ $idioma ] = $menu_id;
		}
		update_option( 'polylang', $opciones );
	}

	/**
	 * ¿La dirección es la de una portada (de cualquier idioma)?
	 */
	private static function es_portada( string $url ): bool {
		$url      = untrailingslashit( $url );
		$portadas = array( untrailingslashit( home_url( '/' ) ) );
		if ( function_exists( 'pll_languages_list' ) && function_exists( 'pll_home_url' ) ) {
			foreach ( (array) pll_languages_list( array( 'fields' => 'slug' ) ) as $codigo ) {
				$portadas[] = untrailingslashit( (string) pll_home_url( (string) $codigo ) );
			}
		}
		return in_array( $url, $portadas, true );
	}

	/**
	 * Con Polylang, el selector de idioma (solo banderas) al final del menú: se añade si no está y se pone el último.
	 * Es el elemento de menú de Polylang: enlace «#pll_switcher» con sus opciones en el metadato _pll_menu_item.
	 */
	private static function selector_idioma( int $menu_id ): void {
		if ( ! self::polylang() ) {
			return;
		}
		$items    = (array) wp_get_nav_menu_items( $menu_id );
		$selector = null;
		$ultimo   = 0;
		foreach ( $items as $item ) {
			$ultimo = max( $ultimo, (int) $item->menu_order );
			if ( '#pll_switcher' === ( $item->url ?? '' ) ) {
				$selector = $item;
			}
		}
		if ( $selector ) {
			if ( (int) $selector->menu_order < $ultimo ) {
				wp_update_post( array( 'ID' => (int) $selector->ID, 'menu_order' => $ultimo + 1 ) );
			}
			return;
		}
		$id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'  => __( 'Idiomas', 'decolores' ),
				'menu-item-url'    => '#pll_switcher',
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			)
		);
		if ( ! is_wp_error( $id ) && $id ) {
			update_post_meta(
				(int) $id,
				'_pll_menu_item',
				array(
					'hide_if_no_translation' => 0,
					'hide_current'           => 0,
					'force_home'             => 0,
					'show_flags'             => 1,
					'show_names'             => 0,
					'dropdown'               => 0,
				)
			);
		}
	}
}
