<?php
/** 取り込み・探す・質問と答弁の組・下書きの検査・引用の照合・AI の入口の試験: php tests/logic.php（データは一時の場所に作り、終わりに消す。中身は架空の議会） */
declare(strict_types=1);
$tmp = sys_get_temp_dir() . '/kgikai_' . bin2hex(random_bytes(4)); mkdir($tmp); define('KG_DATA_DIR', $tmp . '/d'); define('KG_COUNCIL', 'みほん市議会');
function rmtree(string $d): void { if (!is_dir($d)) return; foreach (scandir($d) as $f) if ($f !== '.' && $f !== '..') { is_dir("$d/$f") ? rmtree("$d/$f") : unlink("$d/$f"); } rmdir($d); }
register_shutdown_function(fn() => rmtree($tmp));
require __DIR__ . '/../public/kgikai_lib.php'; require __DIR__ . '/../public/kgikai_mcp.php';
$n = 0; $bad = 0;
function ok(string $t, $a, $b = true): void { global $n, $bad; $n++; if ($a !== $b) { $bad++; echo '  NG ', $t, ': ', json_encode($a, JSON_UNESCAPED_UNICODE), "\n"; } }
function csv(string $dir, string $name, array $rows): void { @mkdir($dir, 0700, true); $f = fopen("$dir/$name.csv", 'w'); foreach ($rows as $r) fputcsv($f, $r, ',', '"', ''); fclose($f); }

/* ---- 取り込み: 誤りが1つでもあれば何も入れない ---- */
$d = "$tmp/ng";
csv($d, 'meetings', array(array('meeting_id', 'title', 'date', 'body', 'source_url'), array('m1', '第1回定例会', '2026/03/01', '本会議', 'https://example.jp/m1.pdf')));
$r = kg_import_files(array('meetings' => "$d/meetings.csv")); ok('日付の形', !$r['ok'] && str_contains($r['errors'][0], '2行目'));
csv($d, 'meetings', array(array('meeting_id', 'title', 'date'), array('m1', 'a', '2026-03-01')));
$r = kg_import_files(array('meetings' => "$d/meetings.csv")); ok('足りない列', !$r['ok'] && str_contains($r['errors'][0], '「body」「source_url」'));
csv($d, 'meetings', array(array('meeting_id', 'title', 'date', 'body', 'source_url'), array('m 1', 'a', '2026-03-01', '', '')));
ok('番号の形', kg_import_files(array('meetings' => "$d/meetings.csv"))['ok'], false);
csv($d, 'meetings', array(array('meeting_id', 'title', 'date', 'body', 'source_url'), array('m1', 'a', '2026-03-01', '', 'javascript:alert(1)')));
ok('URL は http だけ', kg_import_files(array('meetings' => "$d/meetings.csv"))['ok'], false);
csv($d, 'meetings', array(array('meeting_id', 'title', 'date', 'body', 'source_url'), array('m1', 'a', '2026-03-01', '', '')));
csv($d, 'speeches', array(array('meeting_id', 'seq', 'role', 'title', 'name', 'text'), array('m9', '1', '議員', '1番', '架空一郎', 'x')));
ok('知らない会議の発言', kg_import_files(array('meetings' => "$d/meetings.csv", 'speeches' => "$d/speeches.csv"))['ok'], false);
csv($d, 'speeches', array(array('meeting_id', 'seq', 'role', 'title', 'name', 'text'), array('m1', '1', '町民', '', '', 'x')));
ok('role の値', kg_import_files(array('meetings' => "$d/meetings.csv", 'speeches' => "$d/speeches.csv"))['ok'], false);
ok('何も入っていない', (int)kg_val('SELECT count(*) FROM meetings'), 0);

/* ---- 正しく取り込む ---- */
$d = "$tmp/ok";
csv($d, 'meetings', array(array('meeting_id', 'title', 'date', 'body', 'source_url'),
    array('r8-1', 'みほん市議会 令和8年第1回定例会', '2026-03-05', '本会議', 'https://example.jp/r8-1.pdf'),
    array('r7-4', 'みほん市議会 令和7年第4回定例会', '2025-12-10', '本会議', 'https://example.jp/r7-4.pdf')));
