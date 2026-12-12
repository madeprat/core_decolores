# Instrucciones para asistentes IA

Este repositorio contiene el tema y los plugins de la web de los Cursillos de Cristiandad de Valencia. Se trabaja con el **Método MADE para WordPress** (`docs/METODO_MADE_WORDPRESS.md`), perfil Plugin.

## Antes de empezar cada sesión

Leer, en este orden:

1. este archivo;
2. `docs/PRODUCTO.md` (qué producto se construye);
3. `docs/ESTADO.md`;
4. las decisiones vigentes de `docs/DECISIONES.md`;
5. el Issue o el plan de la entrega en curso (para la E2, `docs/E2_MAPA_CONTENIDOS.md`).

Lo decidido no se vuelve a preguntar.

## Reglas

- Todo cambio entra en `main` mediante pull request con la CI en verde. Ramas `feature/`, `fix/`, `docs/`.
- El asistente sube él mismo los cambios; nunca pide a nadie que copie código a mano en WordPress.
- Prefijo `decolores`, espacio de nombres PHP `DeColores`, dominio de traducción `decolores`.
- PHP mínimo 8.2. Nada de código en `functions.php`, editor de archivos de WordPress ni plugins de fragmentos. No se usa Elementor ni otros constructores de páginas.
- Los datos viven en los plugins; el tema solo presenta. Los plugins llevan sus plantillas y funcionan con cualquier tema.
- Nada fijo en el código: diócesis, textos pastorales, teléfonos, enlaces y logotipos son configurables.
- Sin librerías, fuentes ni iconos desde CDN: todo incluido en el componente.
- Seguridad: permisos en servidor, nonces, sanitización de entradas, escape de salidas, consultas preparadas, límites y protección contra spam en todo punto de acceso público.
- Datos personales: los mínimos, con plazo de borrado, nunca en pruebas ni analítica. Cualquier formulario que recoja datos de personas requiere aprobación previa.
- Versiones: cabecera, constante, `readme` y changelog con fecha se actualizan juntos. Etiqueta `<componente>/vX.Y.Z`.
- Si un script o flujo falla, se corrige ese mismo script o flujo; no se escribe otro.
- Al cerrar cada entrega: actualizar `docs/ESTADO.md`, `docs/DECISIONES.md` y, si cambia el uso, `docs/MANUAL_GESTOR.md`.

## Consultar a Made antes de

1. contradecir una decisión registrada;
2. añadir o quitar alcance;
3. hacer algo irreversible o que toque datos reales;
4. generar un coste o contratar un servicio externo.

## Instrucciones para personas

Cuando haya que dar pasos a Paco, a la responsable de redes o al hosting: pasos exactos en el panel, en lenguaje sencillo, sin suponer conocimientos técnicos.

## Herramientas

- `tools/build-zip.sh <directorio>`: empaqueta un componente en `dist/` y comprueba que cabe en el límite de subida del servidor.
- CI: `.github/workflows/ci.yml` (cada pull request) y `.github/workflows/release.yml` (al etiquetar una versión).
