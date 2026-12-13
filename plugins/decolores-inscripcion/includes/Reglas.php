<?php
/**
 * Reglas de la inscripción, sin dependencias de WordPress (se prueban en tests/run.php).
 *
 * @package DeColores\Inscripcion
 */

namespace DeColores\Inscripcion;

/**
 * Validación de lo que escribe la persona, plazos de borrado, estados del seguimiento y ficha antispam.
 */
final class Reglas {

	public const MAX_NOMBRE     = 80;
	public const MAX_COMENTARIO = 500;

	/** Cómo prefiere que le contacten. */
	public const CONTACTO = array( 'llamada', 'whatsapp', 'correo' );

	/** Cuándo le viene mejor. */
	public const FRANJA = array( 'manana', 'tarde', 'cualquiera' );

	/** Cómo nos ha conocido: solo para contar, no identifica a nadie. */
	public const ORIGEN = array( 'invitacion', 'parroquia', 'redes', 'internet', 'otro' );

	/** Seguimiento de cada inscripción, en orden. */
	public const ESTADOS = array( 'nueva', 'contactada', 'confirmada', 'no_sigue' );

	/**
	 * Nombre sin espacios sobrantes; null si está vacío o es demasiado largo.
	 */
	public static function nombre( string $texto ): ?string {
		$texto = trim( (string) preg_replace( '/\s+/u', ' ', $texto ) );
		return '' === $texto || mb_strlen( $texto, 'UTF-8' ) > self::MAX_NOMBRE ? null : $texto;
	}

	/**
	 * Teléfono con 9 a 15 cifras, admite «+», espacios, puntos y guiones. Se guarda solo con «+» y cifras.
	 */
	public static function telefono( string $texto ): ?string {
		$texto = trim( $texto );
		if ( ! preg_match( '/^\+?[0-9 .\-()]{9,22}$/', $texto ) ) {
			return null;
		}
		$cifras = (string) preg_replace( '/\D/', '', $texto );
		if ( strlen( $cifras ) < 9 || strlen( $cifras ) > 15 ) {
			return null;
		}
		return ( str_starts_with( $texto, '+' ) ? '+' : '' ) . $cifras;
	}

	/**
	 * Teléfono para enlaces de WhatsApp: con prefijo de país. Si se escribió sin prefijo, se usa el de la diócesis.
	 */
	public static function telefono_internacional( string $telefono, string $prefijo = '34' ): string {
		if ( str_starts_with( $telefono, '+' ) ) {
			return substr( $telefono, 1 );
		}
		if ( str_starts_with( $telefono, '00' ) ) {
			return substr( $telefono, 2 );
		}
		return preg_replace( '/\D/', '', $prefijo ) . $telefono;
	}

	/**
	 * Enlace de WhatsApp (wa.me) a partir del teléfono de contacto, tal como está escrito en los ajustes
	 * (con espacios, puntos o «+»); '' si no parece un número.
	 */
	public static function whatsapp_de_telefono( string $telefono, string $prefijo = '34' ): string {
		$limpio = preg_replace( '/[^\d+]/', '', $telefono );
		$limpio = str_starts_with( $limpio, '+' ) ? '+' . str_replace( '+', '', substr( $limpio, 1 ) ) : str_replace( '+', '', $limpio );
		if ( strlen( preg_replace( '/\D/', '', $limpio ) ) < 6 ) {
			return '';
		}
		$numero = self::telefono_internacional( $limpio, $prefijo );
		return 1 === preg_match( '/^\d{8,15}$/', $numero ) ? 'https://wa.me/' . $numero : '';
	}

	/**
	 * Correo opcional: '' si no se escribe, null si no es válido.
	 */
	public static function correo( string $texto ): ?string {
		$texto = strtolower( trim( $texto ) );
		if ( '' === $texto ) {
			return '';
		}
		return strlen( $texto ) <= 120 && false !== filter_var( $texto, FILTER_VALIDATE_EMAIL ) ? $texto : null;
	}

	/**
	 * Valor de una lista cerrada, o el de reserva si no está.
	 *
	 * @param string[] $lista Valores admitidos.
	 */
	public static function opcion( string $valor, array $lista, string $reserva ): string {
		return in_array( $valor, $lista, true ) ? $valor : $reserva;
	}

	/**
	 * Comentario opcional, sin espacios sobrantes; null si es demasiado largo.
	 */
	public static function comentario( string $texto ): ?string {
		$texto = trim( str_replace( "\r\n", "\n", $texto ) );
		if ( mb_strlen( $texto, 'UTF-8' ) > self::MAX_COMENTARIO ) {
			return null;
		}
		return (string) preg_replace( "/\n{3,}/", "\n\n", $texto );
	}

	/**
	 * Día en que se borra una inscripción: el último día del Cursillo más los días de plazo; sin Cursillo
	 * elegido, la fecha de la inscripción más los meses de plazo.
	 *
	 * @param string $fin   Fecha Y-m-d del último día del Cursillo, o ''.
	 * @param string $hecha Fecha Y-m-d de la inscripción.
	 */
	public static function fecha_borrado( string $fin, string $hecha, int $dias, int $meses ): string {
		if ( '' !== $fin ) {
			return gmdate( 'Y-m-d', strtotime( substr( $fin, 0, 10 ) . ' 12:00:00 UTC' ) + max( 1, $dias ) * 86400 );
		}
		return gmdate( 'Y-m-d', strtotime( substr( $hecha, 0, 10 ) . ' 12:00:00 UTC +' . max( 1, $meses ) . ' months' ) );
	}

	/**
	 * Cuántas hay en cada estado, en el orden del seguimiento.
	 *
	 * @param string[] $estados Estado de cada inscripción.
	 * @return array<string,int>
	 */
	public static function embudo( array $estados ): array {
		$cuentas = array_fill_keys( self::ESTADOS, 0 );
		foreach ( $estados as $e ) {
			if ( isset( $cuentas[ $e ] ) ) {
				++$cuentas[ $e ];
			}
		}
		return $cuentas;
	}

	/**
	 * Una celda de CSV a salvo de fórmulas: si empieza por = + - @ se le antepone un apóstrofo.
	 */
	public static function celda_csv( string $valor ): string {
		if ( '' !== $valor && in_array( $valor[0], array( '=', '+', '-', '@', "\t", "\r" ), true ) ) {
			$valor = "'" . $valor;
		}
		return '"' . str_replace( '"', '""', $valor ) . '"';
	}

	/**
	 * Ficha que viaja oculta en el formulario: cuándo se abrió, firmado. Un envío antes de unos segundos o con
	 * la ficha cambiada es automático.
	 */
	public static function ficha( int $ahora, string $clave ): string {
		return $ahora . '.' . substr( hash_hmac( 'sha256', (string) $ahora, $clave ), 0, 20 );
	}

	public static function ficha_valida( string $ficha, string $clave, int $ahora, int $minimo = 4, int $maximo = 86400 ): bool {
		if ( ! preg_match( '/^(\d+)\.([a-f0-9]{20})$/', $ficha, $m ) ) {
			return false;
		}
		$abierta = (int) $m[1];
		return hash_equals( self::ficha( $abierta, $clave ), $ficha ) && $ahora - $abierta >= $minimo && $ahora - $abierta <= $maximo;
	}
}