csv($d, 'speeches', array(array('meeting_id', 'seq', 'role', 'title', 'name', 'text'),
    array('r7-4', '1', '議長', '議長', '架空太郎', 'ただ今から会議を開きます。'),
    array('r7-4', '2', '議員', '3番', '架空花子', "通告に従い、ＧＩＧＡスクールの端末の更新について伺います。\n端末は令和2年度に配った1,200台です。"),
    array('r7-4', '3', '執行部', '教育長', '架空次郎', "端末の更新につきましては、国や県の動向を注視してまいります。\n費用の見込みは、検討してまいります。"),
    array('r7-4', '4', '議員', '5番', '架空三郎', '公共交通について伺います。'),
    array('r7-4', '5', '執行部', '市長', '架空四郎', "デマンド交通の導入は考えておりません。\n100%_の利用は難しいと考えます。"),
    array('r8-1', '1', '議員', '3番', '架空花子', '前回の定例会で、GIGAスクールの端末の更新を伺いました。その後の検討の状況を伺います。'),
    array('r8-1', '2', '執行部', '教育長', '架空次郎', "ＧＩＧＡスクールの端末は、令和8年度に半分の600台を更新する予定であります。\n残りは令和9年度に更新いたします。"),
    array('r8-1', '3', '執行部', '教育部長', '架空五郎', '補足いたします。費用は国の補助を使います。')));
csv($d, 'sheets', array(array('sheet_id', 'fy', 'name', 'goal', 'policy', 'dept', 'purpose', 'summary', 'indicators', 'direction', 'opinion', 'source_url', 'source_label'),
    array('2026-01', '2026', '学校ICT推進事業', 'ひとが輝くまち', '教育環境', '学校教育課', '端末を使って学びを深める。', '端末の保守と更新。', "端末の稼働率｜95%｜88.5%\n研修の回数｜12回｜9回", '手法・内容の見直し', '更新の計画を早く示すことを求めます。', 'https://example.jp/h.pdf', '令和8年度 外部評価報告書'),
    array('2025-01', '2025', '地域公共交通事業', 'くらしのまち', '交通', '企画課', '移動の手段を守る。', 'バスの運行の補助。', '利用者数｜30,000人｜24,000人', '現状維持', '利用者の声を聞くこと。', '', '')));
$r = kg_import_files(array('meetings' => "$d/meetings.csv", 'speeches' => "$d/speeches.csv", 'sheets' => "$d/sheets.csv"));
ok('取り込んだ', $r, array('ok' => true, 'counts' => array('meetings' => 2, 'speeches' => 8, 'sheets' => 2)));
ok('組: 答弁は前の質問へ', array_column(kg_all("SELECT seq, ex FROM speeches WHERE meeting_id='r7-4' ORDER BY seq"), 'ex', 'seq'), array(1 => 0, 2 => 2, 3 => 2, 4 => 4, 5 => 4));
ok('定型句は語の一致', kg_tags((string)kg_val("SELECT tags FROM speeches WHERE meeting_id='r7-4' AND seq=3")), array('検討' => 1, '注視' => 1, '動向' => 1));
ok('定型句: 予定なし・困難', array_keys(kg_tags((string)kg_val("SELECT tags FROM speeches WHERE meeting_id='r7-4' AND seq=5"))), array('予定なし', '困難'));
ok('議員の発言に定型句は付けない', kg_val("SELECT tags FROM speeches WHERE meeting_id='r8-1' AND seq=1"), '[]');
ok('同じ番号は置き換える（足す）', kg_import_files(array('sheets' => "$d/sheets.csv"))['ok'] && (int)kg_val('SELECT count(*) FROM sheets') === 2, true);

