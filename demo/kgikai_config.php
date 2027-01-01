<?php
/** デモ（https://proto.exbridge.jp/kgikai/）の設定。隠岐の島町（島根県）が公開している会議録・外部評価の報告書を取り込んだもの。取り込みの画面は閉じてある。 */
define('KG_COUNCIL', '隠岐の島町議会');
define('KG_DEMO', true);
define('KG_MCP_PUBLIC', true);   // 公開されている資料だけなので、AI の入口は合言葉なしで読める（読むだけ）
define('KG_SOURCE_NOTE', 'このデモの会議録・事務事業評価は、隠岐の島町ホームページで公開されている会議録と外部評価の報告書（PDF）をもとに、株式会社エクスブリッジが文字を取り出して作成したものです。正式な記録は町の原本をご覧ください。');
define('KG_DRAFT_PER_HOUR', 6);
define('KG_STORE_URL', 'https://kappstore.exbridge.jp/app.php?id=8bfb621f9396ab7b#ref=kgikai-app');
define('KG_DRAFT_PER_HOUR_ALL', 40);
// AI（下書き・言い換え）のつなぎ先と合言葉は別のファイル（リポジトリに入れない）
if (is_file(__DIR__ . '/kgikai_llm_config.php')) require __DIR__ . '/kgikai_llm_config.php';
