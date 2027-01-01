#!/usr/bin/env bash
# 配布用の zip を作る。鍵・データ・デモの設定は入れない。
set -euo pipefail
cd "$(dirname "$0")/.."
out=outputs/kurage-gikai.zip; tmp=$(mktemp -d); trap 'rm -rf "$tmp"' EXIT; d="$tmp/kurage-gikai"; mkdir -p "$d/public" "$d/docs" "$d/tests" "$d/demo"
cp public/*.php public/kgikai_config.php.example public/kgikai-mascot.png public/.htaccess "$d/public/"; rm -f "$d/public/kgikai_config.php"
cp README.md LICENSE "$d/"; cp docs/*.md "$d/docs/"; cp tests/*.php tests/*.py "$d/tests/"; cp demo/index.php demo/kgikai_config.php demo/.htaccess "$d/demo/"; mkdir -p "$d/scripts" "$d/data"; cp scripts/*.py scripts/*.php "$d/scripts/"; cp -r data/okinoshima "$d/data/"
if find "$d" \( -name '*.sqlite*' -o -name kgikai_data -o -name kgikai_llm_config.php -o -name '.env*' -o -name '__pycache__' \) | grep -q . || [ -e "$d/public/kgikai_config.php" ]; then echo "設定かデータが混ざった。止める" >&2; exit 1; fi
if grep -rqE "sk-[A-Za-z0-9]{20}|/home/[a-z]+/|192\.168\.|RELAY_" "$d"; then echo "鍵か社内の場所らしい文字がある。止める" >&2; exit 1; fi
rm -f "$out"; (cd "$tmp" && zip -qrX - kurage-gikai) > "$out"; unzip -l "$out"
