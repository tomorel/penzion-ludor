#!/usr/bin/env bash
set -euo pipefail

PID_FILE=".php-server.pid"

if [[ ! -f "$PID_FILE" ]]; then
  echo "PID soubor neexistuje, server pravděpodobně neběží."
  exit 0
fi

PID="$(cat "$PID_FILE" 2>/dev/null || true)"
if [[ -n "$PID" ]] && kill -0 "$PID" 2>/dev/null; then
  kill "$PID"
  echo "Server zastaven (PID: $PID)."
else
  echo "Proces už neběží."
fi

rm -f "$PID_FILE"