/* ---- 探す ---- */
$e = kg_search_exchanges('GIGAスクール'); ok('全角半角どちらでも', count($e), 2); ok('新しい順', $e[0]['m']['meeting_id'], 'r8-1'); ok('組の答弁は2人', count($e[0]['a']), 2); ok('当たった側', $e[0]['hit'], '両方');
ok('AND（1つの発言に全部）', count(kg_search_exchanges('端末 予定 半分')), 1); ok('AND で無し', count(kg_search_exchanges('端末 補助')), 0); ok('答弁だけ', kg_search_exchanges('端末', array('role' => '執行部'))[1]['hit'], '答弁');
ok('発言者で', count(kg_search_exchanges('', array('who' => '市長'))), 1); ok('期間で', count(kg_search_exchanges('端末', array('from' => '2026-01-01'))), 1);
ok('%_ は字のまま', count(kg_search_exchanges('100%_')), 1); ok('% は何でもに化けない', count(kg_search_exchanges('端末%')), 0); ok('議長だけの発言は組にしない', count(kg_search_exchanges('会議を開きます')), 0);
ok('悪い絞り込みは捨てる', kg_filters(array('role' => 'x', 'from' => '2026/01/01', 'meeting' => "a'b")), array('role' => '', 'who' => '', 'from' => '', 'to' => '', 'meeting' => ''));
ok('評価を探す', array_column(kg_search_sheets('端末'), 'sheet_id'), array('2026-01')); ok('年度で', count(kg_search_sheets('', array('fy' => 2025))), 1); ok('方向性で', count(kg_search_sheets('', array('dir' => '現状維持'))), 1); ok('知らない方向性は無視', count(kg_search_sheets('', array('dir' => "x' OR 1"))), 2);
ok('指標', kg_indicators("端末の稼働率｜95%｜88.5%"), array(array('name' => '端末の稼働率', 'target' => '95%', 'actual' => '88.5%')));
ok('語の段落', kg_hit_paras("あ\n端末の更新\nい", kg_terms('端末')), array('端末の更新'));

/* ---- 下書きの材料と検査 ---- */
$src = kg_draft_sources('端末');
ok('材料の種類', array_values(array_unique(array_column($src, 'kind'))), array('答弁', '質問', '評価'));
ok('番号は1から', array_column($src, 'n'), range(1, count($src)));
$ans = array_values(array_filter($src, fn($s) => $s['kind'] === '答弁'))[0]; $sh = array_values(array_filter($src, fn($s) => $s['kind'] === '評価'))[0]; $qs = array_values(array_filter($src, fn($s) => $s['kind'] === '質問'))[0];
$good = array('title' => '学校の端末の更新について', 'facts' => array(array('text' => '端末の稼働率の目標は95%で、実績は88.5%である。', 'src' => array($sh['n']))),
    'quotes' => array(array('src' => $ans['n'], 'quote' => mb_substr($ans['text'], 0, 20))), 'questions' => array('更新の計画をいつ示すか伺います。'));
ok('合格', kg_draft_check($good, $src), array());
$x = $good; $x['quotes'][0]['quote'] = '端末はすべて来年度に更新いたします'; ok('原文に無い引用', count(kg_draft_check($x, $src)) > 0);
$x = $good; $x['quotes'][0]['quote'] = '「' . mb_substr($ans['text'], 0, 20) . '」'; ok('両端の「」は外して照合', kg_draft_check($x, $src), array());
$x = $good; $x['quotes'][0]['src'] = 99; ok('渡していない出典', str_contains(implode('', kg_draft_check($x, $src)), '[99]'));
$x = $good; $x['quotes'][0]['src'] = $qs['n']; $x['quotes'][0]['quote'] = mb_substr($qs['text'], 0, 20); ok('質問は引用にしない', str_contains(implode('', kg_draft_check($x, $src)), '答弁でも評価でもない'));
$x = $good; $x['facts'][0]['text'] = '端末の稼働率の目標は95%で、実績は70%である。'; ok('出典に無い数字', str_contains(implode('', kg_draft_check($x, $src)), '「70」'));
$x = $good; $x['facts'][0]['text'] = '実績は８８.５％である。'; ok('全角の数字も照合', kg_draft_check($x, $src), array());
$x = $good; $x['facts'][0]['src'] = array(); ok('出典の無い事実', count(kg_draft_check($x, $src)) > 0);
$x = $good; $x['questions'][0] = '市長は「全部やります」と言ったが、いつか伺います。'; ok('問いの中の作った「」', count(kg_draft_check($x, $src)) > 0);
$x = $good; unset($x['facts']); ok('形が違う', count(kg_draft_check($x, $src)) > 0); ok('JSON でない', kg_draft_check(null, $src), array('形式: JSON として読めない'));
ok('両端の「」だけ外す（日本語を壊さない）', kg_unq('「検討してまいります」'), '検討してまいります'); ok('中の「」は残す', kg_unq('「島の「価値」を守る」'), '島の「価値」を守る');
$t = kg_draft_text($good, $src); ok('下書きの文', str_contains($t, '件名：学校の端末の更新について') && str_contains($t, '質問1　更新の計画') && mb_check_encoding($t, 'UTF-8'));
ok('AI の設定が無ければ作らない', kg_make_draft('端末')['code'], 404);

