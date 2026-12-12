<?php
/**
 * Carga de la programación de actividades desde Excel, con vista previa antes de aplicar.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

defined( 'ABSPATH' ) || exit;

final class Importador {

	public const ACCION_VISTA  = 'decolores_actividades_vista_carga';
	public const ACCION_CARGAR = 'decolores_actividades_cargar';
	public const ACCION_CANCELAR = 'decolores_actividades_cancelar_carga';
	public const ACCION_DESCARGAR = 'decolores_actividades_descargar';
	private const MAX_BYTES    = 1048576;

	public function __construct( private Ajustes $ajustes ) {}

	public function registrar(): void {
		add_action( 'admin_post_' . self::ACCION_VISTA, array( $this, 'vista_previa' ) );
		add_action( 'admin_post_' . self::ACCION_CARGAR, array( $this, 'cargar' ) );
		add_action( 'admin_post_' . self::ACCION_CANCELAR, array( $this, 'cancelar' ) );
		add_action( 'admin_post_' . self::ACCION_DESCARGAR, array( $this, 'descargar' ) );
		add_action( 'decolores_actividades_pantalla', array( $this, 'pintar' ) );
	}

	private function clave_pendiente(): string {
		return 'decolores_carga_' . get_current_user_id();
	}

	private function permiso( string $accion ): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No tienes permiso para hacer esto.', 'decolores' ), 403 );
		}
		check_admin_referer( $accion );
	}

	private function volver( array $args = array() ): void {
		wp_safe_redirect(
			add_query_arg(
				array_merge(
					array(
						'post_type' => AlmacenTec::POST_TYPE,
						'page'      => Ajustes::PAGINA,
					),
					$args
				),
				admin_url( 'edit.php' )
			) . '#decolores-programacion'
		);
		exit;
	}

	/**
	 * Lee el archivo subido, calcula lo que cambiaría y lo deja pendiente de confirmar 30 minutos.
	 */
	public function vista_previa(): void {
		$this->permiso( self::ACCION_VISTA );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- Se comprueba campo a campo.
		$archivo = $_FILES['decolores_archivo'] ?? null;
		$error   = '';
		if ( ! is_array( $archivo ) || UPLOAD_ERR_OK !== (int) ( $archivo['error'] ?? UPLOAD_ERR_NO_FILE ) || ! is_uploaded_file( (string) $archivo['tmp_name'] ) ) {
			$error = __( 'No ha llegado ningún archivo. Elige el Excel y vuelve a pulsar «Ver qué va a cambiar».', 'decolores' );
		} elseif ( (int) $archivo['size'] > self::MAX_BYTES ) {
			$error = __( 'El archivo pesa más de 1 MB. ¿Seguro que es la programación?', 'decolores' );
		}

		$nombre = sanitize_file_name( (string) ( $archivo['name'] ?? '' ) );
		if ( ! $error ) {
			try {
				$filas = LectorHoja::leer( (string) $archivo['tmp_name'], $nombre );
				$prog  = ( new Programacion( $this->ajustes->get( 'categoria' ) ) )->interpretar( $filas );
			} catch ( \Throwable $e ) {
				$error = $e->getMessage();
			}
		}

		if ( $error ) {
			set_transient( $this->clave_pendiente(), array( 'error' => $error ), 30 * MINUTE_IN_SECONDS );
			$this->volver();
		}

		set_transient(
			$this->clave_pendiente(),
			array(
				'archivo'     => $nombre,
				'actividades' => array_map( fn( Actividad $a ) => $a->a_array(), $prog['actividades'] ),
				'errores'     => $prog['errores'],
			),
			30 * MINUTE_IN_SECONDS
		);
		$this->volver();
	}

	/**
	 * Aplica la carga pendiente. El plan se recalcula por si algo ha cambiado desde la vista previa.
	 */
	public function cargar(): void {
		$this->permiso( self::ACCION_CARGAR );

		$pendiente = get_transient( $this->clave_pendiente() );
		if ( ! is_array( $pendiente ) || empty( $pendiente['actividades'] ) ) {
			$this->volver( array( 'decolores_carga' => 'caducada' ) );
		}
		delete_transient( $this->clave_pendiente() );

		$almacen     = new AlmacenActividades( $this->ajustes );
		$actividades = array_map( array( Actividad::class, 'desde_array' ), $pendiente['actividades'] );
		$plan        = $this->plan( $almacen, $actividades, ! empty( $pendiente['errores'] ) );

		$fallos = array();
		foreach ( $plan['crear'] as $a ) {
			try {
				$almacen->crear( $a );
			} catch ( \Throwable $e ) {
				$fallos[] = $e->getMessage();
			}
		}
		foreach ( $plan['actualizar'] as $id => $a ) {
			try {
				$almacen->actualizar( (int) $id, $a );
			} catch ( \Throwable $e ) {
				$fallos[] = $e->getMessage();
			}
		}
		foreach ( array_keys( $plan['retirar'] ) as $id ) {
			$almacen->retirar( (int) $id );
		}

		/* translators: 1: archivo, 2: nuevas, 3: actualizadas, 4: sin cambios, 5: a la papelera */
		$mensaje = sprintf( __( 'Programación cargada desde «%1$s». Nuevas: %2$d · Actualizadas: %3$d · Sin cambios: %4$d · A la papelera: %5$d.', 'decolores' ), $pendiente['archivo'], count( $plan['crear'] ), count( $plan['actualizar'] ), $plan['sin_cambios'], count( $plan['retirar'] ) );
		if ( $almacen->creados ) {
			/* translators: %s: lista de lugares y organizadores */
			$mensaje .= "\n" . sprintf( __( 'Creados solo con el nombre (complétalos en Eventos): %s.', 'decolores' ), implode( ', ', $almacen->creados ) );
		}
		if ( $pendiente['errores'] ) {
			/* translators: %d: número de filas */
			$mensaje .= "\n" . sprintf( __( 'Filas no cargadas por errores: %d.', 'decolores' ), count( $pendiente['errores'] ) );
		}
		if ( $fallos ) {
			$mensaje .= "\n" . implode( "\n", $fallos );
		}
		( new Registro() )->anotar( $fallos ? 'error' : ( $pendiente['errores'] || $almacen->creados ? 'aviso' : 'ok' ), $mensaje );
		Calendario::vaciar();

		$this->volver( array( 'decolores_carga' => $fallos ? 'fallos' : 'ok' ) );
	}

	/**
	 * Descarga la programación actual (actividades de hoy en adelante) en la plantilla, para corregirla y volver a subirla.
	 */
	public function descargar(): void {
		$this->permiso( self::ACCION_DESCARGAR );

		$actividades = ( new AlmacenActividades( $this->ajustes ) )->para_exportar( current_datetime()->format( 'Y-m-d' ) );
		try {
			$ruta = EscritorHoja::xlsx( DECOLORES_ACTIVIDADES_DIR . 'assets/plantilla-actividades.xlsx', array_map( array( EscritorHoja::class, 'fila' ), $actividades ) );
		} catch ( \Throwable $e ) {
			set_transient( $this->clave_pendiente(), array( 'error' => $e->getMessage() ), 30 * MINUTE_IN_SECONDS );
			$this->volver();
		}

		nocache_headers();
		header( 'Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' );
		header( 'Content-Disposition: attachment; filename="programacion-actividades-' . current_datetime()->format( 'Y-m-d' ) . '.xlsx"' );
		header( 'Content-Length: ' . filesize( $ruta ) );
		readfile( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
		unlink( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
		exit;
	}

	public function cancelar(): void {
		$this->permiso( self::ACCION_CANCELAR );
		delete_transient( $this->clave_pendiente() );
		$this->volver();
	}

	/**
	 * @param Actividad[] $actividades
	 * @return array{crear: Actividad[], actualizar: array<int,Actividad>, sin_cambios: int, retirar: array<int,string>}
	 */
	private function plan( AlmacenActividades $almacen, array $actividades, bool $hay_errores ): array {
		return PlanCarga::calcular( $actividades, $almacen->existentes(), current_datetime()->format( 'Y-m-d' ), $hay_errores );
	}

	/**
	 * Sección «Programación de actividades» de Eventos → De Colores.
	 */
	public function pintar(): void {
		$pendiente = get_transient( $this->clave_pendiente() );
		$estado    = isset( $_GET['decolores_carga'] ) ? sanitize_key( wp_unslash( $_GET['decolores_carga'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$fecha     = fn( Actividad $a ) => Fechas::intervalo( $a->fecha_inicio, $a->fecha_fin ) . ( $a->todo_dia() ? '' : ', ' . $a->hora_inicio . '–' . $a->hora_fin );
		?>
		<h2 id="decolores-programacion"><?php esc_html_e( 'Programación de actividades', 'decolores' ); ?></h2>

		<?php if ( 'ok' === $estado ) : ?>
			<div class="notice notice-success inline"><p><?php esc_html_e( 'Programación cargada. El detalle está en el registro.', 'decolores' ); ?></p></div>
		<?php elseif ( 'fallos' === $estado ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'La programación se ha cargado, pero alguna actividad ha fallado. El detalle está en el registro.', 'decolores' ); ?></p></div>
		<?php elseif ( 'caducada' === $estado ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'La vista previa había caducado (dura 30 minutos). Vuelve a subir el archivo.', 'decolores' ); ?></p></div>
		<?php endif; ?>

		<?php if ( is_array( $pendiente ) && ! empty( $pendiente['error'] ) ) : ?>
			<?php delete_transient( $this->clave_pendiente() ); ?>
			<div class="notice notice-error inline"><p><?php echo esc_html( $pendiente['error'] ); ?></p></div>
		<?php elseif ( is_array( $pendiente ) && isset( $pendiente['actividades'] ) ) : ?>
			<?php
			$actividades = array_map( array( Actividad::class, 'desde_array' ), $pendiente['actividades'] );
			$plan        = $this->plan( new AlmacenActividades( $this->ajustes ), $actividades, ! empty( $pendiente['errores'] ) );
			$hay_cambios = $plan['crear'] || $plan['actualizar'] || $plan['retirar'];
			?>
			<div class="decolores-vista-carga">
				<?php /* translators: %s: nombre del archivo */ ?>
				<h3><?php echo esc_html( sprintf( __( 'Esto es lo que va a cambiar con «%s»', 'decolores' ), $pendiente['archivo'] ) ); ?></h3>
				<p>
					<?php
					/* translators: 1: nuevas, 2: cambian, 3: papelera, 4: sin cambios */
					echo esc_html( sprintf( __( 'Nuevas: %1$d · Cambian: %2$d · A la papelera: %3$d · Sin cambios: %4$d', 'decolores' ), count( $plan['crear'] ), count( $plan['actualizar'] ), count( $plan['retirar'] ), $plan['sin_cambios'] ) );
					?>
				</p>

				<?php if ( $pendiente['errores'] ) : ?>
					<div class="notice notice-error inline">
						<p><strong><?php esc_html_e( 'Estas filas tienen errores y no se cargarán. Mientras haya errores, no se retira ninguna actividad.', 'decolores' ); ?></strong></p>
						<ul>
							<?php foreach ( $pendiente['errores'] as $e ) : ?>
								<li><?php echo esc_html( $e ); ?></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php
				$tablas = array(
					__( 'Nuevas', 'decolores' )  => $plan['crear'],
					__( 'Cambian o se recuperan de la papelera', 'decolores' ) => array_values( $plan['actualizar'] ),
				);
				foreach ( $tablas as $titulo => $lista ) :
					if ( ! $lista ) {
						continue;
					}
					?>
					<h4><?php echo esc_html( $titulo ); ?></h4>
					<table class="widefat striped">
						<thead><tr><th><?php esc_html_e( 'Actividad', 'decolores' ); ?></th><th><?php esc_html_e( 'Cuándo', 'decolores' ); ?></th><th><?php esc_html_e( 'Tipo', 'decolores' ); ?></th><th><?php esc_html_e( 'Lugar', 'decolores' ); ?></th></tr></thead>
						<tbody>
						<?php foreach ( $lista as $a ) : ?>
							<tr><td><?php echo esc_html( $a->titulo ); ?></td><td><?php echo esc_html( $fecha( $a ) ); ?></td><td><?php echo esc_html( $a->tipo ); ?></td><td><?php echo esc_html( $a->lugar ); ?></td></tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endforeach; ?>

				<?php if ( $plan['retirar'] ) : ?>
					<h4><?php esc_html_e( 'A la papelera (ya no están en el archivo)', 'decolores' ); ?></h4>
					<ul class="ul-disc">
						<?php foreach ( $plan['retirar'] as $texto ) : ?>
							<li><?php echo esc_html( $texto ); ?></li>
						<?php endforeach; ?>
					</ul>
					<p class="description"><?php esc_html_e( 'Se pueden recuperar desde la papelera de Eventos.', 'decolores' ); ?></p>
				<?php endif; ?>

				<div class="decolores-vista-carga__acciones">
					<?php if ( $hay_cambios ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline">
							<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION_CARGAR ); ?>">
							<?php wp_nonce_field( self::ACCION_CARGAR ); ?>
							<?php submit_button( __( 'Confirmar y cargar', 'decolores' ), 'primary', 'decolores-cargar', false ); ?>
						</form>
					<?php else : ?>
						<strong><?php esc_html_e( 'No hay nada que cambiar.', 'decolores' ); ?></strong>
					<?php endif; ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline">
						<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION_CANCELAR ); ?>">
						<?php wp_nonce_field( self::ACCION_CANCELAR ); ?>
						<?php submit_button( $hay_cambios ? __( 'Cancelar', 'decolores' ) : __( 'Cerrar', 'decolores' ), 'secondary', 'decolores-cancelar-carga', false ); ?>
					</form>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! is_array( $pendiente ) || empty( $pendiente['actividades'] ) ) : ?>
			<p><?php esc_html_e( 'Ultreyas, Escuela, retiros, convivencias… Rellena la plantilla y súbela: antes de cambiar nada verás qué actividades se crean, cuáles cambian y cuáles van a la papelera. El Excel manda: puedes subirlo tantas veces como quieras.', 'decolores' ); ?></p>
		<?php else : ?>
			<h3><?php esc_html_e( 'Subir otro archivo', 'decolores' ); ?></h3>
		<?php endif; ?>
			<p>
				<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=' . self::ACCION_DESCARGAR ), self::ACCION_DESCARGAR ) ); ?>"><?php esc_html_e( 'Descargar la programación actual', 'decolores' ); ?></a>
				<a class="button-link" style="margin-left:12px" href="<?php echo esc_url( DECOLORES_ACTIVIDADES_URL . 'assets/plantilla-actividades.xlsx' ); ?>" download><?php esc_html_e( 'o la plantilla vacía', 'decolores' ); ?></a>
			</p>
			<p class="description"><?php esc_html_e( 'La programación actual es el Excel con las actividades de hoy en adelante, tal como están en la web: corrígelo y vuelve a subirlo. Las actividades creadas a mano en Eventos no aparecen en él.', 'decolores' ); ?></p>
			<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACCION_VISTA ); ?>">
				<?php wp_nonce_field( self::ACCION_VISTA ); ?>
				<input type="file" name="decolores_archivo" accept=".xlsx,.csv" required>
				<?php submit_button( __( 'Ver qué va a cambiar', 'decolores' ), 'primary', 'decolores-vista', false ); ?>
			</form>
		<?php
	}
}
