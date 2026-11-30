#!/usr/bin/env bash
#
# Baut die Release-Pakete für Theme und mu-plugin.
#
#   bin/release.sh          → dist/duxaquila-theme-<version>.zip
#                             dist/duxaquila-core-<version>.zip
#
# Pfade (relativ zum Repo-Hauptverzeichnis) stehen unten unter KONFIGURATION.
# Einmalig überschreiben geht auch per Umgebungsvariable:
#   THEME_DIR=wp-content/themes/duxaquila CORE_FILE=wp-content/mu-plugins/duxaquila-core.php bin/release.sh
#
# Die Versionen kommen aus den Datei-Headern. Das Skript bricht ab, wenn
# Header und PHP-Konstante nicht übereinstimmen oder eine PHP-Datei
# einen Syntaxfehler hat.

set -euo pipefail

# === KONFIGURATION =========================================================
# Pfade relativ zum Repo-Hauptverzeichnis. An deine Struktur anpassen.
THEME_DIR="${THEME_DIR:-themes/duxaquila}"
CORE_FILE="${CORE_FILE:-plugins/mu-plugins/duxaquila-core.php}"
DIST_DIR="${DIST_DIR:-dist}"
# ===========================================================================

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"

rot()  { printf '\033[31m%s\033[0m\n' "$*" >&2; }
gruen(){ printf '\033[32m%s\033[0m\n' "$*"; }
fehler(){ rot "Fehler: $*"; exit 1; }

# Relative Pfade auf das Repo beziehen
[[ "$THEME_DIR" = /* ]] || THEME_DIR="$ROOT/$THEME_DIR"
[[ "$CORE_FILE" = /* ]] || CORE_FILE="$ROOT/$CORE_FILE"
[[ "$DIST_DIR"  = /* ]] || DIST_DIR="$ROOT/$DIST_DIR"
DIST="$DIST_DIR"

# Hilfe bei falschem Pfad: zeigt, wo die Dateien tatsächlich liegen
fundorte() {
	find "$ROOT" \( -name .git -o -name node_modules -o -name dist -o -name vendor \) -prune -o "$@" -print 2>/dev/null \
		| sed "s#^$ROOT/#  #"
}

command -v zip >/dev/null || fehler "zip ist nicht installiert (sudo apt install zip)."

if [[ ! -f "$THEME_DIR/style.css" ]]; then
	rot "Fehler: Kein Theme unter ${THEME_DIR#$ROOT/}/ (style.css fehlt)."
	treffer="$(find "$ROOT" \( -name .git -o -name node_modules -o -name dist \) -prune -o -name style.css -print 2>/dev/null \
		| xargs -r grep -l 'Theme Name:[[:space:]]*Dux Aquila' | xargs -r -n1 dirname | sed "s#^$ROOT/#  #")"
	[[ -n "$treffer" ]] && rot "Gefunden unter:"$'\n'"$treffer"$'\n'"→ THEME_DIR oben im Skript anpassen."
	exit 1
fi
if [[ ! -f "$CORE_FILE" ]]; then
	rot "Fehler: mu-plugin nicht gefunden: ${CORE_FILE#$ROOT/}"
	treffer="$(fundorte -name 'duxaquila-core.php' -type f)"
	[[ -n "$treffer" ]] && rot "Gefunden unter:"$'\n'"$treffer"$'\n'"→ CORE_FILE oben im Skript anpassen."
	exit 1
fi
grep -q 'Theme Name:[[:space:]]*Dux Aquila' "$THEME_DIR/style.css" \
	|| fehler "${THEME_DIR#$ROOT/}/style.css ist nicht das Dux-Aquila-Theme."

echo "Theme:     ${THEME_DIR#$ROOT/}"
echo "mu-plugin: ${CORE_FILE#$ROOT/}"

# --- Versionen lesen -------------------------------------------------------
header_version() { grep -m1 -E "^[[:space:]/*]*Version:" "$1" | sed -E 's/.*Version:[[:space:]]*//; s/[[:space:]]*$//'; }
konstante()      { grep -m1 -E "$2[[:space:]]*=" "$1" | sed -E "s/.*=[[:space:]]*'([^']+)'.*/\1/"; }

THEME_V="$(header_version "$THEME_DIR/style.css")"
THEME_K="$(konstante "$THEME_DIR/functions.php" 'DUX_THEME_VERSION')"
CORE_V="$(header_version "$CORE_FILE")"
CORE_K="$(konstante "$CORE_FILE" 'DUX_CORE_VERSION')"

[[ -n "$THEME_V" && -n "$CORE_V" ]] || fehler "Version im Header nicht gefunden."
[[ "$THEME_V" == "$THEME_K" ]] || fehler "Theme: style.css sagt $THEME_V, DUX_THEME_VERSION sagt $THEME_K."
[[ "$CORE_V"  == "$CORE_K"  ]] || fehler "mu-plugin: Header sagt $CORE_V, DUX_CORE_VERSION sagt $CORE_K."

# --- PHP prüfen ------------------------------------------------------------
if command -v php >/dev/null; then
	while IFS= read -r -d '' f; do
		php -l "$f" >/dev/null 2>&1 || { php -l "$f"; fehler "Syntaxfehler in ${f#$ROOT/}"; }
	done < <(find "$THEME_DIR" "$CORE_FILE" -name '*.php' -print0)
	php -r 'json_decode(file_get_contents($argv[1]), false, 512, JSON_THROW_ON_ERROR);' "$THEME_DIR/theme.json" \
		|| fehler "theme.json ist kein gültiges JSON."
else
	rot "Hinweis: php nicht gefunden – Syntaxprüfung übersprungen."
fi

# --- Pakete bauen ----------------------------------------------------------
mkdir -p "$DIST"
THEME_ZIP="$DIST/duxaquila-theme-$THEME_V.zip"
CORE_ZIP="$DIST/duxaquila-core-$CORE_V.zip"
rm -f "$THEME_ZIP" "$CORE_ZIP"

# Im ZIP heißt der Ordner immer „duxaquila“ – egal wie er im Repo heißt.
# Sonst legt WordPress beim Hochladen ein zweites Theme an, statt das alte zu ersetzen.
TMP="$(mktemp -d)"; trap 'rm -rf "$TMP"' EXIT
mkdir -p "$TMP/duxaquila"
( cd "$THEME_DIR" && tar --exclude='.DS_Store' --exclude='Thumbs.db' --exclude='*.swp' --exclude='.git' -cf - . ) | ( cd "$TMP/duxaquila" && tar -xf - )
( cd "$TMP" && zip -qr "$THEME_ZIP" duxaquila )
( cd "$(dirname "$CORE_FILE")" && zip -q "$CORE_ZIP" duxaquila-core.php )

gruen "Theme     $THEME_V  →  ${THEME_ZIP#$ROOT/}  ($(du -h "$THEME_ZIP" | cut -f1))"
gruen "mu-plugin $CORE_V  →  ${CORE_ZIP#$ROOT/}  ($(du -h "$CORE_ZIP" | cut -f1))"
