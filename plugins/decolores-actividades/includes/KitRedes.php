<?php
/**
 * Kit para redes: imagen y texto listos para publicar de cada Cursillo y actividad.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class KitRedes {

	public const PAGINA        = 'decolores-kit-redes';
	public const ACCION_IMAGEN = 'decolores_kit_imagen';
	public const PERMISO       = 'edit_others_posts';
	private const CARPETA      = 'decolores-kit';

	public function __construct( private Ajustes $ajustes ) {}

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::ACCION_IMAGEN, array( $this, 'servir_imagen' ) );
		add_action( 'add_meta_boxes_' . AlmacenTec::POST_TYPE, array( $this, 'recuadro' ) );
	}

	public function menu(): void {
		add_submenu_page(
			'edit.php?post_type=' . AlmacenTec::POST_TYPE,
			__( 'Kit para redes', 'decolores' ),
			__( 'Kit para redes', 'decolores' ),
			self::PERMISO,
			self::PAGINA,
			array( $this, 'pantalla' )
		);
	}

	/**
	 * Enlace al kit desde la pantalla de edición de cada evento.
	 */
	public function recuadro( \WP_Post $post ): void {
		if ( 'publish' !== $post->post_status ) {
			return;
		}
		add_meta_box(
			'decolores-kit-redes',
			__( 'Kit para redes', 'decolores' ),
			function () use ( $post ) {
				echo '<p>' . esc_html__( 'Imagen y texto listos para publicar en Facebook, Instagram y WhatsApp.', 'decolores' ) . '</p>';
				printf( '<p><a class="button" href="%s">%s</a></p>', esc_url( $this->url_pantalla() . '#evento-' . $post->ID ), esc_html__( 'Abrir el kit', 'decolores' ) );
			},
			null,
			'side'
		);
	}

	private function url_pantalla(): string {
		return add_query_arg(
			array(
				'post_type' => AlmacenTec::POST_TYPE,
				'page'      => self::PAGINA,
			),
			admin_url( 'edit.php' )
		);
	}

	public function url_imagen( int $id, string $formato, bool $descargar ): string {
		return wp_nonce_url(
			add_query_arg(
				array(
					'action'    => self::ACCION_IMAGEN,
					'id'        => $id,
					'formato'   => $formato,
					'descargar' => $descargar ? 1 : 0,
				),
				admin_url( 'admin-post.php' )
			),
			self::ACCION_IMAGEN . '_' . $id
		);
	}

	/**
	 * Devuelve la imagen (vista previa o descarga). Se guarda en uploads/decolores-kit y se rehace
	 * solo cuando cambian los datos del evento o los colores.
	 */
	public function servir_imagen(): void {
		$id      = absint( $_GET['id'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Se comprueba abajo.
		$formato = sanitize_key( wp_unslash( $_GET['formato'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( ! current_user_can( self::PERMISO ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( self::ACCION_IMAGEN . '_' . $id );
		if ( ! isset( ImagenEvento::FORMATOS[ $formato ] ) || AlmacenTec::POST_TYPE !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
			wp_die( esc_html__( 'Esta imagen no existe.', 'decolores' ), 404 );
		}

		$generador = new ImagenEvento( DECOLORES_ACTIVIDADES_DIR . 'assets/fuentes' );
		if ( ! ImagenEvento::disponible() || ! $generador->fuentes_presentes() ) {
			wp_die( esc_html__( 'El servidor no puede generar imágenes (falta la extensión GD con FreeType de PHP). Pídeselo al hosting.', 'decolores' ), 500 );
		}

		$datos   = $this->datos_imagen( $id );
		$subidas = wp_upload_dir();
		$dir     = trailingslashit( $subidas['basedir'] ) . self::CARPETA;
		wp_mkdir_p( $dir );
		$huella  = substr( md5( wp_json_encode( $datos ) . DECOLORES_ACTIVIDADES_VERSION . (string) @filemtime( (string) $datos['foto'] ) ), 0, 10 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$archivo = sprintf( '%s/%d-%s-%s.jpg', $dir, $id, $formato, $huella );

		if ( ! is_readable( $archivo ) ) {
			foreach ( (array) glob( sprintf( '%s/%d-%s-*.jpg', $dir, $id, $formato ) ) as $viejo ) {
				wp_delete_file( (string) $viejo );
			}
			file_put_contents( $archivo, $generador->jpeg( $datos, $formato ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}

		$nombre = sanitize_title( get_the_title( $id ) ) . '-' . ( 'historia' === $formato ? 'estado' : 'publicacion' ) . '.jpg';
		header( 'Content-Type: image/jpeg' );
		header( 'Content-Length: ' . filesize( $archivo ) );
		header( 'Cache-Control: private, max-age=300' );
		if ( ! empty( $_GET['descargar'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			header( 'Content-Disposition: attachment; filename="' . $nombre . '"' );
		}
		readfile( $archivo ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		exit;
	}

	/**
	 * @return array<string,mixed>
	 */
	public function datos_imagen( int $id ): array {
		$e     = $this->evento( $id );
		$foto  = '';
		$miniatura = (int) get_post_thumbnail_id( $id );
		if ( $miniatura ) {
			$grande = image_get_intermediate_size( $miniatura, 'large' );
			$foto   = $grande && ! empty( $grande['path'] ) ? trailingslashit( wp_upload_dir()['basedir'] ) . $grande['path'] : (string) get_attached_file( $miniatura );
		}
		return array(
			'antetitulo'       => $e['antetitulo'],
			'titulo'           => $e['titulo'],
			'fechas'           => $e['fechas_largas'],
			'horario'          => $e['horario'],
			'lugar'            => $e['lugar'],
			'pie'              => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'web'              => untrailingslashit( (string) preg_replace( '#^https?://(www\.)?#', '', home_url() ) ),
			'principal'        => $this->ajustes->get( 'color_principal' ),
			'acento'           => $this->ajustes->get( 'color_acento' ),
			'anulado'          => $e['anulado'],
			'etiqueta_anulado' => mb_strtoupper( __( 'Anulado', 'decolores' ) ),
			'foto'             => $foto,
		);
	}

	/**
	 * Texto para copiar y pegar en las redes, desde la plantilla de los ajustes.
	 */
	public function texto( int $id ): string {
		$e         = $this->evento( $id );
		$plantilla = $this->ajustes->get( $e['es_cursillo'] ? 'texto_redes_cursillo' : 'texto_redes_actividad' );
		$texto     = Textos::rellenar_lineas(
			$plantilla,
			array(
				'titulo'  => $e['titulo'],
				'tipo'    => $e['es_cursillo'] ? mb_strtolower( $e['tipo'] ) : $e['tipo'],
				'fechas'  => $e['fechas'],
				'horario' => $e['horario'],
				'lugar'   => $e['lugar'],
				'resumen' => $e['resumen'],
				'enlace'  => (string) get_permalink( $id ),
			)
		);
		return $e['anulado'] ? mb_strtoupper( __( 'Anulado', 'decolores' ) ) . ': ' . $texto : $texto;
	}

	/**
	 * @return array{es_cursillo:bool,antetitulo:string,titulo:string,tipo:string,fechas:string,fechas_largas:string,horario:string,lugar:string,resumen:string,anulado:bool,inicio:string}
	 */
	private function evento( int $id ): array {
		$m           = fn( string $k ): string => (string) get_post_meta( $id, $k, true );
		$es_cursillo = AlmacenTec::ORIGEN_MCC === $m( AlmacenTec::META_ORIGEN ) || has_term( $this->ajustes->get( 'categoria' ), AlmacenTec::TAXONOMIA, $id );
		$inicio      = substr( $m( '_EventStartDate' ), 0, 10 );
		$fin         = substr( $m( '_EventEndDate' ), 0, 10 );
		$todo_dia    = in_array( $m( '_EventAllDay' ), array( 'yes', '1', 'true' ), true );
		$horario     = $todo_dia ? '' : substr( $m( '_EventStartDate' ), 11, 5 ) . ' – ' . substr( $m( '_EventEndDate' ), 11, 5 );

		if ( $es_cursillo ) {
			$tipo       = $m( AlmacenTec::META_TIPO );
			$antetitulo = implode( ' · ', array_filter( array( __( 'Cursillo de Cristiandad', 'decolores' ), $tipo ) ) );
		} else {
			$tipos      = wp_get_post_terms( $id, AlmacenTec::TAXONOMIA, array( 'fields' => 'names' ) );
			$tipo       = is_array( $tipos ) && $tipos ? (string) $tipos[0] : '';
			$antetitulo = $tipo;
		}

		$fechas = $inicio && $fin ? Fechas::intervalo( $inicio, $fin ) : '';
		return array(
			'es_cursillo'   => $es_cursillo,
			'antetitulo'    => $antetitulo,
			'titulo'        => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
			'tipo'          => $tipo,
			'fechas'        => $fechas,
			'fechas_largas' => $inicio && $inicio === $fin ? ucfirst( Fechas::larga( $inicio ) ) : $fechas,
			'horario'       => $horario,
			'lugar'         => function_exists( 'tribe_get_venue' ) ? html_entity_decode( (string) tribe_get_venue( $id ), ENT_QUOTES, 'UTF-8' ) : '',
			'resumen'       => (string) get_post_field( 'post_excerpt', $id ),
			'anulado'       => 'canceled' === $m( '_tribe_events_status' ),
			'inicio'        => $inicio,
		);
	}

	/**
	 * Próximos eventos publicados (Cursillos y actividades), anulados incluidos.
	 *
	 * @return int[]
	 */
	private function proximos(): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'        => AlmacenTec::POST_TYPE,
					'post_status'      => 'publish',
					'fields'           => 'ids',
					'posts_per_page'   => 20,
					'no_found_rows'    => true,
					'suppress_filters' => true,
					'meta_query'       => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
						'fin' => array(
							'key'     => '_EventEndDate',
							'value'   => current_datetime()->format( 'Y-m-d H:i:s' ),
							'compare' => '>=',
							'type'    => 'DATETIME',
						),
						'inicio' => array(
							'key'  => '_EventStartDate',
							'type' => 'DATETIME',
						),
					),
					'orderby'          => 'inicio',
					'order'            => 'ASC',
				)
			)
		);
	}

	public function pantalla(): void {
		if ( ! current_user_can( self::PERMISO ) ) {
			return;
		}
		wp_enqueue_script( 'decolores-kit-redes', DECOLORES_ACTIVIDADES_URL . 'assets/js/kit-redes.js', array(), DECOLORES_ACTIVIDADES_VERSION, true );
		$ids        = $this->proximos();
		$disponible = ImagenEvento::disponible() && ( new ImagenEvento( DECOLORES_ACTIVIDADES_DIR . 'assets/fuentes' ) )->fuentes_presentes();
		?>
		<div class="wrap decolores-kit">
			<h1><?php esc_html_e( 'Kit para redes', 'decolores' ); ?></h1>
			<p class="description" style="max-width:760px"><?php esc_html_e( 'Para cada Cursillo y actividad: una imagen para publicación (Instagram y Facebook), otra para estados de WhatsApp e historias, y un texto con el enlace a su página. Descarga, copia y publica. Si cambia algo del evento, la imagen y el texto se actualizan solos.', 'decolores' ); ?></p>
			<?php if ( ! $disponible ) : ?>
				<div class="notice notice-error inline"><p><?php esc_html_e( 'El servidor no puede generar imágenes (falta la extensión GD con FreeType de PHP). Pídeselo al hosting. Los textos sí funcionan.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! $ids ) : ?>
				<p><?php esc_html_e( 'No hay Cursillos ni actividades próximos.', 'decolores' ); ?></p>
			<?php endif; ?>
			<style>
				.decolores-kit__evento{display:grid;grid-template-columns:200px 1fr;gap:24px;background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px;margin:16px 0;max-width:1100px}
				.decolores-kit__evento img{width:200px;height:auto;border-radius:6px;display:block;background:#f0f0f1}
				.decolores-kit__evento h2{margin:0 0 4px}
				.decolores-kit__evento textarea{width:100%;min-height:150px;font-size:14px}
				.decolores-kit__botones{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0}
				@media (max-width:782px){.decolores-kit__evento{grid-template-columns:1fr}}
			</style>
			<?php foreach ( $ids as $id ) : ?>
				<?php $e = $this->evento( $id ); ?>
				<div class="decolores-kit__evento" id="evento-<?php echo esc_attr( (string) $id ); ?>">
					<div>
						<?php if ( $disponible ) : ?>
							<img src="<?php echo esc_url( $this->url_imagen( $id, 'publicacion', false ) ); ?>" alt="" loading="lazy" width="200" height="250">
						<?php endif; ?>
					</div>
					<div>
						<p style="margin:0;color:#646970"><?php echo esc_html( implode( ' · ', array_filter( array( $e['antetitulo'], $e['fechas'], $e['anulado'] ? __( 'Anulado', 'decolores' ) : '' ) ) ) ); ?></p>
						<h2><?php echo esc_html( $e['titulo'] ); ?></h2>
						<div class="decolores-kit__botones">
							<?php if ( $disponible ) : ?>
								<a class="button button-primary" href="<?php echo esc_url( $this->url_imagen( $id, 'publicacion', true ) ); ?>"><?php esc_html_e( 'Imagen para publicación', 'decolores' ); ?></a>
								<a class="button" href="<?php echo esc_url( $this->url_imagen( $id, 'historia', true ) ); ?>"><?php esc_html_e( 'Imagen para estado e historia', 'decolores' ); ?></a>
							<?php endif; ?>
							<button type="button" class="button" data-decolores-copiar="kit-texto-<?php echo esc_attr( (string) $id ); ?>" data-copiado="<?php esc_attr_e( '¡Copiado!', 'decolores' ); ?>"><?php esc_html_e( 'Copiar texto', 'decolores' ); ?></button>
							<a class="button-link" href="<?php echo esc_url( (string) get_permalink( $id ) ); ?>" target="_blank" rel="noopener" style="align-self:center"><?php esc_html_e( 'Ver la página', 'decolores' ); ?></a>
						</div>
						<label class="screen-reader-text" for="kit-texto-<?php echo esc_attr( (string) $id ); ?>"><?php esc_html_e( 'Texto para redes', 'decolores' ); ?></label>
						<textarea id="kit-texto-<?php echo esc_attr( (string) $id ); ?>" readonly><?php echo esc_textarea( $this->texto( $id ) ); ?></textarea>
					</div>
				</div>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'Los textos se cambian en Eventos → De Colores → Ajustes («Texto para redes»). Los colores de las imágenes, en esos mismos ajustes.', 'decolores' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Borra las imágenes guardadas (al desinstalar).
	 */
	public static function borrar_imagenes(): void {
		$dir = trailingslashit( wp_upload_dir()['basedir'] ) . self::CARPETA;
		foreach ( (array) glob( $dir . '/*.jpg' ) as $archivo ) {
			wp_delete_file( (string) $archivo );
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
}
