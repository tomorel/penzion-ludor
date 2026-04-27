#!/usr/bin/env bash
set -euo pipefail

HOST="127.0.0.1"
PORT="8000"
PID_FILE=".php-server.pid"
LOG_FILE=".php-server.log"
URL="http://${HOST}:${PORT}/index.php"

if [[ -f "$PID_FILE" ]]; then
  OLD_PID="$(cat "$PID_FILE" 2>/dev/null || true)"
  if [[ -n "${OLD_PID}" ]] && kill -0 "$OLD_PID" 2>/dev/null; then
    echo "Server už běží (PID: $OLD_PID)."
    echo "Otevírám ${URL}"
  else
    rm -f "$PID_FILE"
  fi
fi

if [[ ! -f "$PID_FILE" ]]; then
  nohup php -S "$HOST:$PORT" > "$LOG_FILE" 2>&1 &
  SERVER_PID=$!
  echo "$SERVER_PID" > "$PID_FILE"
  sleep 1
  echo "Server spuštěn na ${URL} (PID: $SERVER_PID)"
fi

if command -v xdg-open >/dev/null 2>&1; then
  xdg-open "$URL" >/dev/null 2>&1 || true
elif command -v open >/dev/null 2>&1; then
  open "$URL" >/dev/null 2>&1 || true
elif command -v start >/dev/null 2>&1; then
  start "$URL" >/dev/null 2>&1 || true
fi

echo "Hotovo. Pro zastavení použij: ./stop.sh"
