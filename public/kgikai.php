<?php
/**
 * Kurage 地方議会アシスト（kgikai）
 *
 * 地方議会の会議録・事務事業評価シート・予算書などの資料を取り込み、本文の中まで言葉で探し、
 * 同じ論点で過去に誰が何を質問し、執行部が何と答えたかを並べ、一般質問の下書きを作る。
 *
 *   ?p=          探す（会議録・事務事業評価・資料）
 *   ?p=assist    アシスト（同じ論点の答弁・質問・評価・型・下書き）
 *   ?p=m&id=     会議1つ（発言の全文）      ?p=meetings 会議の一覧
 *   ?p=sheet&id= 事務事業評価1件            ?p=sheets   評価の一覧
 *   ?p=doc&id=   資料1つ                    ?p=about    このシステムについて
 *   ?p=admin     取り込み（CSV。合言葉つき）
 *   ?p=mcp       AI の入口（MCP。読むだけ。書き換える命令は無い）
 *
 * しないこと: 要約・論評・答弁の良し悪しの判定・議員ごとの数や順位。出すのは原文と、その機械的な抜き出しだけ。
 * AI（LLM）を設定したときだけ「言い換えで探す」と「下書きを作る」が出る。下書きの「」の引用は、渡した原文と一字一句照合し、
 * 合わなければ出さない。設定が無ければ、外には何も送らない。
 *
 * 置くもの: public/ の中の全部と kgikai_config.php。データは kgikai_data/（SQLite。外から読めないようにする）。
 * 必要: PHP 8.1 以上・PDO SQLite・mbstring（AI を使うときは curl も）。
 * MIT License / (c) 株式会社エクスブリッジ
 */
declare(strict_types=1);
require_once __DIR__ . '/kgikai_lib.php';
if (PHP_SAPI !== 'cli' || getenv('KG_WEB_TEST')) kg_main();

function kg_main(): void
{
    header('Referrer-Policy: same-origin'); header('X-Content-Type-Options: nosniff');
    $p = (string)($_GET['p'] ?? '');
    if ($p === 'mcp') { require __DIR__ . '/kgikai_mcp.php'; kg_mcp_main(); return; }
    require_once __DIR__ . '/kgikai_pages.php';
    $pages = array('' => 'kg_page_home', 'assist' => 'kg_page_assist', 'm' => 'kg_page_meeting', 'meetings' => 'kg_page_meetings', 'sheet' => 'kg_page_sheet', 'sheets' => 'kg_page_sheets',
                   'doc' => 'kg_page_doc', 'about' => 'kg_page_about', 'admin' => 'kg_page_admin', 'expand' => 'kg_page_expand', 'draft' => 'kg_page_draft');
    if (!isset($pages[$p])) { kg_404(); return; }
    try { $pages[$p](); }
    catch (PDOException $e) { error_log('kgikai: ' . $e->getMessage()); http_response_code(503); kg_head('データベースを開けません'); echo '<h1>データベースを開けません</h1><p>kgikai_data/ に PHP が書き込めるかを確かめてください。</p>'; kg_foot(); }
}
