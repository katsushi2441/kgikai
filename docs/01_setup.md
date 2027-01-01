# 置き方

## 要るもの

- PHP 8.1 以上（PDO SQLite・mbstring。AI を使うなら curl）
- 書き込めるフォルダ1つ（データベース `kgikai_data/`）

## 手順

1. `public/` の中身（`.htaccess` も）を公開フォルダに置く。
2. `kgikai_config.php.example` を `kgikai_config.php` という名前にして、次を書く。
   - `KG_COUNCIL` … 画面に出す議会の名前
   - `KG_ADMIN_PASS` … 取り込みの画面の合言葉（12字以上）
   - `KG_SOURCE_NOTE` … 画面の下に出す出典の文
3. ブラウザで `kgikai.php` を開く。`kgikai_data/` が作られ、外から読めないように `.htaccess` が置かれます。
   公開フォルダの外に置けるなら `KG_DATA_DIR` でそちらを指すほうが安全です。
4. `kgikai.php?p=admin` で合言葉を入れ、CSV を取り込む（[03_data.md](03_data.md)）。

## AI（下書き・言い換えで探す）

`KG_LLM_BASE` に OpenAI 互換の chat/completions の URL（末尾は `/v1`）を書いたときだけ使います。
社内で動かす Ollama（gemma4 など）・契約している API のどちらでも構いません。空なら外へは何も送りません。

- 下書きは1時間に `KG_DRAFT_PER_HOUR` 回（接続元ごと）・`KG_DRAFT_PER_HOUR_ALL` 回（全体）まで。
- 思考型のモデル（gemma4 など）は、思考を切る指定（`reasoning_effort: none`）を送っています。

## heteml・Xserver

- heteml は既定が PHP 5.6 です。`.htaccess` の `AddHandler` の行を、その契約で使える PHP 8 の書式にしてください（例 `AddHandler php-script .php`）。
  書式を外すと 404 になります。置いたら `<?php echo PHP_VERSION;` で確かめてください。
- MCP の合言葉を PHP に渡すため、`.htaccess` の `RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]` を残してください。
