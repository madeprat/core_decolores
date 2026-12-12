<?php
/**
 * Almacén en memoria para los tests.
 *
 * @package DeColores\Actividades
 */

namespace DeColores\Actividades\Tests;

use DeColores\Actividades\AlmacenEventos;
use DeColores\Actividades\Cursillo;

final class AlmacenMemoria implements AlmacenEventos {

	/** @var array<string,array<string,mixed>> */
	public array $eventos = array();

	/** @var array<int,string> */
	private array $ids = array();

	public function buscar( string $clave ): ?int {
		$id = array_search( $clave, $this->ids, true );
		return false === $id ? null : $id;
	}

	public function descartado( int $evento_id ): bool {
		return ! empty( $this->eventos[ $this->ids[ $evento_id ] ]['papelera'] );
	}

	public function huella( int $evento_id ): string {
		return $this->eventos[ $this->ids[ $evento_id ] ]['huella'];
	}

	public function crear( Cursillo $c ): int {
		$id               = count( $this->ids ) + 1;
		$this->ids[ $id ] = $c->clave();
		$this->eventos[ $c->clave() ] = array( 'lugar' => '', 'papelera' => false ) + $this->campos( $c );
		return $id;
	}

	public function actualizar( int $evento_id, Cursillo $c ): void {
		$this->eventos[ $this->ids[ $evento_id ] ] = $this->campos( $c ) + $this->eventos[ $this->ids[ $evento_id ] ];
	}

	public function sincronizados_entre( string $desde, string $hasta ): array {
		$r = array();
		foreach ( $this->ids as $id => $clave ) {
			$inicio = $this->eventos[ $clave ]['inicio'];
			if ( $inicio >= $desde && $inicio <= $hasta && empty( $this->eventos[ $clave ]['papelera'] ) ) {
				$r[ $clave ] = $id;
			}
		}
		return $r;
	}

	/** @return array<string,mixed> */
	private function campos( Cursillo $c ): array {
		return array(
			'titulo'  => $c->titulo(),
			'inicio'  => $c->fecha_inicio,
			'fin'     => $c->fecha_final,
			'anulado' => $c->anulado,
			'huella'  => $c->huella(),
		);
	}
}
