# core_decolores

Tema y plugins de WordPress para la web del Secretariado de los Cursillos de Cristiandad de la Diócesis de Valencia.

El objetivo es una web que sea el lugar de referencia común del movimiento en la diócesis y que funcione con la mínima intervención humana: la programación anual se carga de una vez, cada actividad tiene su página generada automáticamente y la web se conecta con las redes sociales del Secretariado.

## Documentación

| Documento | Para qué |
|---|---|
| [Descripción del producto](docs/PRODUCTO.md) | Qué web tendremos al terminar, de qué piezas está hecha y en qué estado está cada una |
| [Método de trabajo](docs/METODO_MADE_WORDPRESS.md) | Cómo se construye, prueba e instala todo lo que hay en este repositorio |
| [Estado del proyecto](docs/ESTADO.md) | Qué está hecho, qué está en curso y qué falta |
| [Decisiones](docs/DECISIONES.md) | Lo decidido y por qué |
| [Histórico](docs/historico/) | Diagnóstico inicial (diciembre de 2026) y guías de partida; no se actualizan |
| [Manual del gestor](docs/MANUAL_GESTOR.md) | Qué hacer en el panel de WordPress, paso a paso |
| [Runbook](docs/RUNBOOK.md) | Instalación, actualización y recuperación |

## Estructura

```
plugins/   plugins propios, uno por directorio
themes/    tema propio
docs/      documentación del proyecto
versiones/ ZIP instalable vigente de cada componente
tools/     scripts de empaquetado y comprobación
```

## Instalación

El ZIP instalable vigente de cada componente está en la carpeta [`versiones/`](versiones/). Los pasos están en el [runbook](docs/RUNBOOK.md).

## Licencia

GPL-2.0-or-later. Ver [LICENSE](LICENSE).
