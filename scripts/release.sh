#!/usr/bin/env bash
# Builds the zip to upload into InfinityFree htdocs/ from the committed public/ folder.
# Uses git archive, so only committed files are included (config.php with secrets never is).
# Usage: scripts/release.sh [git-ref]   (default: HEAD)
set -euo pipefail
cd "$(dirname "$0")/.."
REF="${1:-HEAD}"
NAME="$(git describe --tags --always "$REF")"
mkdir -p dist
OUT="dist/htdocs-$NAME.zip"
git archive --format=zip -o "$OUT" "$REF:public"
echo "Created $OUT from $(git rev-parse --short "$REF")"
unzip -l "$OUT" | tail -n +4 | head -n -2 | awk '{print "  " $4}'
