<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Mundo
 */

declare( strict_types=1 );

namespace DeColores\Mundo\Tests;

use DeColores\Mundo\Datos;
use DeColores\Mundo\Lugares;
use DeColores\Mundo\Reglas;

foreach ( array( 'Lugares', 'Datos', 'Reglas' ) as $clase ) {
	require dirname( __DIR__ ) . '/includes/' . $clase . '.php';
}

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
	'reconoce las diócesis como las escribe el servicio nacional',
	function () {
		igual( 'MERIDA-BADAJOZ', Lugares::clave( 'MÉRIDA - BADAJOZ' ) );
		igual( 'CARTAGENA', Lugares::clave( 'CARTAGENA (Murcia)' ) );
		igual( 'CANARIAS', Lugares::clave( 'CANARIAS (Las Palmas)' ) );
		igual( 'SIGUENZA-GUADALAJARA', Lugares::clave( 'SIGÜENZA-GUADALAJARA' ) );
		igual( array( 39.47, -0.38 ), Lugares::diocesis( 'VALENCIA' ) );
		igual( null, Lugares::diocesis( 'ATLÁNTIDA' ) );
	}
);

prueba(
	'la lista de orígenes no repite lugares',
	function () {
		$lista = Lugares::lista_diocesis();
		igual( 'Mérida-Badajoz', $lista['MERIDA-BADAJOZ'] );
		igual( false, isset( $lista['MURCIA'] ) );
	}
);

prueba(
	'cursillos para el globo: sin terminados ni anulados, con su estado y si admiten palancas',
	function () {
		$json  = json_encode(
			array(
				'cursillos' => array(
					array( 'diocesis_id' => '46', 'diocesis' => 'VALENCIA', 'fecha_inicio' => '2027-02-18', 'fecha_final' => '2027-02-21', 'numero' => 171, 'tipo' => 'Mixto', 'anulado' => false, 'email' => 'palanca@cursillosvalencia.es' ),
					array( 'diocesis_id' => '289', 'diocesis' => 'GETAFE', 'fecha_inicio' => '2026-12-10', 'fecha_final' => '2026-12-13', 'numero' => 157, 'tipo' => 'Mixto', 'anulado' => false, 'email' => 'x' ),
					array( 'diocesis_id' => '46', 'diocesis' => 'VALENCIA', 'fecha_inicio' => '2026-12-04', 'fecha_final' => '2026-12-07', 'numero' => null, 'tipo' => 'Mixto', 'anulado' => true, 'email' => '' ),
					array( 'diocesis_id' => '2', 'diocesis' => 'ALBACETE', 'fecha_inicio' => '2026-12-03', 'fecha_final' => '2026-12-06', 'numero' => 178, 'tipo' => 'Mixto', 'anulado' => false, 'email' => '' ),
				),
			)
		);
		$lista = Datos::cursillos( (string) $json, '2026-12-13', '46' );
		igual( array( '289-2026-12-10', '46-2027-02-18' ), array_column( $lista, 'clave' ) );
		igual( true, $lista[0]['ahora'] );
		igual( false, $lista[0]['abierto'] );
		igual( '', $lista[0]['correo'] );
		igual( 'Valencia', $lista[1]['diocesis'] );
		igual( false, $lista[1]['abierto'] );
		igual( true, Datos::abierto( '2027-02-18', '2027-02-21', '2027-01-19' ) );
		igual( false, Datos::abierto( '2027-02-18', '2027-02-21', '2027-02-22' ) );
		igual( array(), Datos::cursillos( 'no es json', '2026-12-13', '46' ) );
	}
);

prueba(
	'mensajes de la lista cerrada y origen',
	function () {
		$m = Reglas::mensajes( "Rezo por vosotros\n\n  Ofrezco mi Eucaristía \nRezo por vosotros" );
		igual( array( 'Rezo por vosotros', 'Ofrezco mi Eucaristía' ), $m );
		igual( 1, Reglas::mensaje( '1', $m ) );
		igual( null, Reglas::mensaje( '2', $m ) );
		igual( null, Reglas::mensaje( 'hola', $m ) );
		igual( 'p:GT', Reglas::origen( 'p:GT' ) );
		igual( 'd:VALENCIA', Reglas::origen( 'd:VALENCIA' ) );
		igual( null, Reglas::origen( 'p:XX' ) );
		igual( null, Reglas::origen( 'Valencia' ) );
	}
);

prueba(
	'la ficha del formulario frena los envíos automáticos',
	function () {
		$ficha = Reglas::ficha( 1000, 'clave' );
		igual( true, Reglas::ficha_valida( $ficha, 'clave', 1010 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'clave', 1001 ) );
		igual( false, Reglas::ficha_valida( $ficha, 'otra', 1010 ) );
	}
);

echo "\n" . ( $total - $fallos ) . "/$total pruebas correctas\n";
exit( $fallos ? 1 : 0 );
