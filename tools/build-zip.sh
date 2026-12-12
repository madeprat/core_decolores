#!/usr/bin/env bash
# Empaqueta componentes (plugins/<slug> o themes/<slug>) en dist/<slug>.zip.
#
# Uso:
#   tools/build-zip.sh [--publicar|--comprobar] [plugins/<slug> ...]
#
#   sin opción    empaqueta en dist/ (todos los componentes o los indicados)
#   --publicar    además copia cada ZIP a versiones/<slug>.zip, que es el que se
#                 sube al repositorio y se instala en WordPress
#   --comprobar   comprueba que versiones/<slug>.zip existe y tiene exactamente
#                 los mismos archivos que el código (lo usa la CI)
#
# Variables:
#   MAX_ZIP_BYTES     límite de subida del servidor (por defecto 2 MB)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
DIST="$ROOT/dist"
VERSIONES="$ROOT/versiones"
MAX_ZIP_BYTES="${MAX_ZIP_BYTES:-2097152}"
MODO=""
if [ "${1:-}" = "--publicar" ] || [ "${1:-}" = "--comprobar" ]; then MODO="$1"; shift; fi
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

  zip="$DIST/$slug.zip"
  rm -f "$zip"
  (cd "$(dirname "$dir")" && zip -qr "$zip" "$slug" \
    -x "$slug/tests/*" "$slug/.distignore" "$slug/node_modules/*" "$slug/phpunit.xml*" "$slug/.*")

  size="$(stat -c %s "$zip")"
  echo "$slug $version → dist/$slug.zip ($size bytes)"
  if [ "$size" -gt "$MAX_ZIP_BYTES" ]; then
    echo "ERROR: $slug.zip supera el límite de subida ($MAX_ZIP_BYTES bytes)"; fail=1
  fi

  if [ "$MODO" = "--publicar" ]; then
    mkdir -p "$VERSIONES"
    cp "$zip" "$VERSIONES/$slug.zip"
    echo "  → versiones/$slug.zip"
  elif [ "$MODO" = "--comprobar" ]; then
    publicado="$VERSIONES/$slug.zip"
    if [ ! -f "$publicado" ]; then
      echo "ERROR: falta versiones/$slug.zip. Ejecuta tools/build-zip.sh --publicar $comp y súbelo"; fail=1; continue
    fi
    tmp="$(mktemp -d)"
    mkdir -p "$tmp/nuevo" "$tmp/publicado"
    unzip -q "$zip" -d "$tmp/nuevo"
    unzip -q "$publicado" -d "$tmp/publicado"
    if diff -rq "$tmp/nuevo" "$tmp/publicado" >/dev/null; then
      echo "  versiones/$slug.zip coincide con el código ($version)"
    else
      echo "ERROR: versiones/$slug.zip no coincide con el código. Ejecuta tools/build-zip.sh --publicar $comp y súbelo"
      diff -rq "$tmp/nuevo" "$tmp/publicado" | head -10
      fail=1
    fi
    rm -rf "$tmp"
  fi
done

exit "$fail"
