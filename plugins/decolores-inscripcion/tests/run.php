<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Inscripcion
 */

declare( strict_types=1 );

namespace DeColores\Inscripcion\Tests;

use DeColores\Inscripcion\Reglas;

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
	'el teléfono se escribe como sea y se guarda en cifras',
	function () {
		igual( '612345678', Reglas::telefono( '612 34 56 78' ) );
		igual( '+34612345678', Reglas::telefono( '+34 612-345-678' ) );
		igual( '50255551234', Reglas::telefono( '(502) 5555 1234' ) );
		igual( null, Reglas::telefono( '1234' ) );
		igual( null, Reglas::telefono( 'llámame' ) );
	}
);

prueba(
	'WhatsApp necesita el prefijo del país',
	function () {
		igual( '34612345678', Reglas::telefono_internacional( '612345678' ) );
		igual( '50255551234', Reglas::telefono_internacional( '55551234', '502' ) );
		igual( '34612345678', Reglas::telefono_internacional( '+34612345678', '502' ) );
		igual( 'https://wa.me/34680524462', Reglas::whatsapp_de_telefono( '680 52 44 62' ) );
		igual( 'https://wa.me/50255551234', Reglas::whatsapp_de_telefono( '5555-1234', '502' ) );
		igual( 'https://wa.me/34612345678', Reglas::whatsapp_de_telefono( '+34 612 34 56 78', '502' ) );
		igual( '', Reglas::whatsapp_de_telefono( '' ) );
		igual( '', Reglas::whatsapp_de_telefono( 'Llamar' ) );
	}
);

prueba(
	'nombre y correo',
	function () {
		igual( 'Ana María', Reglas::nombre( '  Ana   María ' ) );
		igual( null, Reglas::nombre( '   ' ) );
		igual( null, Reglas::nombre( str_repeat( 'a', 81 ) ) );
		igual( '', Reglas::correo( '' ) );
		igual( 'ana@ejemplo.es', Reglas::correo( ' Ana@Ejemplo.es ' ) );
		igual( null, Reglas::correo( 'ana@' ) );
	}
);

prueba(
	'las opciones solo admiten sus valores',
	function () {
		igual( 'whatsapp', Reglas::opcion( 'whatsapp', Reglas::CONTACTO, 'llamada' ) );
		igual( 'llamada', Reglas::opcion( 'paloma', Reglas::CONTACTO, 'llamada' ) );
		igual( '', Reglas::opcion( 'x', Reglas::ORIGEN, '' ) );
	}
);

prueba(
	'el comentario es opcional y tiene un máximo',
	function () {
		igual( '', Reglas::comentario( '  ' ) );
		igual( "Hola\n\nadiós", Reglas::comentario( "Hola\r\n\r\n\r\n\r\nadiós" ) );
		igual( null, Reglas::comentario( str_repeat( 'a', 501 ) ) );
	}
);

prueba(
	'se borra tras el Cursillo o, sin fecha, a los meses',
	function () {
		igual( '2027-03-23', Reglas::fecha_borrado( '2027-02-21', '2026-12-13', 30, 6 ) );
		igual( '2027-06-13', Reglas::fecha_borrado( '', '2026-12-13', 30, 6 ) );
	}
);

prueba(
	'embudo del seguimiento',
	function () {
		igual( array( 'nueva' => 2, 'contactada' => 1, 'confirmada' => 1, 'no_sigue' => 0 ), Reglas::embudo( array( 'nueva', 'confirmada', 'nueva', 'contactada', 'raro' ) ) );
	}
);

prueba(
	'el CSV no ejecuta fórmulas',
	function () {
		igual( '"\'=HYPERLINK(1)"', Reglas::celda_csv( '=HYPERLINK(1)' ) );
		igual( '"Ana ""la de Ruzafa"""', Reglas::celda_csv( 'Ana "la de Ruzafa"' ) );
	}
);

prueba(
	'la ficha caduca y no se puede falsificar',
	function () {
		$ficha = Reglas::ficha( 1000, 'clave' );
		igual( true, Reglas::ficha_valida( $ficha, 'clave', 1010 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'clave', 1001 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'otra', 1010 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'clave', 1000 + 90000 ) );
	}
);

echo "\n" . ( $total - $fallos ) . "/$total pruebas correctas\n";
exit( $fallos ? 1 : 0 );
