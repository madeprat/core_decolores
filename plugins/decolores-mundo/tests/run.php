<?php
/**
 * Tests sin dependencias. Uso: php tests/run.php
 *
 * @package DeColores\Mundo
 */

declare( strict_types=1 );

namespace DeColores\Mundo\Tests;

use DeColores\Mundo\App;
use DeColores\Mundo\Datos;
use DeColores\Mundo\Lugares;
use DeColores\Mundo\Reglas;

foreach ( array( 'Lugares', 'Datos', 'Reglas', 'App' ) as $clase ) {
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

prueba(
	'los Cursillos de los eventos son de la diócesis y se sitúan en ella',
	function () {
		$eventos = array(
			array( 'id' => 12, 'titulo' => 'Cursillo nº 85 de Hombres', 'inicio' => '2027-01-14 00:00:00', 'fin' => '2027-01-17 23:59:59', 'numero' => '', 'tipo' => '', 'lat' => '', 'lng' => '' ),
			array( 'id' => 13, 'titulo' => 'Cursillo de Mujeres', 'inicio' => '2027-03-04 00:00:00', 'fin' => '2027-03-07 23:59:59', 'numero' => '86', 'tipo' => 'Mujeres', 'lat' => '15.2', 'lng' => '-89.1' ),
		);
		$lista = Datos::locales( $eventos, '2026-12-20', 'Izabal', array( 15.73, -88.59 ) );
		igual( 'e12-2027-01-14', $lista[0]['clave'] );
		igual( 85, $lista[0]['numero'] );
		igual( 'Izabal', $lista[0]['diocesis'] );
		igual( array( 15.73, -88.59 ), array( $lista[0]['lat'], $lista[0]['lng'] ) );
		igual( true, $lista[0]['propio'] );
		igual( true, $lista[0]['abierto'] );
		igual( false, $lista[1]['abierto'] );
		igual( array( 15.2, -89.1 ), array( $lista[1]['lat'], $lista[1]['lng'] ) );
		igual( 86, $lista[1]['numero'] );
	}
);

prueba(
	'los propios salen de los eventos de la web y los demás del servicio nacional',
	function () {
		$json       = '{"cursillos":[{"diocesis_id":"46","diocesis":"VALENCIA","numero":"171","fecha_inicio":"2027-01-14","fecha_final":"2027-01-17"},{"diocesis_id":"28","diocesis":"MADRID","numero":"900","fecha_inicio":"2027-01-21","fecha_final":"2027-01-24"}]}';
		$nacionales = Datos::cursillos( $json, '2026-12-20', '46' );
		$locales    = Datos::locales( array( array( 'id' => 5, 'titulo' => 'Cursillo', 'inicio' => '2027-01-14 00:00:00', 'fin' => '2027-01-17 23:59:59' ), array( 'id' => 6, 'titulo' => 'Cursillo', 'inicio' => '2027-02-11 00:00:00', 'fin' => '2027-02-14 23:59:59' ) ), '2026-12-20', 'Valencia', null );
		$lista      = Datos::combinar( $nacionales, $locales );
		igual( array( 'e5-2027-01-14', '28-2027-01-21', 'e6-2027-02-11' ), array_column( $lista, 'clave' ) );
	}
);

prueba(
	'la aplicación solo recibe los Cursillos de la diócesis que admiten palancas, con su enlace',
	function () {
		$json    = '{"cursillos":[{"diocesis_id":"28","diocesis":"MADRID","numero":"900","fecha_inicio":"2027-01-07","fecha_final":"2027-01-10"}]}';
		$locales = Datos::locales( array( array( 'id' => 5, 'titulo' => 'Cursillo nº 171', 'inicio' => '2027-01-14 00:00:00', 'fin' => '2027-01-17 23:59:59' ), array( 'id' => 6, 'titulo' => 'Cursillo', 'inicio' => '2027-02-11 00:00:00', 'fin' => '2027-02-14 23:59:59' ) ), '2026-12-27', 'Valencia', null );
		$todos   = Datos::combinar( Datos::cursillos( $json, '2026-12-27', '46' ), $locales );
		$lista   = App::cursillos( $todos, 'https://ejemplo.org/palancas/' );
		igual( array( 'e5-2027-01-14' ), array_column( $lista, 'clave' ) );
		igual( 171, $lista[0]['numero'] );
		igual( 'https://ejemplo.org/palancas/?cursillo=e5-2027-01-14', $lista[0]['enlace'] );
		igual( 'https://ejemplo.org/?page_id=3&cursillo=e5-2027-01-14', App::cursillos( $todos, 'https://ejemplo.org/?page_id=3' )[0]['enlace'] );
		igual( '', App::cursillos( $todos, '' )[0]['enlace'] );
	}
);

prueba(
	'identificador de envío para no guardar dos veces la misma palanca',
	function () {
		igual( '3f2b8c1e-9a4d-4c7e-8b21-0d5e6f7a8b9c', Reglas::envio( '3f2b8c1e-9a4d-4c7e-8b21-0d5e6f7a8b9c' ) );
		igual( '', Reglas::envio( '' ) );
		igual( '', Reglas::envio( 'corto' ) );
		igual( '', Reglas::envio( "3f2b8c1e-9a4d-4c7e' OR 1=1" ) );
	}
);

prueba(
	'las coordenadas se pegan como las copia Google Maps',
	function () {
		igual( array( 15.73, -88.59 ), Reglas::coordenadas( '15.73, -88.59' ) );
		igual( array( 15.7301, -88.5912 ), Reglas::coordenadas( ' 15.730123,-88.591234 ' ) );
		igual( null, Reglas::coordenadas( 'Puerto Barrios' ) );
		igual( null, Reglas::coordenadas( '95, 10' ) );
	}
);

prueba(
	'la página «Palancas» se hace con el mismo código en decolores-mundo y decolores-palancas',
	function () {
		$otro = dirname( __DIR__, 2 ) . '/decolores-palancas/includes/Pagina.php';
		if ( ! is_readable( $otro ) ) {
			return;
		}
		$igualar = static fn( string $f ): string => str_replace( array( 'Palancas;', 'Mundo;', 'DeColores\\Palancas', 'DeColores\\Mundo' ), 'X', (string) file_get_contents( $f ) );
		igual( $igualar( dirname( __DIR__ ) . '/includes/Pagina.php' ), $igualar( $otro ) );
	}
);

echo "\n" . ( $total - $fallos ) . "/$total pruebas correctas\n";
exit( $fallos ? 1 : 0 );