/* ---- 引用の照合 ---- */
$c = kg_check_quotes("教育長は「国や県の動向を注視してまいります」と答えた。また「来年度に全部を更新いたします」とも。評価には「更新の計画を早く示すことを求めます」。「短い」");
ok('照合の数（6字未満は見ない）', count($c), 3); ok('一致', array($c[0]['一致'], $c[1]['一致'], $c[2]['一致']), array(true, false, true)); ok('どこ', array($c[0]['見つかった所']['どこ'], $c[2]['見つかった所']['どこ']), array('会議録', '事務事業評価'));
ok('改行をまたぐ引用', kg_check_quotes('「注視してまいります。費用の見込みは」')[0]['一致']); ok('% は字のまま', kg_check_quotes('「%%%%%%%%」')[0]['一致'], false);

/* ---- AI の入口（読むだけ） ---- */
ok('入口の名前', array_column(kg_mcp_tools(), 'name'), array('gikai_search', 'gikai_read_exchange', 'gikai_read_meeting', 'gikai_sheets', 'gikai_read_sheet', 'gikai_read_doc', 'gikai_draft', 'gikai_check_quotes'));
ok('全部が読むだけ', array_unique(array_map(fn($t) => $t['annotations']['readOnlyHint'], kg_mcp_tools())), array(true));
$r = kg_mcp_run('gikai_search', array('q' => 'GIGAスクール')); ok('探す', count($r['会議録']) === 2 && $r['会議録'][0]['質問']['発言者'] === '架空花子 議員');
$r = kg_mcp_run('gikai_read_exchange', array('meeting_id' => 'r8-1', 'seq' => 3)); ok('答弁の番号から組を読む', $r['質問']['seq'] === 1 && count($r['答弁']) === 2 && str_contains($r['答弁'][0]['本文'], "\n"));
try { kg_mcp_run('gikai_read_exchange', array('meeting_id' => 'r7-4', 'seq' => 1)); ok('議長の発言は組にない', false); } catch (RuntimeException $e) { ok('議長の発言は組にない', str_contains($e->getMessage(), '組に入っていません')); }
ok('会議の一覧', count(kg_mcp_run('gikai_read_meeting', array())['会議']), 2); ok('会議の発言（議長は出さない）', count(kg_mcp_run('gikai_read_meeting', array('meeting_id' => 'r7-4'))['発言']), 4);
ok('評価を読む', kg_mcp_run('gikai_read_sheet', array('sheet_id' => '2026-01'))['指標'][1]['actual'], '9回');
$r = kg_mcp_run('gikai_draft', array('q' => '端末')); ok('下書きの材料', count($r['出典']) === count($src) && isset($r['型']));
ok('材料が無い語', isset(kg_mcp_run('gikai_draft', array('q' => 'ぞうさん'))['注意']));
$r = kg_mcp_run('gikai_draft', array('q' => '端末', 'server_ai' => true)); ok('サーバーの AI が無い', $r['サーバーの AI の下書き'] === null && str_contains($r['サーバーの AI'], 'AI の設定'));
$tl = array_column(kg_mcp_tools(), null, 'name');
ok('要る項目', kg_mcp_bad($tl['gikai_read_sheet']['inputSchema'], array()), '「sheet_id」が要ります'); ok('知らない項目', kg_mcp_bad($tl['gikai_search']['inputSchema'], array('sql' => 'x')), '「sql」という項目はありません');
ok('型', kg_mcp_bad($tl['gikai_read_exchange']['inputSchema'], array('meeting_id' => 'r8-1', 'seq' => '1')), '「seq」の形か値が違います'); ok('選択肢', kg_mcp_bad($tl['gikai_search']['inputSchema'], array('role' => '議長')), '「role」の形か値が違います');
ok('書き換える入口は無い', array_filter(array_column(kg_mcp_tools(), 'name'), fn($x) => preg_match('/import|write|delete|update|add/', $x)), array());
ok('データは外から読めない', trim((string)file_get_contents(KG_DATA_DIR . '/.htaccess')), 'Require all denied');

echo $bad ? "NG $bad / $n\n" : "OK $n\n"; exit($bad ? 1 : 0);
