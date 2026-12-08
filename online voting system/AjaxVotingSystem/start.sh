#!/usr/bin/env bash
set -euo pipefail

PROJECT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PORT="${1:-${PORT:-0}}"

if ! command -v php >/dev/null 2>&1; then
  echo "PHP is required but was not found in PATH." >&2
  exit 1
fi

if ! command -v python3 >/dev/null 2>&1; then
  echo "Python 3 is required to allocate a free port." >&2
  exit 1
fi

if [[ "$PORT" == "0" ]]; then
  PORT="$(python3 - <<'PY'
import socket
s = socket.socket()
s.bind(('127.0.0.1', 0))
print(s.getsockname()[1])
s.close()
PY
)"
fi

cd "$PROJECT_DIR"

echo "Starting University Online Voting System on http://127.0.0.1:${PORT}/"
php -S "127.0.0.1:${PORT}" -t .
