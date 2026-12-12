<?php
/**
 * Imagen para redes de un Cursillo o una actividad, con el diseño corporativo.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades;

/**
 * Sin dependencias de WordPress. Necesita GD con FreeType.
 */
final class ImagenEvento {

	public const FORMATOS = array(
		'publicacion' => array( 1080, 1350 ),
		'historia'    => array( 1080, 1920 ),
	);

	private const MARGEN = 84;

	public function __construct( private string $dir_fuentes ) {}

	public static function disponible(): bool {
		return function_exists( 'imagecreatetruecolor' ) && function_exists( 'imagettftext' ) && function_exists( 'imagettfbbox' );
	}

	/**
	 * Si están las tres fuentes que usa el diseño.
	 */
	public function fuentes_presentes(): bool {
		foreach ( array( 'Regular', 'Bold', 'ExtraBold' ) as $peso ) {
			if ( ! is_readable( $this->fuente( $peso ) ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * @param array{antetitulo:string,titulo:string,fechas:string,horario:string,lugar:string,pie:string,web:string,principal:string,acento:string,anulado:bool,foto:string} $d
	 */
	public function jpeg( array $d, string $formato ): string {
		$imagen = $this->dibujar( $d, $formato );
		ob_start();
		imagejpeg( $imagen, null, 88 );
		imagedestroy( $imagen );
		return (string) ob_get_clean();
	}

	/**
	 * @param array<string,mixed> $d
	 */
	public function dibujar( array $d, string $formato ): \GdImage {
		[ $ancho, $alto ] = self::FORMATOS[ $formato ] ?? self::FORMATOS['publicacion'];
		$historia         = 'historia' === $formato;
		$img              = imagecreatetruecolor( $ancho, $alto );
		imagealphablending( $img, true );

		$principal = $this->color( $img, (string) $d['principal'] );
		$acento    = $this->color( $img, (string) $d['acento'] );
		$blanco    = imagecolorallocate( $img, 255, 255, 255 );
		$suave     = imagecolorallocatealpha( $img, 255, 255, 255, 30 );
		imagefilledrectangle( $img, 0, 0, $ancho, $alto, $principal );

		// Foto arriba (recortada para llenar) o, sin foto, franjas de color.
		$alto_foto = $historia ? 820 : 560;
		$foto      = $this->cargar_foto( (string) ( $d['foto'] ?? '' ) );
		if ( $foto ) {
			$this->cubrir( $img, $foto, 0, 0, $ancho, $alto_foto );
			imagedestroy( $foto );
		} else {
			$alto_foto = $historia ? 300 : 150;
			$this->franjas( $img, $ancho, $alto_foto, (string) $d['acento'] );
		}
		imagefilledrectangle( $img, 0, $alto_foto, $ancho, $alto_foto + 14, $acento );

		$x      = self::MARGEN;
		$util   = $ancho - 2 * self::MARGEN;
		$y      = $alto_foto + ( $historia ? 120 : 96 );
		$fin_y  = $alto - ( $historia ? 220 : 170 );

		if ( ! empty( $d['anulado'] ) ) {
			$rojo = imagecolorallocate( $img, 192, 40, 32 );
			imagefilledrectangle( $img, 0, $alto_foto + 14, $ancho, $alto_foto + 104, $rojo );
			$this->texto( $img, 'ExtraBold', 44, $blanco, $x, $alto_foto + 78, (string) ( $d['etiqueta_anulado'] ?? 'ANULADO' ) );
			$y += 60;
		}

		// Se preparan las líneas y se centran en el espacio libre entre la foto y el pie.
		$lineas = array(); // [peso, tamaño, color, texto, alto de la línea]
		if ( '' !== (string) $d['antetitulo'] ) {
			foreach ( $this->partir( mb_strtoupper( (string) $d['antetitulo'] ), 'Bold', 30, $util ) as $linea ) {
				$lineas[] = array( 'Bold', 30, $acento, $linea, 54 );
			}
			$lineas[] = array( '', 0, 0, '', 24 );
		}

		// Título: el mayor tamaño que lo deja en el mínimo de líneas posible (como mucho tres),
		// para que «Cursillo nº 171» no se parta si cabe en una línea un poco más pequeño.
		$maximo = $historia ? 96 : 84;
		$minimo = 60;
		$lineas_minimas = count( $this->partir( (string) $d['titulo'], 'ExtraBold', $minimo, $util ) );
		$tam    = $maximo;
		while ( $tam > $minimo && count( $this->partir( (string) $d['titulo'], 'ExtraBold', $tam, $util ) ) > $lineas_minimas ) {
			$tam -= 4;
		}
		while ( $tam > 44 && count( $this->partir( (string) $d['titulo'], 'ExtraBold', $tam, $util ) ) > 3 ) {
			$tam -= 4;
		}
		$titulo = $this->partir( (string) $d['titulo'], 'ExtraBold', $tam, $util );
		foreach ( array_slice( $titulo, 0, 3 ) as $linea ) {
			$lineas[] = array( 'ExtraBold', $tam, $blanco, $linea, (int) ( $tam * 1.62 ) );
		}
		$lineas[] = array( '', 0, 0, '', $historia ? 56 : 40 );

		foreach ( array( array( 'Bold', 42, $blanco, (string) $d['fechas'] ), array( 'Regular', 36, $suave, (string) $d['horario'] ), array( 'Regular', 36, $suave, (string) $d['lugar'] ) ) as [ $peso, $t, $color, $valor ] ) {
			if ( '' === $valor ) {
				continue;
			}
			foreach ( array_slice( $this->partir( $valor, $peso, $t, $util ), 0, 2 ) as $linea ) {
				$lineas[] = array( $peso, $t, $color, $linea, (int) ( $t * 1.7 ) );
			}
		}

		$total = array_sum( array_column( $lineas, 4 ) );
		$y     = max( $y - 40, (int) ( $y - 40 + ( $fin_y - ( $y - 40 ) - $total ) / 2 ) );
		foreach ( $lineas as [ $peso, $t, $color, $texto, $alto_linea ] ) {
			if ( '' !== $texto ) {
				if ( $y + $alto_linea > $fin_y + 20 ) {
					break;
				}
				// La línea base va a unos tres cuartos del alto de la línea.
				$this->texto( $img, $peso, $t, $color, $x, $y + (int) ( $alto_linea * 0.74 ), $texto );
			}
			$y += $alto_linea;
		}

		// Pie: nombre y dirección de la web.
		$pie_y = $alto - ( $historia ? 150 : 110 );
		imagefilledrectangle( $img, $x, $pie_y - 46, $x + 90, $pie_y - 40, $acento );
		$this->texto( $img, 'Bold', 30, $blanco, $x, $pie_y, $this->recortar( (string) $d['pie'], 'Bold', 30, $util ) );
		$this->texto( $img, 'Regular', 28, $suave, $x, $pie_y + 46, $this->recortar( (string) $d['web'], 'Regular', 28, $util ) );

		return $img;
	}

	/**
	 * Parte un texto en líneas que caben en el ancho indicado.
	 *
	 * @return string[]
	 */
	public function partir( string $texto, string $peso, float $tam, int $ancho ): array {
		$palabras = preg_split( '/\s+/u', trim( $texto ) ) ?: array();
		$lineas   = array();
		$actual   = '';
		foreach ( $palabras as $palabra ) {
			$prueba = '' === $actual ? $palabra : $actual . ' ' . $palabra;
			if ( '' !== $actual && $this->medir( $prueba, $peso, $tam ) > $ancho ) {
				$lineas[] = $actual;
				$actual   = $palabra;
			} else {
				$actual = $prueba;
			}
		}
		if ( '' !== $actual ) {
			$lineas[] = $actual;
		}
		return $lineas;
	}

	public function medir( string $texto, string $peso, float $tam ): int {
		$caja = imagettfbbox( $tam, 0, $this->fuente( $peso ), $texto );
		return $caja ? (int) ( $caja[2] - $caja[0] ) : 0;
	}

	private function recortar( string $texto, string $peso, float $tam, int $ancho ): string {
		while ( mb_strlen( $texto ) > 3 && $this->medir( $texto, $peso, $tam ) > $ancho ) {
			$texto = rtrim( mb_substr( $texto, 0, -2 ) ) . '…';
		}
		return $texto;
	}

	private function texto( \GdImage $img, string $peso, float $tam, int $color, int $x, int $y, string $texto ): void {
		imagettftext( $img, $tam, 0, $x, $y, $color, $this->fuente( $peso ), $texto );
	}

	private function fuente( string $peso ): string {
		return $this->dir_fuentes . '/OpenSans-' . $peso . '.ttf';
	}

	private function color( \GdImage $img, string $hex ): int {
		$hex = ltrim( $hex, '#' );
		if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
			$hex = '23364d';
		}
		return imagecolorallocate( $img, hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) );
	}

	/**
	 * Franjas diagonales de color sobre el fondo, para cuando no hay foto.
	 */
	private function franjas( \GdImage $img, int $ancho, int $alto, string $acento ): void {
		$base = $this->color( $img, $acento );
		$hex  = ltrim( $acento, '#' );
		[ $r, $g, $b ] = preg_match( '/^[0-9a-f]{6}$/i', $hex ) ? array( hexdec( substr( $hex, 0, 2 ) ), hexdec( substr( $hex, 2, 2 ) ), hexdec( substr( $hex, 4, 2 ) ) ) : array( 232, 163, 61 );
		for ( $i = 0; $i < 6; $i++ ) {
			$c  = imagecolorallocatealpha( $img, $r, $g, $b, 90 + $i * 6 );
			$x0 = $ancho - 140 - $i * 120;
			imagefilledpolygon( $img, array( $x0, 0, $x0 + 70, 0, $x0 + 70 - $alto, $alto, $x0 - $alto, $alto ), $c );
		}
		unset( $base );
	}

	private function cargar_foto( string $ruta ): ?\GdImage {
		if ( '' === $ruta || ! is_readable( $ruta ) ) {
			return null;
		}
		$info = @getimagesize( $ruta ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$tipo = is_array( $info ) ? $info[2] : 0;
		$img  = match ( $tipo ) {
			IMAGETYPE_JPEG => @imagecreatefromjpeg( $ruta ), // phpcs:ignore WordPress.PHP.NoSilencedErrors
			IMAGETYPE_PNG  => @imagecreatefrompng( $ruta ), // phpcs:ignore WordPress.PHP.NoSilencedErrors
			IMAGETYPE_WEBP => function_exists( 'imagecreatefromwebp' ) ? @imagecreatefromwebp( $ruta ) : false, // phpcs:ignore WordPress.PHP.NoSilencedErrors
			default        => false,
		};
		return $img instanceof \GdImage ? $img : null;
	}

	/**
	 * Copia la foto llenando el rectángulo sin deformarla (recorta lo que sobra, centrado).
	 */
	private function cubrir( \GdImage $destino, \GdImage $foto, int $x, int $y, int $ancho, int $alto ): void {
		$fw    = imagesx( $foto );
		$fh    = imagesy( $foto );
		$escala = max( $ancho / $fw, $alto / $fh );
		$cw    = (int) round( $ancho / $escala );
		$ch    = (int) round( $alto / $escala );
		imagecopyresampled( $destino, $foto, $x, $y, (int) ( ( $fw - $cw ) / 2 ), (int) ( ( $fh - $ch ) / 2 ), $ancho, $alto, $cw, $ch );
	}
}
