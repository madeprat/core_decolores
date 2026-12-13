<?php
/**
 * Asistente de configuración: crea las páginas de las secciones con sus patrones,
 * pone Inicio como portada y crea el menú «Principal» en la cabecera.
 * Nunca borra ni cambia páginas o menús que ya existen.
 *
 * @package DeColores\Tema
 */

namespace DeColores\Tema;

defined( 'ABSPATH' ) || exit;

final class Configurador {

	public const PAGINA = 'decolores-configurar';
	private const ACCION = 'decolores_configurar';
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

	private function pagina_existente( string $ruta ): ?\WP_Post {
		$pagina = get_page_by_path( $ruta, OBJECT, 'page' );
		return $pagina instanceof \WP_Post && 'trash' !== $pagina->post_status ? $pagina : null;
	}

	private function faltan_paginas(): bool {
		foreach ( array_keys( self::secciones() ) as $ruta ) {
			if ( ! $this->pagina_existente( $ruta ) ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Aviso en el escritorio y en Temas mientras falte alguna página de las secciones.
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

	public function pantalla(): void {
		if ( ! $this->puede() ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ) );
		}
		$resultado = get_transient( 'decolores_configurar_' . get_current_user_id() );
		delete_transient( 'decolores_configurar_' . get_current_user_id() );
		$portada = (int) get_option( 'page_on_front' );
		$menu    = wp_get_nav_menu_object( self::MENU );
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
			<p><?php esc_html_e( 'Crea lo que falte de la estructura de la web. Lo que ya existe no se toca: ni las páginas, ni sus textos, ni los menús. Se puede usar tantas veces como se quiera.', 'decolores' ); ?></p>

			<table class="widefat striped" style="max-width:720px">
				<thead><tr><th><?php esc_html_e( 'Página', 'decolores' ); ?></th><th><?php esc_html_e( 'Estado', 'decolores' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( self::secciones() as $ruta => $seccion ) : ?>
					<?php $pagina = $this->pagina_existente( $ruta ); ?>
					<tr>
						<td><?php echo esc_html( $seccion[0] ); ?> <code>/<?php echo esc_html( $ruta ); ?>/</code></td>
						<td>
							<?php if ( $pagina ) : ?>
								<a href="<?php echo esc_url( (string) get_edit_post_link( $pagina->ID ) ); ?>"><?php esc_html_e( 'Ya existe', 'decolores' ); ?></a>
								<?php echo $pagina->ID === $portada ? ' · ' . esc_html__( 'Portada', 'decolores' ) : ''; ?>
							<?php else : ?>
								<?php esc_html_e( 'Falta', 'decolores' ); ?>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<td><?php esc_html_e( 'Menú «Principal»', 'decolores' ); ?></td>
					<td><?php echo $menu ? esc_html__( 'Ya existe', 'decolores' ) : esc_html__( 'Falta', 'decolores' ); ?></td>
				</tr>
				</tbody>
			</table>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:20px">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION ); ?>">
				<?php wp_nonce_field( self::ACCION ); ?>
				<p><label><input type="checkbox" name="paginas" value="1" checked> <?php esc_html_e( 'Crear las páginas que faltan, con el patrón de su sección', 'decolores' ); ?></label></p>
				<p><label><input type="checkbox" name="portada" value="1"> <?php esc_html_e( 'Usar «Inicio» como portada de la web', 'decolores' ); ?></label></p>
				<p><label><input type="checkbox" name="menu" value="1" checked> <?php esc_html_e( 'Crear el menú «Principal» con las secciones y ponerlo en la cabecera (el menú actual se conserva en Apariencia → Menús)', 'decolores' ); ?></label></p>
				<?php submit_button( __( 'Configurar', 'decolores' ) ); ?>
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
		$paginas   = array();

		foreach ( self::secciones() as $ruta => $seccion ) {
			$existente = $this->pagina_existente( $ruta );
			if ( $existente ) {
				$paginas[ $ruta ] = $existente->ID;
				continue;
			}
			if ( empty( $_POST['paginas'] ) ) {
				continue;
			}
			$id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => $seccion[0],
					'post_name'    => $ruta,
					'post_content' => $this->contenido_patron( $seccion[1] ),
				),
				true
			);
			if ( is_wp_error( $id ) ) {
				/* translators: 1: título de la página, 2: motivo */
				$resultado[] = sprintf( __( 'No se ha podido crear «%1$s»: %2$s', 'decolores' ), $seccion[0], $id->get_error_message() );
				continue;
			}
			$paginas[ $ruta ] = (int) $id;
			/* translators: %s: título de la página */
			$resultado[] = sprintf( __( 'Página «%s» creada.', 'decolores' ), $seccion[0] );
		}

		if ( ! empty( $_POST['portada'] ) && isset( $paginas['inicio'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $paginas['inicio'] );
			$resultado[] = __( '«Inicio» es ahora la portada.', 'decolores' );
		}

		if ( ! empty( $_POST['menu'] ) ) {
			$resultado = array_merge( $resultado, $this->menu_principal( $paginas ) );
		}

		if ( ! $resultado ) {
			$resultado[] = __( 'No había nada que hacer.', 'decolores' );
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
	 * Crea el menú «Principal» (o lo completa) y lo pone en la cabecera.
	 *
	 * @param array<string,int> $paginas Ruta => ID de las páginas de las secciones.
	 * @return string[] Líneas para el resultado.
	 */
	private function menu_principal( array $paginas ): array {
		$resultado = array();
		$menu      = wp_get_nav_menu_object( self::MENU );
		$menu_id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( self::MENU );
		if ( is_wp_error( $menu_id ) || ! $menu_id ) {
			return array( __( 'No se ha podido crear el menú «Principal».', 'decolores' ) );
		}
		$menu_id = (int) $menu_id;
		if ( ! $menu ) {
			$resultado[] = __( 'Menú «Principal» creado.', 'decolores' );
		}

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
		if ( $anadidas ) {
			/* translators: %d: número de páginas */
			$resultado[] = sprintf( _n( '%d página añadida al menú.', '%d páginas añadidas al menú.', $anadidas, 'decolores' ), $anadidas );
		}

		// Cabecera de escritorio y de móvil de Kadence; si el tema padre las llama de otra forma, la primera que haya.
		$ubicaciones = array_keys( get_registered_nav_menus() );
		$destino     = array_values( array_intersect( array( 'primary', 'mobile' ), $ubicaciones ) );
		if ( ! $destino && $ubicaciones ) {
			$destino = array( $ubicaciones[0] );
		}
		if ( $destino ) {
			$asignadas = (array) get_theme_mod( 'nav_menu_locations', array() );
			foreach ( $destino as $ubicacion ) {
				$asignadas[ $ubicacion ] = $menu_id;
			}
			set_theme_mod( 'nav_menu_locations', $asignadas );
			$resultado[] = __( 'Menú «Principal» puesto en la cabecera.', 'decolores' );
		}
		return $resultado;
	}
}
