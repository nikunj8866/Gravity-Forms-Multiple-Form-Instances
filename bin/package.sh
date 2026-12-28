#!/usr/bin/env bash
# Builds build/multiple-gf-form-on-single-page.zip for upload to WordPress.org,
# excluding everything listed in .distignore.
set -euo pipefail

SLUG="multiple-gf-form-on-single-page"
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
BUILD="$ROOT/build"

rm -rf "$BUILD"
mkdir -p "$BUILD/$SLUG"

rsync -a --exclude-from="$ROOT/.distignore" "$ROOT/" "$BUILD/$SLUG/"

(cd "$BUILD" && zip -qr "$SLUG.zip" "$SLUG")

echo "Created $BUILD/$SLUG.zip"
