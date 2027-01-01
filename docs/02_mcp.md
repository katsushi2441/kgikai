# AI の入口（MCP）

`kgikai.php?p=mcp` は、Claude Code などの AI から会議録と評価を読むための窓口です（Streamable HTTP・JSON-RPC 2.0）。
どれも読むだけです。取り込む・消す・直す命令はありません。

## 開く

`kgikai_config.php` に24字以上の合言葉を書きます。

```php
define('KG_MCP_TOKEN', '（php -r "echo bin2hex(random_bytes(24));" で作った文字）');
```

公開資料だけを入れた公開のデモでは、`define('KG_MCP_PUBLIC', true);` で合言葉なしにできます。

## Claude Code から

```sh
claude mcp add --transport http kgikai "https://（置いた場所）/kgikai.php?p=mcp" --header "Authorization: Bearer （合言葉）"
```

デモ（合言葉なし）:

```sh
claude mcp add --transport http kgikai "https://proto.exbridge.jp/kgikai/kgikai.php?p=mcp"
```

## 入口

| 名前 | 引数 | 返すもの |
|---|---|---|
| gikai_search | q, role（議員/執行部）, who, from, to, limit | 質問と答弁の組（冒頭）・評価・資料 |
| gikai_read_exchange | meeting_id, seq | 質問1つと答弁の全文 |
| gikai_read_meeting | meeting_id（省くと一覧） | 会議の発言の一覧 |
| gikai_sheets | q, fy, direction | 評価の一覧 |
| gikai_read_sheet | sheet_id | 評価1件の全文 |
| gikai_read_doc | doc_id | 資料の全文 |
| gikai_draft | q, server_ai | 番号つきの出典と型。server_ai=true で、サーバーの AI の照合済みの下書き（設定があるときだけ） |
| gikai_check_quotes | text | 「」の引用（6字以上）が原文に一字一句あるか |

## 頼み方の例

- 「kgikai で、学校給食について過去の一般質問と答弁を探して、執行部が『検討してまいります』と答えた点を原文で並べて」
- 「kgikai の材料で、観光の一般質問の下書きを書いて。引用は原文から写し、最後に gikai_check_quotes で確かめて」

AI が自分で書いた下書きも、人に渡す前に gikai_check_quotes で引用を確かめてください。
