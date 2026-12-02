#!/usr/bin/env bash
# Local development server with a SQLite database (no MySQL needed).
# Usage: scripts/dev.sh [port]   (set SITE_CONFIG to use another config file)
set -euo pipefail
cd "$(dirname "$0")/.."
PORT="${1:-8080}"
export TEST_DB="${TEST_DB:-$PWD/tests/artifacts/dev.sqlite}"
export SITE_CONFIG="${SITE_CONFIG:-$PWD/tests/fixtures/config.test.php}"
mkdir -p "$(dirname "$TEST_DB")"
php -r '$db = new PDO("sqlite:" . getenv("TEST_DB")); $db->exec(file_get_contents("sql/schema.sqlite.sql"));'
echo "Serving http://localhost:$PORT  (config: $SITE_CONFIG)"
exec php -S "localhost:$PORT" -t public tests/dev-router.php
