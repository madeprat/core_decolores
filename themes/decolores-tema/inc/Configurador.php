<?php
/**
 * Asistente de configuración: asigna a cada sección una página (existente o nueva, con su patrón),
 * pone Inicio como portada y añade las secciones a un menú de la cabecera.
 * Nunca borra ni cambia el contenido de páginas o menús que ya existen.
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

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::ACCION, array( $this, 'configurar' ) );
		add_action( 'admin_notices', array( $this, 'aviso' ) );
	}

	/**
	 * Secciones del mapa del sitio (D-15): ruta => [título, patrón].
	 *
	 * @return array<string,array{0:string,1:string}>
	 */
	public static function secciones(): array {
		return array(
			'inicio'        => array( __( 'Inicio', 'decolores' ), 'decolores/inicio' ),
			'el-movimiento' => array( __( 'El Movimiento', 'decolores' ), 'decolores/el-movimiento' ),
			'precursillo'   => array( __( 'Precursillo', 'decolores' ), 'decolores/precursillo' ),
			'postcursillo'  => array( __( 'Postcursillo', 'decolores' ), 'decolores/postcursillo' ),
			'actualidad'    => array( __( 'Actualidad', 'decolores' ), 'decolores/actualidad' ),
		);
	}

	/**
	 * Página de una sección: la asignada en el asistente o, si no hay, la que tiene esa ruta. 0 si no hay ninguna.
	 */
	public static function pagina_de( string $ruta ): int {
		$asignadas = (array) get_theme_mod( self::MOD, array() );
		$id        = absint( $asignadas[ $ruta ] ?? 0 );
		if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
			return $id;
		}
		$pagina = get_page_by_path( $ruta, OBJECT, 'page' );
		return $pagina instanceof \WP_Post && 'trash' !== $pagina->post_status ? (int) $pagina->ID : 0;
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

	private function faltan_paginas(): bool {
		foreach ( array_keys( self::secciones() ) as $ruta ) {
			if ( ! self::pagina_de( $ruta ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Aviso en el escritorio y en Temas mientras alguna sección no tenga página.
	 */
	public function aviso(): void {
		$pantalla = get_current_screen();
		if ( ! $pantalla || ! in_array( $pantalla->id, array( 'dashboard', 'themes' ), true ) || ! $this->puede() || ! $this->faltan_paginas() ) {
			return;
		}
		printf(
			'<div class="notice notice-info"><p>%s <a class="button button-primary" href="%s">%s</a></p></div>',
			esc_html__( 'El tema De Colores puede crear las páginas de las secciones y el menú principal.', 'decolores' ),
			esc_url( admin_url( 'themes.php?page=' . self::PAGINA ) ),
			esc_html__( 'Configurar', 'decolores' )
		);
	}

	/**
	 * Páginas que se pueden elegir para una sección.
	 *
	 * @return \WP_Post[]
	 */
	private function paginas(): array {
		return get_pages(
			array(
				'post_status' => 'publish,draft,private',
				'sort_column' => 'post_title',
			)
		);
	}

	public function pantalla(): void {
		if ( ! $this->puede() ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ) );
		}
		$clave     = 'decolores_configurar_' . get_current_user_id();
		$resultado = get_transient( $clave );
		delete_transient( $clave );
		$portada  = (int) get_option( 'page_on_front' );
		$paginas  = $this->paginas();
		$menus    = wp_get_nav_menus();
		$cabecera = $this->ubicaciones_cabecera();
		$en_cab   = $cabecera ? (int) ( get_nav_menu_locations()[ $cabecera[0] ] ?? 0 ) : 0;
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
			<p><?php esc_html_e( 'Elige qué página corresponde a cada sección: una que ya exista o una nueva, que se crea con el diseño de la sección. El contenido de las páginas existentes no se toca. Se puede usar tantas veces como se quiera.', 'decolores' ); ?></p>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION ); ?>">
				<?php wp_nonce_field( self::ACCION ); ?>
				<table class="form-table" role="presentation">
					<?php foreach ( self::secciones() as $ruta => $seccion ) : ?>
						<?php $actual = self::pagina_de( $ruta ); ?>
						<tr>
							<th scope="row"><label for="decolores-<?php echo esc_attr( $ruta ); ?>"><?php echo esc_html( $seccion[0] ); ?></label></th>
							<td>
								<select id="decolores-<?php echo esc_attr( $ruta ); ?>" name="secciones[<?php echo esc_attr( $ruta ); ?>]">
									<?php /* translators: %s: título de la sección */ ?>
									<option value="0"><?php echo esc_html( sprintf( __( 'Crear página nueva «%s»', 'decolores' ), $seccion[0] ) ); ?></option>
									<?php foreach ( $paginas as $p ) : ?>
										<option value="<?php echo esc_attr( (string) $p->ID ); ?>" <?php selected( $actual, $p->ID ); ?>><?php echo esc_html( ( '' !== $p->post_title ? $p->post_title : '#' . $p->ID ) . ' — /' . $p->post_name . '/' ); ?></option>
									<?php endforeach; ?>
								</select>
								<?php if ( $actual ) : ?>
									<a href="<?php echo esc_url( (string) get_permalink( $actual ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ver', 'decolores' ); ?></a>
									<?php echo $actual === $portada ? ' · ' . esc_html__( 'Portada', 'decolores' ) : ''; ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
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
							<p class="description"><?php esc_html_e( 'Se añaden al final del menú las secciones que no tenga; lo que ya tiene no se toca. Después se ordena arrastrando en Apariencia → Menús.', 'decolores' ); ?></p>
							<p><label><input type="checkbox" name="cabecera" value="1" checked> <?php esc_html_e( 'Poner este menú en la cabecera (escritorio y móvil)', 'decolores' ); ?></label></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Portada', 'decolores' ); ?></th>
						<td><label><input type="checkbox" name="portada" value="1"> <?php esc_html_e( 'Usar la página de «Inicio» como portada de la web', 'decolores' ); ?></label></td>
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

		$elegidas  = isset( $_POST['secciones'] ) && is_array( $_POST['secciones'] ) ? array_map( 'absint', wp_unslash( $_POST['secciones'] ) ) : array();
		$resultado = array();
		$asignadas = array();

		foreach ( self::secciones() as $ruta => $seccion ) {
			$id = absint( $elegidas[ $ruta ] ?? 0 );
			if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
				$asignadas[ $ruta ] = $id;
				continue;
			}
			$existente = get_page_by_path( $ruta, OBJECT, 'page' );
			if ( $existente instanceof \WP_Post && 'trash' !== $existente->post_status ) {
				$asignadas[ $ruta ] = (int) $existente->ID;
				continue;
			}
			$nueva = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $seccion[0],
					'post_name'    => $ruta,
					'post_content' => $this->contenido_patron( $seccion[1] ),
				),
				true
			);
			if ( is_wp_error( $nueva ) ) {
				/* translators: 1: título de la página, 2: motivo */
				$resultado[] = sprintf( __( 'No se ha podido crear «%1$s»: %2$s', 'decolores' ), $seccion[0], $nueva->get_error_message() );
				continue;
			}
			$asignadas[ $ruta ] = (int) $nueva;
			/* translators: %s: título de la página */
			$resultado[] = sprintf( __( 'Página «%s» creada.', 'decolores' ), $seccion[0] );
		}
		set_theme_mod( self::MOD, $asignadas );
		$resultado[] = __( 'Páginas de las secciones guardadas.', 'decolores' );

		if ( ! empty( $_POST['portada'] ) && isset( $asignadas['inicio'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $asignadas['inicio'] );
			if ( (int) get_option( 'page_for_posts' ) === $asignadas['inicio'] ) {
				update_option( 'page_for_posts', 0 );
			}
			$resultado[] = __( '«Inicio» es ahora la portada.', 'decolores' );
		}

		$menu = isset( $_POST['menu'] ) ? (int) $_POST['menu'] : -1;
		if ( $menu >= 0 ) {
			$resultado = array_merge( $resultado, $this->completar_menu( $menu, $asignadas, ! empty( $_POST['cabecera'] ) ) );
		}

		set_transient( 'decolores_configurar_' . get_current_user_id(), $resultado, 5 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=' . self::PAGINA ) );
		exit;
	}

	private function contenido_patron( string $nombre ): string {
		$patron = \WP_Block_Patterns_Registry::get_instance()->get_registered( $nombre );
		return is_array( $patron ) ? (string) ( $patron['content'] ?? '' ) : '';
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
	 * Añade al menú elegido (o a uno nuevo) las secciones que no tenga y, si se pide, lo pone en la cabecera.
	 *
	 * @param int               $menu_id  Menú existente, o 0 para crear «Principal».
	 * @param array<string,int> $paginas  Ruta => ID de las páginas de las secciones.
	 * @param bool              $cabecera Ponerlo en la cabecera.
	 * @return string[] Líneas para el resultado.
	 */
	private function completar_menu( int $menu_id, array $paginas, bool $cabecera ): array {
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
			if ( isset( $item->object, $item->object_id ) && 'page' === $item->object ) {
				$ya[] = (int) $item->object_id;
			}
		}
		$anadidas = 0;
		foreach ( array_keys( self::secciones() ) as $ruta ) {
			if ( empty( $paginas[ $ruta ] ) || in_array( $paginas[ $ruta ], $ya, true ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $paginas[ $ruta ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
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
