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
		);
	}

	/**
	 * Secciones de la portada que van al menú: ancla => título.
	 *
	 * @return array<string,string>
	 */
	public static function menu_secciones(): array {
		return array(
			''              => __( 'Inicio', 'decolores' ),
			'#movimiento'   => __( 'El Movimiento', 'decolores' ),
			'#precursillo'  => __( 'Precursillo', 'decolores' ),
			'#postcursillo' => __( 'Postcursillo', 'decolores' ),
			'#actualidad'   => __( 'Actualidad', 'decolores' ),
			'#contacto'     => __( 'Contacto', 'decolores' ),
		);
	}

	/**
	 * Página elegida para una clave, o 0.
	 */
	public static function pagina_de( string $clave ): int {
		$asignadas = (array) get_theme_mod( self::MOD, array() );
		$id        = absint( $asignadas[ $clave ] ?? 0 );
		return $id && 'page' === get_post_type( $id ) && 'publish' === get_post_status( $id ) ? $id : 0;
	}

	/**
	 * Dirección de un «Leer más»: la página elegida o el ancla de su sección en la portada.
	 */
	public static function enlace( string $clave ): string {
		$id = self::pagina_de( $clave );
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
		if ( $this->portada_hecha() && ! $this->portada_antigua() ) {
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
							<p><label><input type="checkbox" name="diseno" value="1" <?php checked( ! $this->portada_hecha() || $this->portada_antigua() ); ?>> <?php esc_html_e( 'Poner en ella el diseño De Colores con todas las secciones. Si la página ya tenía contenido, se sustituye; la versión anterior queda en sus revisiones.', 'decolores' ); ?></label></p>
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
									<option value="0"><?php esc_html_e( '— Ninguna: lleva a la sección —', 'decolores' ); ?></option>
									<?php $this->opciones( $paginas, self::pagina_de( $clave_enlace ) ); ?>
								</select>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>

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
							<p class="description"><?php esc_html_e( 'Se añaden los enlaces a las secciones de la portada (Inicio, El Movimiento, Precursillo, Postcursillo, Actualidad y Contacto) que el menú no tenga; lo demás no se toca. Después se ordena arrastrando en Apariencia → Menús.', 'decolores' ); ?></p>
							<p><label><input type="checkbox" name="cabecera" value="1" checked> <?php esc_html_e( 'Poner este menú en la cabecera (escritorio y móvil)', 'decolores' ); ?></label></p>
						</td>
					</tr>
				</table>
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

		$menu = isset( $_POST['menu'] ) ? (int) $_POST['menu'] : -1;
		if ( $menu >= 0 ) {
			$resultado = array_merge( $resultado, $this->completar_menu( $menu, ! empty( $_POST['cabecera'] ) ) );
		}

		set_transient( 'decolores_configurar_' . get_current_user_id(), $resultado, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=' . self::PAGINA ) );
		exit;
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
			if ( isset( $item->url ) ) {
				$ya[] = untrailingslashit( (string) $item->url );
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
		/* translators: 1: número de secciones, 2: nombre del menú */
		$resultado[] = sprintf( _n( '%1$d sección añadida al menú «%2$s».', '%1$d secciones añadidas al menú «%2$s».', $anadidas, 'decolores' ), $anadidas, $menu->name );

		if ( $cabecera ) {
			$asignadas = (array) get_theme_mod( 'nav_menu_locations', array() );
			foreach ( $this->ubicaciones_cabecera() as $ubicacion ) {
				$asignadas[ $ubicacion ] = $menu_id;
			}
			set_theme_mod( 'nav_menu_locations', $asignadas );
			/* translators: %s: nombre del menú */
			$resultado[] = sprintf( __( 'Menú «%s» puesto en la cabecera.', 'decolores' ), $menu->name );
		}
		return $resultado;
	}
}
