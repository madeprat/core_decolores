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
| [Diagnóstico inicial](docs/DIAGNOSTICO_INICIAL.md) | Situación técnica de la web en diciembre de 2026 y recomendaciones |
| [Manual del gestor](docs/MANUAL_GESTOR.md) | Qué hacer en el panel de WordPress, paso a paso |
| [Runbook](docs/RUNBOOK.md) | Instalación, actualización y recuperación |

## Estructura

```
plugins/   plugins propios, uno por directorio
themes/    tema propio
docs/      documentación del proyecto
tools/     scripts de empaquetado y comprobación
```

## Instalación

Cada componente se publica como versión en GitHub con su ZIP instalable. El procedimiento está en el [método de trabajo](docs/METODO_MADE_WORDPRESS.md#9-instalación-y-actualización).

## Licencia

GPL-2.0-or-later. Ver [LICENSE](LICENSE).
