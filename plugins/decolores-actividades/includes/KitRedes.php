<?php
/**
 * Kit para redes: imagen y texto listos para publicar de cada Cursillo y actividad, el plan de cuándo
 * publicar cada uno (anuncio, una semana antes, víspera y, en los Cursillos, mientras se celebran) y el aviso
 * por correo a quien publica los días que toca. Sin conexión con Facebook, Instagram ni WhatsApp: en el móvil,
 * «Compartir» abre las aplicaciones con la imagen y el texto ya copiado.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class KitRedes {

	public const PAGINA        = 'decolores-kit-redes';
	public const ACCION_IMAGEN = 'decolores_kit_imagen';
	public const ACCION_HECHO  = 'decolores_kit_publicado';
	public const PERMISO       = 'edit_others_posts';
	public const HOOK_AVISO    = 'decolores_actividades_redes';
	public const META_HECHO    = '_decolores_redes_hecho';
	public const META_AVISADO  = '_decolores_redes_avisado';
	private const CARPETA      = 'decolores-kit';

	public function __construct( private Ajustes $ajustes ) {}

	public function registrar(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_' . self::ACCION_IMAGEN, array( $this, 'servir_imagen' ) );
		add_action( 'add_meta_boxes_' . AlmacenTec::POST_TYPE, array( $this, 'recuadro' ) );
		add_action( 'admin_post_' . self::ACCION_HECHO, array( $this, 'marcar_publicado' ) );
		add_action( self::HOOK_AVISO, array( $this, 'avisar' ) );
		add_action( 'admin_init', array( self::class, 'programar' ) );
	}

	/**
	 * Aviso diario a las 8 de la mañana (hora del sitio). Se programa también al actualizar el plugin, sin
	 * tener que desactivarlo y activarlo.
	 */
	public static function programar(): void {
		if ( wp_next_scheduled( self::HOOK_AVISO ) ) {
			return;
		}
		$ocho = new \DateTimeImmutable( 'today 08:00', wp_timezone() );
		if ( $ocho->getTimestamp() <= time() ) {
			$ocho = $ocho->modify( '+1 day' );
		}
		wp_schedule_event( $ocho->getTimestamp(), 'daily', self::HOOK_AVISO );
	}

	public static function desprogramar(): void {
		wp_clear_scheduled_hook( self::HOOK_AVISO );
	}

	private static function hoy(): string {
		return current_datetime()->format( 'Y-m-d' );
	}

	/**
	 * @return string[]
	 */
	private static function lista_meta( int $id, string $clave ): array {
		$valor = get_post_meta( $id, $clave, true );
		return is_array( $valor ) ? array_values( array_filter( $valor, 'is_string' ) ) : array();
	}

	/**
	 * El momento que toca publicar hoy de un evento ('' si ninguno o ya está publicado).
	 */
	public function toca( int $id ): string {
		$e = $this->evento( $id );
		return Publicaciones::toca( $e['inicio'], $e['fin'], $e['es_cursillo'], $e['anulado'], self::hoy(), self::lista_meta( $id, self::META_HECHO ) );
	}

	/**
	 * Nombre de cada momento, para el panel y el correo.
	 */
	public static function nombre_momento( string $momento ): string {
		return match ( $momento ) {
			Publicaciones::ANUNCIO   => __( 'Anuncio', 'decolores' ),
			Publicaciones::SEMANA    => __( 'Una semana antes', 'decolores' ),
			Publicaciones::VISPERA   => __( 'La víspera', 'decolores' ),
			Publicaciones::EN_MARCHA => __( 'Durante el Cursillo', 'decolores' ),
			Publicaciones::ANULADO   => __( 'Aviso de anulación', 'decolores' ),
			default                  => '',
		};
	}

	/**
	 * «Ya está publicado»: guarda el momento en el evento para que deje de salir.
	 */
	public function marcar_publicado(): void {
		$id      = absint( $_POST['id'] ?? 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Se comprueba abajo.
		$momento = sanitize_key( wp_unslash( $_POST['momento'] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! current_user_can( self::PERMISO ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( self::ACCION_HECHO . '_' . $id );
		if ( AlmacenTec::POST_TYPE === get_post_type( $id ) && '' !== self::nombre_momento( $momento ) ) {
			$hechos = self::lista_meta( $id, self::META_HECHO );
			if ( ! in_array( $momento, $hechos, true ) ) {
				$hechos[] = $momento;
				update_post_meta( $id, self::META_HECHO, $hechos );
			}
		}
		wp_safe_redirect( add_query_arg( 'publicado', 1, $this->url_pantalla() ) );
		exit;
	}

	/**
	 * Correo diario a quien publica, solo si hoy toca algo que aún no se le ha avisado. Sin datos personales.
	 */
	public function avisar(): void {
		$correo = $this->ajustes->get( 'aviso_redes' );
		if ( ! is_email( $correo ) ) {
			return;
		}
		$lineas = array();
		foreach ( $this->proximos() as $id ) {
			$momento = $this->toca( $id );
			if ( '' === $momento || in_array( $momento, self::lista_meta( $id, self::META_AVISADO ), true ) ) {
				continue;
			}
			$e        = $this->evento( $id );
			$lineas[] = '- ' . self::nombre_momento( $momento ) . ': ' . $e['titulo'] . ( $e['fechas'] ? ' (' . $e['fechas'] . ')' : '' );
			$avisados = self::lista_meta( $id, self::META_AVISADO );
			$avisados[] = $momento;
			update_post_meta( $id, self::META_AVISADO, $avisados );
		}
		if ( ! $lineas ) {
			return;
		}
		$sitio = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		/* translators: 1: nombre de la web, 2: cuántas publicaciones */
		$asunto = sprintf( __( '[%1$s] Hoy toca publicar en redes (%2$d)', 'decolores' ), $sitio, count( $lineas ) );
		$cuerpo = __( 'Hoy toca publicar en las redes:', 'decolores' ) . "\n\n" . implode( "\n", $lineas ) . "\n\n"
			. __( 'La imagen y el texto están listos en el kit para redes. Desde el móvil, «Compartir» lo abre en Instagram, Facebook o WhatsApp:', 'decolores' ) . "\n" . $this->url_pantalla() . "\n";
		wp_mail( $correo, $asunto, $cuerpo );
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
	public function texto( int $id, string $momento = '' ): string {
		$e       = $this->evento( $id );
		$valores = array(
			'titulo'   => $e['titulo'],
			'tipo'     => $e['es_cursillo'] ? mb_strtolower( $e['tipo'] ) : $e['tipo'],
			'fechas'   => $e['fechas'],
			'horario'  => $e['horario'],
			'lugar'    => $e['lugar'],
			'resumen'  => $e['resumen'],
			'enlace'   => (string) get_permalink( $id ),
			'palancas' => self::enlace_palancas( (string) get_permalink( $id ) ),
		);
		if ( Publicaciones::EN_MARCHA === $momento && '' !== trim( $this->ajustes->get( 'texto_redes_en_marcha' ) ) ) {
			return Textos::rellenar_lineas( $this->ajustes->get( 'texto_redes_en_marcha' ), $valores );
		}
		$texto = Textos::rellenar_lineas( $this->ajustes->get( $e['es_cursillo'] ? 'texto_redes_cursillo' : 'texto_redes_actividad' ), $valores );
		if ( $e['anulado'] ) {
			return mb_strtoupper( __( 'Anulado', 'decolores' ) ) . ': ' . $texto;
		}
		$dias    = Publicaciones::dias_hasta( $e['inicio'], self::hoy() );
		$entrada = match ( $momento ) {
			/* translators: 1: días que faltan, 2: título del evento */
			Publicaciones::SEMANA  => $dias > 1 ? sprintf( __( 'Faltan %1$d días para el %2$s.', 'decolores' ), $dias, $e['titulo'] ) : '',
			/* translators: %s: título del evento */
			Publicaciones::VISPERA => sprintf( __( 'Mañana: %s.', 'decolores' ), $e['titulo'] ),
			default                => '',
		};
		return '' !== $entrada ? $entrada . "\n\n" . $texto : $texto;
	}

	/**
	 * La página «Palancas» (De Colores · El mundo está de Cursillo o Cartas de palanca), en el idioma
	 * principal; si no hay, $reserva.
	 */
	private static function enlace_palancas( string $reserva ): string {
		foreach ( array( '\\DeColores\\Mundo\\Pagina', '\\DeColores\\Palancas\\Pagina' ) as $clase ) {
			if ( class_exists( $clase ) && is_callable( array( $clase, 'id' ) ) ) {
				$pagina = (int) call_user_func( array( $clase, 'id' ) );
				if ( $pagina && 'publish' === get_post_status( $pagina ) ) {
					return (string) get_permalink( $pagina );
				}
			}
		}
		return $reserva;
	}

	/**
	 * @return array{es_cursillo:bool,antetitulo:string,titulo:string,tipo:string,fechas:string,fechas_largas:string,horario:string,lugar:string,resumen:string,anulado:bool,inicio:string,fin:string}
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
			'fin'           => $fin,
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
		$hoy        = array();
		foreach ( $ids as $id ) {
			$momento = $this->toca( $id );
			if ( '' !== $momento ) {
				$hoy[ $id ] = $momento;
			}
		}
		$sitio = (array) apply_filters( 'decolores_datos_sitio', array() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
		$redes = array_filter(
			array(
				'Facebook'                             => (string) ( $sitio['facebook'] ?? '' ),
				'Instagram'                            => (string) ( $sitio['instagram'] ?? '' ),
				__( 'Canal de WhatsApp', 'decolores' ) => (string) ( $sitio['canal_whatsapp'] ?? '' ),
			)
		);
		?>
		<div class="wrap decolores-kit">
			<h1><?php esc_html_e( 'Kit para redes', 'decolores' ); ?></h1>
			<p class="description" style="max-width:760px"><?php esc_html_e( 'Para cada Cursillo y actividad: una imagen para publicación (Instagram y Facebook), otra para estados de WhatsApp e historias, y un texto con el enlace a su página. Si cambia algo del evento, la imagen y el texto se actualizan solos. Desde el móvil, los botones de imagen abren Instagram, Facebook o WhatsApp con la imagen, y el texto queda copiado para pegarlo.', 'decolores' ); ?></p>
			<?php if ( isset( $_GET['publicado'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Hecho: ya no sale en «Hoy toca publicar».', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! $disponible ) : ?>
				<div class="notice notice-error inline"><p><?php esc_html_e( 'El servidor no puede generar imágenes (falta la extensión GD con FreeType de PHP). Pídeselo al hosting. Los textos sí funcionan.', 'decolores' ); ?></p></div>
			<?php endif; ?>
			<?php if ( $redes ) : ?>
				<p class="decolores-kit__redes">
					<strong><?php esc_html_e( 'Vuestras redes:', 'decolores' ); ?></strong>
					<?php foreach ( $redes as $nombre => $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $nombre ); ?></a>
					<?php endforeach; ?>
				</p>
			<?php endif; ?>
			<style>
				.decolores-kit__redes a{margin-left:10px}
				.decolores-kit__seccion{margin:28px 0 8px;max-width:1100px}
				.decolores-kit__evento{display:grid;grid-template-columns:200px 1fr;gap:24px;background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:20px;margin:16px 0;max-width:1100px}
				.decolores-kit__evento.is-hoy{border-left:5px solid #c88a28}
				.decolores-kit__evento img{width:200px;height:auto;border-radius:6px;display:block;background:#f0f0f1}
				.decolores-kit__evento h2,.decolores-kit__evento h3{margin:0 0 4px}
				.decolores-kit__momento{display:inline-block;margin:0 0 6px;padding:2px 10px;border-radius:999px;background:#c88a28;color:#1d2733;font-weight:600}
				.decolores-kit__evento textarea{width:100%;min-height:150px;font-size:14px}
				.decolores-kit__botones{display:flex;flex-wrap:wrap;gap:8px;margin:12px 0}
				.decolores-kit__botones form{margin:0}
				.decolores-kit__plan{margin:8px 0 0;color:#646970}
				.decolores-kit__plan .is-hecho{color:#008a20}
				@media (max-width:782px){.decolores-kit__evento{grid-template-columns:1fr;padding:16px}.decolores-kit__evento img{width:100%;max-width:320px}.decolores-kit__botones .button{min-height:44px;line-height:42px}}
			</style>

			<h2 class="decolores-kit__seccion"><?php esc_html_e( 'Hoy toca publicar', 'decolores' ); ?></h2>
			<?php if ( ! $hoy ) : ?>
				<p><?php esc_html_e( 'Hoy no toca publicar nada. Abajo están todos los próximos, por si quieres adelantarte.', 'decolores' ); ?></p>
			<?php endif; ?>
			<?php foreach ( $hoy as $id => $momento ) : ?>
				<?php $this->tarjeta( $id, $momento, $disponible ); ?>
			<?php endforeach; ?>

			<h2 class="decolores-kit__seccion"><?php esc_html_e( 'Próximos Cursillos y actividades', 'decolores' ); ?></h2>
			<?php if ( ! $ids ) : ?>
				<p><?php esc_html_e( 'No hay Cursillos ni actividades próximos.', 'decolores' ); ?></p>
			<?php endif; ?>
			<?php foreach ( $ids as $id ) : ?>
				<?php if ( ! isset( $hoy[ $id ] ) ) : ?>
					<?php $this->tarjeta( $id, '', $disponible ); ?>
				<?php endif; ?>
			<?php endforeach; ?>
			<p class="description"><?php esc_html_e( 'Los textos, las direcciones de vuestras redes y el correo que recibe los avisos se cambian en Eventos → De Colores → Ajustes. Los colores de las imágenes, en esos mismos ajustes.', 'decolores' ); ?></p>
		</div>
		<?php
	}

	/**
	 * Tarjeta de un evento: imagen, texto (el del momento que toca, si toca) y botones.
	 */
	private function tarjeta( int $id, string $momento, bool $disponible ): void {
		$e      = $this->evento( $id );
		$campo  = 'kit-texto-' . $id . ( $momento ? '-hoy' : '' );
		$base   = sanitize_title( $e['titulo'] );
		$hechos = self::lista_meta( $id, self::META_HECHO );
		$plan   = array();
		foreach ( Publicaciones::momentos( $e['inicio'], $e['fin'], $e['es_cursillo'], $e['anulado'] ) as $clave => $v ) {
			$hecho  = in_array( $clave, $hechos, true );
			$cuando = $v['desde'] === $v['hasta'] ? Fechas::intervalo( $v['desde'], $v['desde'] ) : Fechas::intervalo( max( $v['desde'], self::hoy() ), $v['hasta'] );
			if ( Publicaciones::ANULADO === $clave ) {
				$cuando = '';
			} elseif ( $v['hasta'] < self::hoy() && ! $hecho ) {
				continue;
			}
			$plan[] = array( self::nombre_momento( $clave ) . ( $cuando ? ': ' . $cuando : '' ), $hecho );
		}
		?>
		<div class="decolores-kit__evento<?php echo $momento ? ' is-hoy' : ''; ?>" id="evento-<?php echo esc_attr( (string) $id . ( $momento ? '-hoy' : '' ) ); ?>">
			<div>
				<?php if ( $disponible ) : ?>
					<img src="<?php echo esc_url( $this->url_imagen( $id, 'publicacion', false ) ); ?>" alt="" loading="lazy" width="200" height="250">
				<?php endif; ?>
			</div>
			<div>
				<?php if ( $momento ) : ?>
					<p class="decolores-kit__momento"><?php echo esc_html( self::nombre_momento( $momento ) ); ?></p>
				<?php endif; ?>
				<p style="margin:0;color:#646970"><?php echo esc_html( implode( ' · ', array_filter( array( $e['antetitulo'], $e['fechas'], $e['anulado'] ? __( 'Anulado', 'decolores' ) : '' ) ) ) ); ?></p>
				<h3><?php echo esc_html( $e['titulo'] ); ?></h3>
				<div class="decolores-kit__botones">
					<?php if ( $disponible ) : ?>
						<a class="button button-primary" data-decolores-compartir="<?php echo esc_attr( $campo ); ?>" data-imagen="<?php echo esc_url( $this->url_imagen( $id, 'publicacion', false ) ); ?>" data-archivo="<?php echo esc_attr( $base . '-publicacion.jpg' ); ?>" href="<?php echo esc_url( $this->url_imagen( $id, 'publicacion', true ) ); ?>"><?php esc_html_e( 'Imagen para publicación', 'decolores' ); ?></a>
						<a class="button" data-decolores-compartir="<?php echo esc_attr( $campo ); ?>" data-imagen="<?php echo esc_url( $this->url_imagen( $id, 'historia', false ) ); ?>" data-archivo="<?php echo esc_attr( $base . '-estado.jpg' ); ?>" href="<?php echo esc_url( $this->url_imagen( $id, 'historia', true ) ); ?>"><?php esc_html_e( 'Imagen para estado e historia', 'decolores' ); ?></a>
					<?php endif; ?>
					<button type="button" class="button" data-decolores-copiar="<?php echo esc_attr( $campo ); ?>" data-copiado="<?php esc_attr_e( '¡Copiado!', 'decolores' ); ?>"><?php esc_html_e( 'Copiar texto', 'decolores' ); ?></button>
					<?php if ( $momento ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION_HECHO ); ?>">
							<input type="hidden" name="id" value="<?php echo esc_attr( (string) $id ); ?>">
							<input type="hidden" name="momento" value="<?php echo esc_attr( $momento ); ?>">
							<?php wp_nonce_field( self::ACCION_HECHO . '_' . $id ); ?>
							<button type="submit" class="button"><?php esc_html_e( 'Ya está publicado', 'decolores' ); ?></button>
						</form>
					<?php endif; ?>
					<a class="button-link" href="<?php echo esc_url( (string) get_permalink( $id ) ); ?>" target="_blank" rel="noopener" style="align-self:center"><?php esc_html_e( 'Ver la página', 'decolores' ); ?></a>
				</div>
				<label class="screen-reader-text" for="<?php echo esc_attr( $campo ); ?>"><?php esc_html_e( 'Texto para redes', 'decolores' ); ?></label>
				<textarea id="<?php echo esc_attr( $campo ); ?>" readonly><?php echo esc_textarea( $this->texto( $id, $momento ) ); ?></textarea>
				<?php if ( $plan ) : ?>
					<p class="decolores-kit__plan">
						<strong><?php esc_html_e( 'Cuándo publicar:', 'decolores' ); ?></strong>
						<?php foreach ( $plan as $i => $linea ) : ?>
							<?php echo $i ? ' · ' : ''; ?><span class="<?php echo $linea[1] ? 'is-hecho' : ''; ?>"><?php echo esc_html( $linea[0] . ( $linea[1] ? ' (' . __( 'hecho', 'decolores' ) . ')' : '' ) ); ?></span>
						<?php endforeach; ?>
					</p>
				<?php endif; ?>
			</div>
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
