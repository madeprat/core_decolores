<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Palancas
 */

declare( strict_types=1 );

namespace DeColores\Palancas\Tests;

use DeColores\Palancas\Reglas;

require dirname( __DIR__ ) . '/includes/Reglas.php';

$fallos = 0;
$total  = 0;

function prueba( string $nombre, callable $fn ): void {
	global $fallos, $total;
	++$total;
	try {
		$fn();
		echo "  ✓ $nombre\n";
	} catch ( \Throwable $e ) {
		++$fallos;
		echo "  ✗ $nombre: " . $e->getMessage() . "\n";
	}
}

function igual( $esperado, $obtenido ): void {
	if ( $esperado !== $obtenido ) {
		throw new \RuntimeException( 'esperaba ' . var_export( $esperado, true ) . ', obtuve ' . var_export( $obtenido, true ) );
	}
}

prueba(
	'el código tiene 6 caracteres sin los que se confunden',
	function () {
		$codigo = Reglas::generar_codigo( 'random_int' );
		igual( 6, strlen( $codigo ) );
		igual( 0, preg_match( '/[01OIL]/', $codigo ) );
		igual( 'AAAAAA', Reglas::generar_codigo( fn() => 0 ) );
	}
);

prueba(
	'el código se escribe como sea',
	function () {
		igual( true, Reglas::codigo_valido( ' ab-3k 7x ', 'AB3K7X' ) );
		igual( false, Reglas::codigo_valido( 'AB3K7Y', 'AB3K7X' ) );
		igual( false, Reglas::codigo_valido( '', '' ) );
	}
);

prueba(
	'destinatario: para todos o un número de la lista',
	function () {
		igual( 0, Reglas::destino( '0', 20 ) );
		igual( 12, Reglas::destino( '12', 20 ) );
		igual( null, Reglas::destino( '21', 20 ) );
		igual( null, Reglas::destino( '-1', 20 ) );
		igual( null, Reglas::destino( '3; DROP', 20 ) );
		igual( null, Reglas::destino( '', 20 ) );
	}
);

prueba(
	'las cartas se borran el día de plazo después del Cursillo',
	function () {
		igual( '2027-02-28', Reglas::fecha_borrado( '2027-02-21 17:00:00', 7 ) );
		igual( false, Reglas::caducadas( '2027-02-21', 7, '2027-02-28' ) );
		igual( true, Reglas::caducadas( '2027-02-21', 7, '2027-03-01' ) );
		igual( false, Reglas::caducadas( '', 7, '2027-03-01' ) );
	}
);

prueba(
	'la carta no puede ir vacía ni pasar del máximo',
	function () {
		igual( null, Reglas::carta( "  \n " ) );
		igual( null, Reglas::carta( str_repeat( 'a', Reglas::MAX_CARTA + 1 ) ) );
		igual( "Hola\n\nUn abrazo", Reglas::carta( "  Hola\r\n\r\n\r\n\r\nUn abrazo " ) );
	}
);

prueba(
	'la ficha del formulario frena los envíos automáticos',
	function () {
		$ficha = Reglas::ficha( 1000, 'clave' );
		igual( true, Reglas::ficha_valida( $ficha, 'clave', 1010 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'clave', 1001 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'otra', 1010 ) );
		igual( false, Reglas::ficha_valida( '999.' . substr( $ficha, 5 ), 'clave', 1010 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'clave', 1000 + 90000 ) );
	}
);

echo "\n" . ( $total - $fallos ) . "/$total pruebas correctas\n";
exit( $fallos ? 1 : 0 );
