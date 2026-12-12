#!/usr/bin/env bash
# Empaqueta componentes (plugins/<slug> o themes/<slug>) en dist/<slug>.zip.
#
# Uso:
#   tools/build-zip.sh                    empaqueta todos los componentes
#   tools/build-zip.sh plugins/<slug>     empaqueta uno
#
# Variables:
#   MAX_ZIP_BYTES     límite de subida del servidor (por defecto 2 MB)
#   EXPECTED_VERSION  si se indica, la cabecera "Version:" debe coincidir
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
MAX_ZIP_BYTES="${MAX_ZIP_BYTES:-2097152}"
mkdir -p "$DIST"

if [ "$#" -gt 0 ]; then
  COMPONENTS=("$@")
else
  mapfile -t COMPONENTS < <(cd "$ROOT" && find plugins themes -mindepth 1 -maxdepth 1 -type d 2>/dev/null | sort)
fi

if [ "${#COMPONENTS[@]}" -eq 0 ]; then
  echo "No hay componentes que empaquetar."
  exit 0
fi

fail=0
for comp in "${COMPONENTS[@]}"; do
  comp="${comp%/}"
  dir="$ROOT/$comp"
  slug="$(basename "$comp")"
  [ -d "$dir" ] || { echo "ERROR: no existe $comp"; fail=1; continue; }

  # Archivo con la cabecera de versión: style.css en temas, <slug>.php en plugins.
  if [[ "$comp" == themes/* ]]; then header="$dir/style.css"; else header="$dir/$slug.php"; fi
  [ -f "$header" ] || { echo "ERROR: falta $(realpath --relative-to="$ROOT" "$header")"; fail=1; continue; }

  version="$(grep -m1 -E '^[[:space:]]*\*?[[:space:]]*Version:' "$header" | sed -E 's/.*Version:[[:space:]]*//' | tr -d '[:space:]')"
  [ -n "$version" ] || { echo "ERROR: $slug no declara Version en su cabecera"; fail=1; continue; }
  if [ -n "${EXPECTED_VERSION:-}" ] && [ "$version" != "$EXPECTED_VERSION" ]; then
    echo "ERROR: $slug declara $version y la etiqueta pide $EXPECTED_VERSION"; fail=1; continue
  fi

  zip="$DIST/$slug.zip"
  rm -f "$zip"
  (cd "$(dirname "$dir")" && zip -qr "$zip" "$slug" \
    -x "$slug/tests/*" "$slug/.distignore" "$slug/node_modules/*" "$slug/phpunit.xml*" "$slug/.*")

  size="$(stat -c %s "$zip")"
  echo "$slug $version → dist/$slug.zip ($size bytes)"
  if [ "$size" -gt "$MAX_ZIP_BYTES" ]; then
    echo "ERROR: $slug.zip supera el límite de subida ($MAX_ZIP_BYTES bytes)"; fail=1
  fi
done

exit "$fail"
