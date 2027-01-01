#!/bin/bash
# デモ一式を outputs/devgate/ に組む（手元の確かめ http://127.0.0.1:18401/kgikai/ と、proto.exbridge.jp/kgikai/ へ送る中身は同じ）。
# AI のつなぎ先の合言葉は kaima/.env の RELAY_CLIENT_KGIKAI から kgikai_llm_config.php に書く（リポジトリには入れない）。
#   bash scripts/build_demo.sh [--llm-off]
set -euo pipefail
cd "$(dirname "$0")/.."
OUT=outputs/devgate
rm -rf "$OUT"; mkdir -p "$OUT/kgikai_data"
cp public/*.php public/kgikai-mascot.png "$OUT/"
rm -f "$OUT/kgikai_config.php" "$OUT/kgikai_llm_config.php"
cp demo/.htaccess demo/kgikai_config.php "$OUT/"
[ -f demo/index.php ] && cp demo/index.php "$OUT/"
[ -f outputs/kgikai-ogp.png ] && cp outputs/kgikai-ogp.png "$OUT/"
[ -f outputs/kgikai-gamen.png ] && cp outputs/kgikai-gamen.png "$OUT/"
printf 'Require all denied\n' > "$OUT/kgikai_data/.htaccess"
php scripts/import.php data/okinoshima --replace --data "$OUT/kgikai_data"
if [ "${1:-}" != "--llm-off" ]; then
  TOKEN=$(grep '^RELAY_CLIENT_KGIKAI=' ../kaima/.env | cut -d= -f2-)
  [ -n "$TOKEN" ] || { echo "kaima/.env に RELAY_CLIENT_KGIKAI がありません" >&2; exit 1; }
  umask 077
  printf "<?php\n// 当社の共通の gemma4 中継（kaima/relay）。リポジトリに入れない\ndefine('KG_LLM_BASE', 'http://exbridge.ddns.net:18343/v1');\ndefine('KG_LLM_TOKEN', '%s');\n" "$TOKEN" > "$OUT/kgikai_llm_config.php"
fi
chmod -R a+rX "$OUT"; [ -f "$OUT/kgikai_llm_config.php" ] && chmod 600 "$OUT/kgikai_llm_config.php"
echo "組みました: $OUT"
