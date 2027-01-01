# Kurage 地方議会アシスト（kgikai）

地方議員・議員事務所・議員を目指す人のための、一般質問の準備のシステムです。
自治体の公開資料（会議録・事務事業評価シート・予算書や決算書・政務活動費の収支報告など）を取り込み、本文の中まで言葉で探し、
同じ論点で過去に誰が何を質問し、執行部が何と答えたかを、質問と答弁の組にして並べます。AI の設定をすれば、一般質問の下書きも作ります。

- デモ: https://proto.exbridge.jp/kgikai/ （島根県隠岐の島町の公開資料）
- 導入版: Kurage App Store https://kappstore.exbridge.jp/app.php?id=8bfb621f9396ab7b （税込110,000円）

## できること

| 画面 | すること |
|---|---|
| 探す | 会議録（質問と答弁の組）・事務事業評価・資料を、本文の中まで探す。全角と半角は同じに見る。発言者・期間・質問か答弁かで絞る |
| アシスト | 論点の語から、語を含む答弁の段落・「検討してまいります」などの言い回しの組・関係する評価・過去の質問と答弁・一般質問の型を1画面に並べる |
| 下書き | AI の設定があるときだけ。材料を番号つきの出典にして AI に渡し、型に沿った下書きを作らせる。サーバーで、「」の引用が原文に一字一句あるか・出典番号が渡したものか・前提の事実の数字が原文にあるかを確かめ、外れたら出さない（1回だけ作り直す） |
| 会議録・事務事業評価 | 会議1つの全文（語に印）、評価1件（目的・概要・指標の目標と実績・方向性・意見）と関係する質問と答弁 |
| 取り込み | CSV（会議・発言・評価・資料）を合言葉つきの画面か `php scripts/import.php` で入れる。誤りが1つでもあれば何も入れない |
| AI の入口（MCP） | 読むだけの8つ（下記）。取り込む・消す命令は無い |

しないこと: 要約・論評・答弁の良し悪しの判定・議員ごとの発言の数や順位。言い回しの印は語の一致で、評価ではありません。
AI の設定が無ければ、外へは何も送りません。

## 置き方

PHP 8.1 以上・PDO SQLite・mbstring（AI を使うなら curl）。レンタルサーバー（heteml・Xserver など）に置けます。

1. `public/` の中身を公開フォルダに置く
2. `kgikai_config.php.example` を `kgikai_config.php` にして、議会の名前・取り込みの合言葉（12字以上）・出典の文を書く
3. `?p=admin` から CSV を取り込む（形は [docs/03_data.md](docs/03_data.md)）

詳しくは [docs/01_setup.md](docs/01_setup.md)。heteml のように .htaccess で PHP を選ぶサーバーでは、`public/.htaccess` の AddHandler の行をサーバーの書式に合わせてください。

## AI の入口（MCP）

`kgikai.php?p=mcp`（Streamable HTTP）。`KG_MCP_TOKEN` に24字以上の合言葉を書くと開きます。

| 名前 | すること |
|---|---|
| gikai_search | 会議録・評価・資料を言葉で探す |
| gikai_read_exchange | 質問1つとそれに続く答弁の全文 |
| gikai_read_meeting | 会議の一覧・会議1つの発言の一覧 |
| gikai_sheets | 事務事業評価の一覧（言葉・年度・方向性） |
| gikai_read_sheet | 事務事業評価1件の全文 |
| gikai_read_doc | 資料1つの全文 |
| gikai_draft | 下書きの材料（番号つきの出典と型）。設定があればサーバーの AI の照合済みの下書きも |
| gikai_check_quotes | 文の中の「」の引用が、取り込んだ原文に一字一句あるか |

つなぎ方は [docs/02_mcp.md](docs/02_mcp.md)。

## デモのデータ

- 隠岐の島町（島根県）のホームページで公開されている、定例会の一般質問の会議録（PDF・6日分）と、事務事業の外部評価の報告書（PDF・令和3〜8年度）。
  - 会議録: https://www.town.okinoshima.shimane.jp/soshiki/gikaijimukyoku/gyomu/1/4/74.html
  - 利用ルール: https://www.town.okinoshima.shimane.jp/soshiki/somu/gyomu/11/3/1554.html — 「複製、公衆送信、翻訳・変形等の翻案等、自由に利用できます。商用利用も可能です」「政府標準利用規約（第2.0版）に準拠」。除かれているのはロゴ等だけ。robots.txt はありません（2027-01-01 に確かめた）。
- `scripts/fetch_okinoshima.py` で PDF を取り（2秒おき）、`scripts/okinoshima_to_csv.py` で文字を取り出して `data/okinoshima/*.csv` にしています。出典の表示は `data/okinoshima/SOURCE.md`。
- PDF から取り出した文字なので、原本と違う所がありえます。正式な記録は町の原本をご覧ください。

## 試験

```sh
php tests/logic.php                 # 取り込み・探す・組・下書きの検査・引用の照合・AI の入口
/usr/bin/python3 tests/e2e.py       # 画面（スマホの幅 320/360/390）と AI の入口。サーバーは OS が貸す番号で起こし、終わりに止める
/usr/bin/python3 tests/mcp_claude.py  # 本物の Claude Code を MCP でつないで頼む（claude のログインが要る）
```

## ライセンス

MIT License（株式会社エクスブリッジ）。
