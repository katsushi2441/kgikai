<?php
/** Kurage 地方議会アシスト — 画面。MIT License / (c) 株式会社エクスブリッジ */
declare(strict_types=1);
if (!defined('KG_NAME')) { http_response_code(404); exit; }

function kg_u(string $p = '', array $q = array()): string { $q = array_filter(($p !== '' ? array('p' => $p) : array()) + $q, fn($v) => $v !== '' && $v !== null); return 'kgikai.php' . ($q ? '?' . http_build_query($q) : ''); }
function kg_mark(string $html, array $ts): string { foreach ($ts as $t) foreach (kg_forms($t) as $x) $html = str_replace(h($x), '<mark>' . h($x) . '</mark>', $html); return $html; }
function kg_404(string $msg = 'ページがありません'): void { http_response_code(404); kg_head($msg); echo '<h1>' . h($msg) . '</h1><p><a href="' . h(kg_u()) . '">探す画面へ</a></p>'; kg_foot(); }

function kg_head(string $title, string $desc = ''): void
{
    header('Content-Type: text/html; charset=UTF-8');
    $c = preg_match('/^#[0-9a-fA-F]{6}$/', KG_BRAND_COLOR) ? KG_BRAND_COLOR : '#0a7f76';
    echo '<!doctype html><html lang="ja"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . h($title . '｜' . KG_NAME) . '</title>' . ($desc !== '' ? '<meta name="description" content="' . h($desc) . '">' : '');
    echo '<meta name="robots" content="noindex"><meta name="color-scheme" content="light only">';
    echo '<style>:root{--b:' . $c . ';--ink:#15222e;--mut:#5b6976;--line:#d9e3e8;--bg:#f5f8f9;--amber:#fdf5e1;--blue:#eaf2fb}'
       . '*{box-sizing:border-box}html,body{overflow-x:hidden}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.85 -apple-system,BlinkMacSystemFont,"Hiragino Sans","Noto Sans JP",sans-serif}a{color:var(--b)}'
       . '.wrap{width:min(980px,calc(100% - 28px));margin:0 auto}header{background:#fff;border-bottom:1px solid var(--line)}.brand{display:flex;align-items:center;gap:8px;padding:12px 0 4px;font-weight:800;font-size:17px;color:var(--ink);text-decoration:none;flex-wrap:wrap}.brand img{width:30px;height:34px;object-fit:contain;flex:none}.brand small{font-weight:400;color:var(--mut);font-size:13px}'
       . 'nav{display:flex;gap:6px 14px;flex-wrap:wrap;padding:0 0 10px;font-size:14px}nav a{color:var(--mut);text-decoration:none}nav a.on{color:var(--b);font-weight:700}'
       . 'main{padding:20px 0 40px}h1{font-size:clamp(21px,4.6vw,27px);line-height:1.4;margin:0 0 10px}h2{font-size:19px;margin:28px 0 8px;line-height:1.5}h3{font-size:16px;margin:16px 0 6px}.lead{color:var(--mut)}.src{font-size:13px;color:var(--mut);line-height:1.75}'
       . '.panel{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px;margin:12px 0;min-width:0;overflow-wrap:anywhere}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}.card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:12px;min-width:0}.card .k{font-size:12px;color:var(--mut)}.card .v{font-size:21px;font-weight:800}'
       . 'form.s{display:flex;gap:8px;flex-wrap:wrap}form.s input[type=text]{flex:1 1 220px;min-width:0;font:inherit;font-size:17px;padding:10px 12px;border:2px solid var(--line);border-radius:10px}.fr{display:flex;gap:8px 12px;flex-wrap:wrap;margin-top:10px;font-size:14px;color:var(--mut)}.fr label{display:flex;gap:6px;align-items:center;flex-wrap:wrap;max-width:100%}.fr select,.fr input{font:inherit;font-size:15px;padding:6px 8px;border:1px solid var(--line);border-radius:8px;max-width:100%;min-width:0}'
       . '.btn{display:inline-block;background:var(--b);color:#fff;border:0;border-radius:10px;padding:10px 18px;font:inherit;font-weight:700;text-decoration:none;cursor:pointer}.btn.g{background:#fff;color:var(--b);border:1px solid var(--line)}.btn:disabled{opacity:.6}'
       . '.ex{background:#fff;border:1px solid var(--line);border-radius:12px;padding:14px;margin:10px 0;min-width:0;overflow-wrap:anywhere}.ex .meta{font-size:13px;color:var(--mut)}.ex .who{font-weight:700;font-size:14px;margin-top:8px}.ex .who.a{color:#1d4f86}.ex blockquote{margin:4px 0 0;padding:6px 10px;border-left:4px solid var(--line);background:#fafcfc;font-size:15px}.ex blockquote.a{border-left-color:#8fb4e0;background:#f6f9fd}'
       . '.tag{display:inline-block;font-size:12px;border-radius:99px;padding:1px 9px;border:1px solid var(--line);background:var(--bg);color:var(--mut);margin:2px 4px 2px 0}.tag.e{background:var(--amber);border-color:#e6cf97;color:#6b5100}.tag.d{background:#e7f4f2;border-color:#a9d9d2;color:#0a5f58}'
       . 'mark{background:#fff1a8;padding:0 1px}.sp{margin:14px 0;padding:12px 14px;background:#fff;border:1px solid var(--line);border-radius:10px;overflow-wrap:anywhere}.sp .who{font-weight:700;font-size:14px}.sp.a{border-left:4px solid #8fb4e0}.sp.q{border-left:4px solid var(--b)}.sp.c{color:var(--mut);font-size:14px}.sp p{margin:6px 0}'
       . 'table.t{width:100%;border-collapse:collapse;font-size:14px}table.t th,table.t td{border-bottom:1px solid var(--line);padding:7px 8px;text-align:left;vertical-align:top}table.t th{font-size:12px;color:var(--mut);white-space:nowrap}.ts{overflow-x:auto}'
       . 'pre.draft{white-space:pre-wrap;font:15px/1.85 inherit;font-family:inherit;background:#fbfcfd;border:1px dashed #b9c8d0;border-radius:10px;padding:14px;margin:0;overflow-wrap:anywhere}.ai{background:var(--blue);border:1px solid #bcd3ee;border-radius:10px;padding:9px 12px;font-weight:700;color:#1d4f86}.bad{background:#fdecea;border:1px solid #f0b8b0;border-radius:10px;padding:9px 12px}'
       . 'ol.srcs{padding-left:22px}ol.srcs li{margin:6px 0;overflow-wrap:anywhere}details{margin:4px 0}summary{cursor:pointer;color:var(--b)}dl.f{display:grid;grid-template-columns:7.5em 1fr;gap:4px 12px;margin:0}dl.f dt{color:var(--mut);font-size:14px}dl.f dd{margin:0;min-width:0}'
       . 'footer{border-top:1px solid var(--line);background:#fff;padding:18px 0 34px;color:var(--mut);font-size:13px}@media(max-width:480px){dl.f{grid-template-columns:1fr}dl.f dt{margin-top:6px}}</style></head><body>';
    $p = (string)($_GET['p'] ?? '');
    echo '<header><div class="wrap"><a class="brand" href="' . h(kg_u()) . '"><img src="kgikai-mascot.png" width="30" height="34" alt="Kurage">' . h(KG_NAME) . ' <small>' . h(KG_COUNCIL) . '</small></a><nav>';
    foreach (array('' => '探す', 'assist' => 'アシスト', 'meetings' => '会議録', 'sheets' => '事務事業評価', 'about' => 'このシステムについて') as $k => $t) echo '<a href="' . h(kg_u($k)) . '"' . ($p === $k || ($k === 'meetings' && $p === 'm') || ($k === 'sheets' && $p === 'sheet') ? ' class="on"' : '') . '>' . h($t) . '</a>';
    echo '</nav></div></header><main><div class="wrap">';
}
function kg_foot(): void
{
    echo '</div></main><footer><div class="wrap">';
    if (KG_SOURCE_NOTE !== '') echo '<p>' . KG_SOURCE_NOTE . '</p>';   // 設定に書いた出典の表記（HTML 可）
    echo '<p>本文は取り込んだ資料の字のままです。要約も論評もしていません。答弁の定型句は語の一致で、答弁の評価ではありません。議員ごとの数や順位は出しません。</p>';
    if (KG_STORE_URL !== '') echo '<p>' . h(KG_NAME) . '（株式会社エクスブリッジ）　<a href="' . h(KG_STORE_URL) . '">導入版（Kurage App Store）</a></p>';
    echo '</div></footer></body></html>';
}
function kg_search_form(string $q = '', string $p = '', string $ph = '言葉で探す（例: 高校 魅力化、空き家、ごみ）', array $f = array()): void
{
    echo '<form class="s" method="get" action="kgikai.php">' . ($p !== '' ? '<input type="hidden" name="p" value="' . h($p) . '">' : '') . '<input type="text" name="q" value="' . h($q) . '" placeholder="' . h($ph) . '" aria-label="探す言葉"><button class="btn" type="submit">探す</button>';
    if ($p === '') {
        echo '<div class="fr" style="flex-basis:100%"><label>発言 <select name="role"><option value="">質問と答弁</option>';
        foreach (array('議員' => '議員の質問だけ', '執行部' => '執行部の答弁だけ') as $k => $t) echo '<option value="' . h($k) . '"' . (($f['role'] ?? '') === $k ? ' selected' : '') . '>' . h($t) . '</option>';
        echo '</select></label><label>発言者 <input type="text" name="who" value="' . h($f['who'] ?? '') . '" size="8" placeholder="名前・町長など"></label>';
        echo '<label>期間 <input type="date" name="from" value="' . h($f['from'] ?? '') . '" aria-label="いつから"> 〜 <input type="date" name="to" value="' . h($f['to'] ?? '') . '" aria-label="いつまで"></label></div>';
    }
    echo '</form>';
}
function kg_tags_html(array $s): string { $o = ''; foreach (kg_tags((string)$s['tags']) as $k => $c) if (isset(KG_PHRASES[$k])) $o .= '<span class="tag e">' . h(KG_PHRASES[$k][0]) . ' ×' . (int)$c . '</span>'; return $o; }
function kg_ex_html(array $e, array $ts): void
{
    $m = $e['m']; $mu = kg_u('m', array('id' => $m['meeting_id']));
    echo '<div class="ex"><div class="meta">' . h(kg_jdate($m['date'])) . '　<a href="' . h($mu) . '">' . h($m['title']) . '</a>' . (isset($e['hit']) ? '　<span class="tag">' . h($e['hit'] === '両方' ? '質問と答弁に一致' : $e['hit'] . 'に一致') . '</span>' : '') . '</div>';
    if ($e['q']) { echo '<div class="who">質問　<a href="' . h($mu . '#s' . $e['q']['seq']) . '">' . h(kg_speaker($e['q'])) . '</a></div>'; foreach (kg_hit_paras($e['q']['text'], $ts, 2) ?: array(kg_snip($e['q']['text'], array(), 160)) as $p) echo '<blockquote>' . kg_mark(h(kg_snip($p, $ts, 220)), $ts) . '</blockquote>'; }
    foreach (array_slice($e['a'], 0, 3) as $a) {
        $ps = kg_hit_paras($a['text'], $ts, 2); if (!$ps && count($e['a']) > 1) continue;
        echo '<div class="who a">答弁　<a href="' . h($mu . '#s' . $a['seq']) . '">' . h(kg_speaker($a)) . '</a> ' . kg_tags_html($a) . '</div>';
        foreach ($ps ?: array(kg_snip($a['text'], array(), 160)) as $p) echo '<blockquote class="a">' . kg_mark(h(kg_snip($p, $ts, 220)), $ts) . '</blockquote>';
    }
    echo '</div>';
}
function kg_sheet_card(array $s, array $ts = array()): void
{
    echo '<div class="ex"><div class="meta">' . h(kg_fy_label((int)$s['fy'])) . '　' . h($s['dept']) . '</div><div style="font-weight:700;font-size:17px"><a href="' . h(kg_u('sheet', array('id' => $s['sheet_id']))) . '">' . kg_mark(h($s['name']), $ts) . '</a> <span class="tag d">' . h($s['direction']) . '</span></div>';
    foreach (array_slice(kg_indicators((string)$s['indicators']), 0, 2) as $i) echo '<div class="meta">指標: ' . kg_mark(h($i['name']), $ts) . '　目標 ' . h($i['target'] ?: '—') . '／実績 ' . h($i['actual'] ?: '—') . '</div>';
    if ($ts) echo '<blockquote>' . kg_mark(h(kg_snip($s['purpose'] . ' ' . $s['summary'] . ' ' . $s['opinion'], $ts, 200)), $ts) . '</blockquote>';
    echo '</div>';
}

// ── 探す ──────────────────────────────────────────────────
function kg_page_home(): void
{
    $q = trim((string)($_GET['q'] ?? '')); $ts = kg_terms($q); $f = kg_filters($_GET);
    $on = $q !== '' || $f['who'] !== '' || $f['from'] || $f['to'] || $f['meeting'];
    kg_head($on ? '「' . $q . '」の会議録と事務事業評価' : '会議録と事務事業評価を言葉で探す', '地方議会の会議録・事務事業評価・資料を、本文の中まで言葉で探します。');
    if (!$on) {
        $nm = (int)kg_val('SELECT count(*) FROM meetings'); $ns = (int)kg_val("SELECT count(*) FROM speeches WHERE role IN ('議員','執行部')"); $nh = (int)kg_val('SELECT count(*) FROM sheets'); $nd = (int)kg_val('SELECT count(*) FROM docs');
        echo '<h1>会議録と事務事業評価を、言葉で探す</h1><p class="lead">' . h(KG_COUNCIL) . 'の会議録と、事務事業評価・資料を、本文の中まで言葉で探します。同じ論点で、過去に誰が何を質問し、執行部が何と答えたかを、質問と答弁の組で並べます。</p>';
        echo '<div class="panel">'; kg_search_form('', '', '言葉で探す（例: 高校 魅力化、空き家、ごみ）', $f); echo '</div>';
        echo '<div class="grid"><div class="card"><div class="k">会議録</div><div class="v">' . number_format($nm) . '<small style="font-size:13px"> 日分</small></div><div class="k">質問と答弁 ' . number_format($ns) . '発言</div></div><div class="card"><div class="k">事務事業評価</div><div class="v">' . number_format($nh) . '<small style="font-size:13px"> 件</small></div></div>' . ($nd ? '<div class="card"><div class="k">資料</div><div class="v">' . number_format($nd) . '<small style="font-size:13px"> 件</small></div></div>' : '') . '</div>';
        if (!$nm && !$nh) echo '<div class="panel"><p>まだ何も取り込まれていません。<a href="' . h(kg_u('admin')) . '">取り込み</a>から CSV を入れてください。</p></div>';
        echo '<h2>一般質問を書く前に</h2><div class="panel"><p>論点の語を入れると、執行部のこれまでの答弁、過去の質問、関係する事務事業評価を1画面に並べます。' . (KG_LLM_ON ? '並べた原文から、AI で一般質問の下書きも作れます（引用は原文と照合）。' : '文章は作りません。') . '</p>'; kg_search_form('', 'assist', '論点の語（例: 高校 魅力化）'); echo '</div>';
        echo '<h2>新しい会議録</h2>'; foreach (kg_all('SELECT * FROM meetings ORDER BY date DESC LIMIT 6') as $m) echo '<div class="ex"><div class="meta">' . h(kg_jdate($m['date'])) . '</div><a href="' . h(kg_u('m', array('id' => $m['meeting_id']))) . '">' . h($m['title']) . '</a></div>';
        kg_foot(); return;
    }
    $ex = kg_search_exchanges($q, $f, 60); $sh = $ts ? kg_search_sheets($q, array(), 30) : array(); $dc = kg_search_docs($q);
    echo '<h1>' . ($q !== '' ? '「' . h($q) . '」' : '条件') . 'で探した結果</h1><div class="panel">'; kg_search_form($q, '', '言葉で探す', $f); echo '</div>';
    echo '<p class="lead">会議録の質問と答弁 ' . count($ex) . '組' . (count($ex) >= 60 ? '（新しい順に60組まで）' : '') . '・事務事業評価 ' . count($sh) . '件' . ($dc ? '・資料 ' . count($dc) . '件' : '') . '。' . ($ts ? ' <a class="btn g" href="' . h(kg_u('assist', array('q' => $q))) . '">この論点をアシストで並べる</a>' : '') . '</p>';
    if ($sh) { echo '<h2>事務事業評価（' . count($sh) . '件）</h2>'; foreach (array_slice($sh, 0, 5) as $s) kg_sheet_card($s, $ts); if (count($sh) > 5) echo '<p><a href="' . h(kg_u('sheets', array('q' => $q))) . '">評価をすべて見る（' . count($sh) . '件）</a></p>'; }
    echo '<h2>会議録の質問と答弁（' . count($ex) . '組・新しい順）</h2>';
    if (!$ex) echo '<div class="panel"><p>当たる発言はありません。語を減らすか、条件を外してみてください。' . ($ts ? '<b>まだ質問されていない論点</b>かもしれません。' : '') . '</p></div>';
    foreach ($ex as $e) kg_ex_html($e, $ts);
    if ($dc) { echo '<h2>資料（' . count($dc) . '件）</h2>'; foreach ($dc as $d) echo '<div class="ex"><div class="meta">' . h($d['kind']) . '　' . h(kg_jdate($d['date'])) . '</div><a href="' . h(kg_u('doc', array('id' => $d['doc_id']))) . '">' . h($d['title']) . '</a><blockquote>' . kg_mark(h(kg_snip($d['text'], $ts, 200)), $ts) . '</blockquote></div>'; }
    kg_expand_slot($q);
    kg_foot();
}
function kg_expand_slot(string $q): void
{
    if (!KG_LLM_ON || !kg_terms($q)) return;
    echo '<div id="alt" data-src="' . h(kg_u('expand', array('q' => $q))) . '"><p class="src">入れた語の言い換えでも探しています（AI）…</p></div>';
    echo '<script>(function(){var d=document.getElementById("alt");if(!window.fetch){d.remove();return}var c=new AbortController();setTimeout(function(){c.abort()},15000);fetch(d.getAttribute("data-src"),{signal:c.signal,headers:{"X-Requested-With":"kgikai"}}).then(function(r){return r.ok?r.text():""}).then(function(t){if(t.trim()){d.innerHTML=t}else{d.remove()}}).catch(function(){d.remove()})})();</script>';
}
function kg_page_expand(): void
{
    if (!KG_LLM_ON) { kg_404(); return; }
    header('Content-Type: text/html; charset=UTF-8'); header('Cache-Control: no-store');
    $q = trim((string)($_GET['q'] ?? '')); $ts = kg_terms($q); if (!$ts || mb_strlen($q) > 60) return;
    $words = kg_expand($q); if (!$words) return;
    $seen = array(); foreach (kg_search_exchanges($q, array(), 200) as $e) $seen[$e['m']['meeting_id'] . '#' . $e['ex']] = 1;
    $rows = array(); foreach ($words as $w) foreach (kg_search_exchanges($w, array(), 30) as $e) { $k = $e['m']['meeting_id'] . '#' . $e['ex']; if (isset($seen[$k])) continue; $seen[$k] = 1; $e['w'] = $w; $rows[] = $e; }
    echo '<h2>言い換えでも探した結果（' . h(implode('・', $words)) . '）</h2><p class="src">「' . h($q) . '」の言い換えと関連する語を AI（' . h(KG_LLM_MODEL) . '）に出させ、その語でも探しました。上の結果に入っていないものだけです。論点に合っているかは人が確かめてください。</p>';
    if (!$rows) echo '<div class="panel"><p>言い換えの語でも、ほかに当たる発言はありませんでした。</p></div>';
    foreach (array_slice($rows, 0, 20) as $e) { echo '<p class="src" style="margin:12px 0 -6px">言い換え「' . h($e['w']) . '」で一致</p>'; kg_ex_html($e, array($e['w'])); }
}

// ── アシスト ────────────────────────────────────────────────
function kg_page_assist(): void
{
    $q = trim((string)($_GET['q'] ?? '')); $ts = kg_terms($q);
    kg_head($q !== '' ? '「' . $q . '」で一般質問を書く前に' : 'アシスト', '同じ論点の、これまでの答弁・過去の質問・事務事業評価を1画面に並べます。');
    echo '<h1>' . ($q !== '' ? '「' . h($q) . '」で一般質問を書く前に' : '一般質問アシスト') . '</h1>';
    echo '<p class="lead">論点の語を入れると、<b>執行部のこれまでの答弁</b>・<b>過去の質問</b>・<b>関係する事務事業評価</b>を1画面に並べます。' . (KG_LLM_ON ? '並べた原文をもとに、AI で<b>一般質問の下書き</b>も作れます。下書きの引用は原文と一字一句照合し、合わないものは出しません。' : '文章は作りません。') . 'どの問いを出すかを決め、仕上げるのは人です。</p>';
    echo '<div class="panel">'; kg_search_form($q, 'assist', '論点の語（例: 高校 魅力化）'); echo '</div>';
    if (!$ts) { echo '<div class="panel"><h3>使い方</h3><ol><li>論点の語を1〜3つ入れる（例:「空き家 活用」「高校 魅力化」）</li><li>執行部の答弁の段落（原文）・過去の質問・事務事業評価の指標と意見が並ぶ</li><li>まだ聞かれていない問い、「検討してまいります」で止まっている問いを人が選ぶ</li><li>型に埋めて、事務所で仕上げる</li></ol></div>'; kg_foot(); return; }
    $ex = kg_search_exchanges($q, array(), 60); $sh = kg_search_sheets($q, array(), 20);
    echo '<div class="grid"><div class="card"><div class="k">質問と答弁の組</div><div class="v">' . count($ex) . '</div></div><div class="card"><div class="k">関係する事務事業評価</div><div class="v">' . count($sh) . '</div></div></div>';
    // 1. 答弁
    echo '<h2>1. 執行部はこう答えている（語を含む答弁の段落・原文）</h2><p class="src">答弁のうち、語を全部含む段落だけを新しい順に抜きました。要約していません。</p>'; $n = 0;
    foreach ($ex as $e) foreach ($e['a'] as $a) foreach (kg_paras($a['text']) as $p) {
        if (!kg_has_all($p, $ts) || mb_strlen($p) < 15) continue;
        echo '<div class="ex"><blockquote class="a">' . kg_mark(h($p), $ts) . '</blockquote><div class="meta">' . h(kg_speaker($a)) . '　' . h(kg_jdate($e['m']['date'])) . '　<a href="' . h(kg_u('m', array('id' => $e['m']['meeting_id'])) . '#s' . $a['seq']) . '">会議録</a> ' . kg_tags_html($a) . '</div></div>';
        if (++$n >= 10) break 3;
    }
    if (!$n) echo '<div class="panel"><p>答弁の段落に、語そのものは出てきません。答弁は言い換えて答えることが多いので、下の組から全文をご覧ください。</p></div>';
    // 2. 定型句
    $tagged = array_values(array_filter($ex, fn($e) => array_filter($e['a'], fn($a) => kg_tags((string)$a['tags']))));
    echo '<h2>2. 答弁に定型句が出た組（' . count($tagged) . '組）</h2><p class="src">「検討してまいります」「考えておりません」などの語が答弁にある組です。語の一致で、答弁の評価ではありません。同じ聞き方をすると同じ答えが返りやすい、という材料です。</p>';
    foreach (array_slice($tagged, 0, 6) as $e) kg_ex_html($e, $ts);
    // 3. 評価
    echo '<h2>3. 関係する事務事業評価（' . count($sh) . '件）</h2><p class="src">事業名・目的・概要・指標・意見のどこかに語を全部含む事業です。指標の目標と実績は、評価の表の字のままです。</p>';
    if (!$sh) echo '<div class="panel"><p>当たる事業はありません。</p></div>';
    foreach (array_slice($sh, 0, 6) as $s) kg_sheet_card($s, $ts);
    // 4. 過去の質問
    echo '<h2>4. 過去の質問と答弁（' . count($ex) . '組・新しい順）</h2>'; foreach ($ex as $e) kg_ex_html($e, $ts);
    if (!$ex) echo '<div class="panel"><p>収録した会議録に、その語を含む質問はありません。<b>まだ質問されていない論点</b>かもしれません。</p></div>';
    kg_expand_slot($q);
    // 5. 型
    echo '<h2>5. 一般質問の型（空欄を人が埋める）</h2><div class="panel"><pre class="draft">' . h(kg_draft_template()) . '</pre></div>';
    // 6. 下書き
    if (KG_LLM_ON) {
        $src = kg_draft_sources($q); $nn = count(array_filter($src, fn($s) => $s['kind'] !== '質問'));
        echo '<h2 id="draft">6. 下書きを作る（AI）</h2><div class="panel">';
        if (!$nn || count($ts) > 3 || mb_strlen($q) > 40) echo '<p>' . (!$nn ? '語を含む答弁も事務事業評価も見つからないので、この語では下書きを作れません。' : '下書きは、論点の語が3つまで・全部で40字までのときに作れます。') . '</p>';
        else {
            echo '<p>上の答弁の段落・評価・過去の質問から ' . count($src) . ' 件を、番号つきの出典として AI（' . h(KG_LLM_MODEL) . '）に渡し、型に沿った下書きを作らせます。</p><p class="src">作ったあと、このサーバーで次を確かめます。「」の引用が渡した原文に一字一句含まれるか、出典番号が渡したものか、前提の事実の数字が引いた出典の原文にあるか。1つでも外れたら下書きは出しません。30秒〜1分ほどかかります。下書きは保存しません。1時間に' . (int)KG_DRAFT_PER_HOUR . '回まで。</p>';
            echo '<p><button class="btn" id="mk" type="button" data-q="' . h($q) . '" data-u="' . h(kg_u('draft')) . '">下書きを作る</button></p><div id="out"></div><noscript><p>下書きを作るには JavaScript を有効にしてください。</p></noscript>';
            echo '<script>(function(){var b=document.getElementById("mk"),o=document.getElementById("out");b.addEventListener("click",function(){b.disabled=true;var t=b.textContent;b.textContent="作っています（30秒〜1分）…";o.innerHTML="";var fd=new FormData();fd.append("q",b.getAttribute("data-q"));fetch(b.getAttribute("data-u"),{method:"POST",body:fd,headers:{"X-Requested-With":"kgikai"}}).then(function(r){return r.json()}).then(function(j){if(j.ok){o.innerHTML=j.html}else{var p=document.createElement("p");p.className="bad";p.textContent=j.message||"作れませんでした。";o.appendChild(p)}}).catch(function(){var p=document.createElement("p");p.className="bad";p.textContent="AI から応答がありませんでした。時間をおいてもう一度お試しください。";o.appendChild(p)}).then(function(){b.disabled=false;b.textContent=t})})})();</script>';
        }
        echo '</div>';
    }
    kg_foot();
}
function kg_page_draft(): void
{
    header('Content-Type: application/json; charset=UTF-8'); header('Cache-Control: no-store');
    $out = function (int $c, array $o) { http_response_code($c); echo json_encode($o, JSON_UNESCAPED_UNICODE); };
    if (!KG_LLM_ON) { $out(404, array('ok' => false, 'message' => 'この設置では下書きを作りません。')); return; }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'kgikai') { $out(405, array('ok' => false, 'message' => '画面の「下書きを作る」から使ってください。')); return; }
    $r = kg_make_draft((string)($_POST['q'] ?? ''));
    if (!$r['ok']) { $out((int)$r['code'], array('ok' => false, 'message' => $r['message'], 'checks' => $r['checks'] ?? array())); return; }
    $used = array(); foreach ($r['draft']['quotes'] as $x) $used[(int)$x['src']] = 1; foreach ($r['draft']['facts'] as $x) foreach ((array)$x['src'] as $n) $used[(int)$n] = 1;
    $html = '<p class="ai">AI が作った下書きです。出す前に、引用と事実を原文で必ず確かめてください。</p><pre class="draft">' . h($r['text']) . '</pre>'
          . '<p class="src">検査の結果: 「」の引用 ' . count($r['draft']['quotes']) . '件は、どれも出典の原文に一字一句含まれていました。出典番号はすべてこちらから渡した材料のもので、前提の事実の数字も、引いた出典の原文にあるものだけです。下書きは保存していません。</p><h3>出典（AI に渡した原文）</h3><ol class="srcs">';
    foreach ($r['sources'] as $s) {
        parse_str($s['ref'] === '' ? '' : strtok($s['ref'], '#'), $ref); $u = isset($ref['sheet']) ? kg_u('sheet', array('id' => $ref['sheet'])) : kg_u('m', array('id' => $ref['m'] ?? '')) . (strpos($s['ref'], '#') !== false ? '#' . substr($s['ref'], strpos($s['ref'], '#') + 1) : '');
        $html .= '<li value="' . (int)$s['n'] . '">' . (isset($used[$s['n']]) ? '<b>' : '') . h($s['kind'] . '｜' . $s['label']) . (isset($used[$s['n']]) ? '</b>（下書きで使用）' : '') . '　<a href="' . h($u) . '">原文</a><details><summary>渡した原文</summary><div>' . h($s['text']) . '</div></details></li>';
    }
    $out(200, array('ok' => true, 'html' => $html . '</ol>'));
}

// ── 会議録 ──────────────────────────────────────────────────
function kg_page_meetings(): void
{
    kg_head('会議録の一覧', '取り込んだ会議録の一覧です。');
    echo '<h1>会議録</h1><p class="lead">取り込んだ会議録です。新しい順。</p><div class="ts"><table class="t"><tr><th>日</th><th>会議</th><th>発言</th></tr>';
    foreach (kg_all("SELECT m.*, (SELECT count(*) FROM speeches s WHERE s.meeting_id = m.meeting_id AND s.role IN ('議員','執行部')) n FROM meetings m ORDER BY date DESC") as $m) echo '<tr><td>' . h(kg_jdate($m['date'])) . '</td><td><a href="' . h(kg_u('m', array('id' => $m['meeting_id']))) . '">' . h($m['title']) . '</a></td><td>' . (int)$m['n'] . '</td></tr>';
    echo '</table></div>'; kg_foot();
}
function kg_page_meeting(): void
{
    $m = kg_one('SELECT * FROM meetings WHERE meeting_id = ?', array((string)($_GET['id'] ?? ''))); if (!$m) { kg_404('その会議は取り込まれていません'); return; }
    $q = trim((string)($_GET['q'] ?? '')); $ts = kg_terms($q);
    kg_head($m['title'], $m['title'] . '（' . kg_jdate($m['date']) . '）の会議録。');
    echo '<p class="src"><a href="' . h(kg_u('meetings')) . '">会議録</a> › ' . h(kg_jdate($m['date'])) . '</p><h1>' . h($m['title']) . '</h1><p class="lead">' . h(kg_jdate($m['date'])) . '　' . h($m['body']) . ($m['source_url'] ? '　<a href="' . h($m['source_url']) . '" rel="nofollow">原本</a>' : '') . '</p>';
    echo '<div class="panel"><form class="s" method="get" action="kgikai.php"><input type="hidden" name="p" value="m"><input type="hidden" name="id" value="' . h($m['meeting_id']) . '"><input type="text" name="q" value="' . h($q) . '" placeholder="この会議の中で印を付ける語" aria-label="印を付ける語"><button class="btn g" type="submit">印を付ける</button></form></div>';
    foreach (kg_all('SELECT * FROM speeches WHERE meeting_id = ? ORDER BY seq', array($m['meeting_id'])) as $s) {
        $cls = $s['role'] === '議員' ? 'q' : ($s['role'] === '執行部' ? 'a' : 'c');
        echo '<div class="sp ' . $cls . '" id="s' . (int)$s['seq'] . '"><div class="who">' . h($s['role'] === '議員' ? '質問　' : ($s['role'] === '執行部' ? '答弁　' : '')) . h(kg_speaker($s)) . ' ' . kg_tags_html($s) . '</div>';
        foreach (kg_paras($s['text']) as $p) echo '<p>' . kg_mark(h($p), $ts) . '</p>';
        echo '</div>';
    }
    echo '<p class="src">本文は会議録の字のままです（行の折り返しをつなぎ、字の間の空白を詰めています）。正しい記録は原本をご覧ください。</p>'; kg_foot();
}

// ── 事務事業評価 ────────────────────────────────────────────
function kg_page_sheets(): void
{
    $q = trim((string)($_GET['q'] ?? '')); $ts = kg_terms($q); $fy = (int)($_GET['fy'] ?? 0); $dir = (string)($_GET['dir'] ?? '');
    $rows = kg_search_sheets($q, array('fy' => $fy, 'dir' => $dir), 500);
    kg_head('事務事業評価の一覧', '取り込んだ事務事業評価の一覧です。');
    echo '<h1>事務事業評価</h1><p class="lead">取り込んだ事務事業評価です。方向性は評価に書かれた区分のままです。</p>';
    echo '<div class="panel"><form class="s" method="get" action="kgikai.php"><input type="hidden" name="p" value="sheets"><input type="text" name="q" value="' . h($q) . '" placeholder="事業名・目的・指標・意見を言葉で探す" aria-label="探す言葉"><button class="btn" type="submit">探す</button><div class="fr" style="flex-basis:100%"><label>年度 <select name="fy"><option value="">すべて</option>';
    foreach (kg_all('SELECT fy, count(*) n FROM sheets GROUP BY fy ORDER BY fy DESC') as $r) echo '<option value="' . (int)$r['fy'] . '"' . ($fy === (int)$r['fy'] ? ' selected' : '') . '>' . h(kg_fy_label((int)$r['fy'])) . '（' . (int)$r['n'] . '）</option>';
    echo '</select></label><label>方向性 <select name="dir"><option value="">すべて</option>'; foreach (KG_DIRECTIONS as $d) echo '<option' . ($dir === $d ? ' selected' : '') . '>' . h($d) . '</option>'; echo '</select></label></div></form></div>';
    echo '<p class="lead">' . count($rows) . '件</p>'; foreach ($rows as $s) kg_sheet_card($s, $ts); kg_foot();
}
function kg_page_sheet(): void
{
    $s = kg_one('SELECT * FROM sheets WHERE sheet_id = ?', array((string)($_GET['id'] ?? ''))); if (!$s) { kg_404('その事務事業評価は取り込まれていません'); return; }
    kg_head($s['name'] . '（' . kg_fy_label((int)$s['fy']) . ' 事務事業評価）', $s['name'] . 'の事務事業評価。');
    echo '<p class="src"><a href="' . h(kg_u('sheets')) . '">事務事業評価</a> › ' . h(kg_fy_label((int)$s['fy'])) . '</p><h1>' . h($s['name']) . '</h1><p><span class="tag d">方向性: ' . h($s['direction']) . '</span></p>';
    echo '<div class="panel"><dl class="f"><dt>年度</dt><dd>' . h(kg_fy_label((int)$s['fy'])) . '</dd><dt>担当</dt><dd>' . h($s['dept']) . '</dd><dt>基本目標</dt><dd>' . h($s['goal']) . '</dd><dt>基本施策</dt><dd>' . h($s['policy']) . '</dd></dl></div>';
    $ind = kg_indicators((string)$s['indicators']);
    if ($ind) { echo '<h2>指標</h2><div class="ts"><table class="t"><tr><th>指標</th><th>目標値</th><th>実績値</th></tr>'; foreach ($ind as $i) echo '<tr><td>' . h($i['name']) . '</td><td>' . h($i['target']) . '</td><td>' . h($i['actual']) . '</td></tr>'; echo '</table></div>'; }
    foreach (array('purpose' => '事業の目的', 'summary' => '事業の概要', 'opinion' => '意見・提言') as $k => $t) { if (trim((string)$s[$k]) === '') continue; echo '<h2>' . h($t) . '</h2><div class="panel">'; foreach (kg_paras((string)$s[$k]) as $p) echo '<p style="margin:4px 0">' . h($p) . '</p>'; echo '</div>'; }
    echo '<p class="src">出典: ' . ($s['source_url'] ? '<a href="' . h($s['source_url']) . '" rel="nofollow">' . h($s['source_label'] ?: '原本') . '</a>' : h($s['source_label'])) . '</p>';
    $kw = array_slice(array_values(array_filter(preg_split('/事業|事務|推進|運営|対策|及び|・/u', (string)$s['name']) ?: array(), fn($x) => mb_strlen($x) >= 2)), 0, 1);
    if ($kw) { $ex = kg_search_exchanges($kw[0], array(), 5); if ($ex) { echo '<h2>会議録で「' . h($kw[0]) . '」が出てくる質問と答弁</h2>'; foreach ($ex as $e) kg_ex_html($e, $kw); } echo '<p><a class="btn g" href="' . h(kg_u('assist', array('q' => $kw[0]))) . '">「' . h($kw[0]) . '」をアシストで並べる</a></p>'; }
    kg_foot();
}
function kg_page_doc(): void
{
    $d = kg_one('SELECT * FROM docs WHERE doc_id = ?', array((string)($_GET['id'] ?? ''))); if (!$d) { kg_404('その資料は取り込まれていません'); return; }
    kg_head($d['title'], $d['kind'] . '「' . $d['title'] . '」');
    echo '<h1>' . h($d['title']) . '</h1><p class="lead">' . h($d['kind']) . '　' . h(kg_jdate($d['date'])) . ($d['source_url'] ? '　<a href="' . h($d['source_url']) . '" rel="nofollow">原本</a>' : '') . '</p><div class="panel">';
    foreach (kg_paras((string)$d['text']) as $p) echo '<p style="margin:4px 0">' . h($p) . '</p>';
    echo '</div>'; kg_foot();
}

// ── このシステムについて ─────────────────────────────────────
function kg_page_about(): void
{
    kg_head('このシステムについて', 'できること、しないこと、データの出どころ。');
    echo '<h1>このシステムについて</h1><div class="panel"><h3>できること</h3><ul><li>会議録・事務事業評価・予算書などの資料を、本文の中まで言葉で探す</li><li>同じ論点で、過去に誰が何を質問し、執行部が何と答えたかを、質問と答弁の組で並べる</li><li>答弁に出る定型句（「検討してまいります」「考えておりません」など）を、語の一致で示す</li><li>事務事業評価の指標の目標と実績、外部の意見を、会議録と並べて見る</li><li>Claude Code などの AI から、MCP で読む（探す・読む・下書きの材料を受け取る・引用を照合する。書き換える命令はありません）</li></ul></div>';
    echo '<div class="panel"><h3>しないこと</h3><ul><li>要約・論評・答弁の良し悪しの判定。定型句は語の一致で、評価ではありません</li><li>議員ごとの発言の数や順位を出すこと</li><li>原文に無い答弁を引用として出すこと。照合で外れた下書きは捨てます</li>' . (KG_LLM_ON ? '<li>下書きを保存すること。控えるのは、同じ語で何度も AI を呼ばないための言い換えの語と、回数の上限のための記録（1時間で消します。IP アドレスはそのまま残さず、日ごとに変わる値にしてから数えます）だけです</li>' : '<li>外の AI やサービスに送ること。探すのはこのサーバーの中だけで済みます</li>') . '</ul></div>';
    if (KG_LLM_ON) echo '<div class="panel"><h3>AI（' . h(KG_LLM_MODEL) . '）を使うところ</h3><p>この設置では、次の2つだけに AI を使います。AI に送るのは、入れた語と、取り込んだ資料の抜き出しだけです。</p><ul><li><b>言い換えで探す</b> … 入れた語の言い換えを AI に出させ、その語でも探して、別の枠に出します</li><li><b>下書きを作る</b> … 答弁の段落・評価・過去の質問を番号つきの出典として AI に渡し、一般質問の下書きを作ります。「」の引用が渡した原文に一字一句含まれるか、出典番号が渡したものか、前提の事実の数字が出典にあるかを確かめ、外れたら出しません</li></ul></div>';
    $mt = kg_all('SELECT DISTINCT source_url FROM meetings WHERE source_url <> "" LIMIT 3');
    echo '<div class="panel"><h3>データ</h3><p>会議録 ' . (int)kg_val('SELECT count(*) FROM meetings') . '日分・事務事業評価 ' . (int)kg_val('SELECT count(*) FROM sheets') . '件・資料 ' . (int)kg_val('SELECT count(*) FROM docs') . '件（取り込み ' . h(kg_meta('imported') ?? '—') . '）。</p>' . (KG_SOURCE_NOTE !== '' ? '<p>' . KG_SOURCE_NOTE . '</p>' : '') . '</div>';
    kg_foot();
}

// ── 取り込み ────────────────────────────────────────────────
function kg_page_admin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) { session_name('kgikai'); session_set_cookie_params(array('httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']))); session_start(); }
    $msg = '';
    if (!KG_DEMO && strlen(KG_ADMIN_PASS) >= 12 && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['pass']) && !empty($_SESSION['kg_csrf']) && hash_equals($_SESSION['kg_csrf'], (string)($_POST['csrf'] ?? ''))) {
        $ok = kg_rate_ok('admin_try', 10);   // 合言葉を確かめるのは、画面を書き出す前（セッションの番号を変えるため）
        if ($ok && hash_equals(hash('sha256', KG_ADMIN_PASS), hash('sha256', (string)$_POST['pass']))) { session_regenerate_id(true); $_SESSION['kg_admin'] = 1; }
        else $msg = '<p class="bad">' . ($ok ? '合言葉が違います。' : '続けて間違えたため、しばらく使えません。') . '</p>';
    }
    kg_head('取り込み');
    echo '<h1>取り込み</h1>';
    if (KG_DEMO) { echo '<div class="panel"><p>デモでは取り込みを閉じています。入れ方は <a href="https://github.com/katsushi2441/kgikai/blob/main/docs/03_data.md">docs/03_data.md</a> にあります。</p></div>'; kg_foot(); return; }
    if (strlen(KG_ADMIN_PASS) < 12) { echo '<div class="panel"><p>kgikai_config.php の KG_ADMIN_PASS に、12字以上の合言葉を書くと使えます。</p></div>'; kg_foot(); return; }
    $post = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
    if (empty($_SESSION['kg_csrf'])) $_SESSION['kg_csrf'] = bin2hex(random_bytes(16));
    if ($post && !hash_equals($_SESSION['kg_csrf'], (string)($_POST['csrf'] ?? ''))) { echo '<p class="bad">画面が古くなっています。開き直してください。</p>'; kg_foot(); return; }
    echo $msg;
    if (empty($_SESSION['kg_admin'])) { echo '<form method="post" class="panel"><input type="hidden" name="csrf" value="' . h($_SESSION['kg_csrf']) . '"><label>合言葉 <input type="password" name="pass" autocomplete="current-password"></label> <button class="btn">入る</button></form>'; kg_foot(); return; }
    if ($post && isset($_FILES['csv'])) {
        $files = array(); $tmp = array();
        foreach ((array)$_FILES['csv']['name'] as $i => $nm) {
            if ((int)$_FILES['csv']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $kind = preg_replace('/\.csv$/i', '', basename((string)$nm)); if (!isset(KG_CSV[$kind])) { echo '<p class="bad">' . h($nm) . ': 名前は meetings.csv・speeches.csv・sheets.csv・docs.csv のどれかにしてください。</p>'; continue; }
            $files[$kind] = $_FILES['csv']['tmp_name'][$i];
        }
        if ($files) {
            if (isset($files['meetings'], $files['speeches']) === false && isset($files['speeches']) && !empty($_POST['replace'])) { echo '<p class="bad">発言を全部入れ替えるときは、meetings.csv も一緒に入れてください。</p>'; }
            else { $r = kg_import_files($files, !empty($_POST['replace'])); if ($r['ok']) { echo '<p class="ai">取り込みました: '; foreach ($r['counts'] as $k => $n) echo h($k) . ' ' . (int)$n . '件　'; echo '</p>'; } else { echo '<div class="bad"><p>取り込んでいません。次を直してください。</p><ul>'; foreach ($r['errors'] as $e) echo '<li>' . h($e) . '</li>'; echo '</ul></div>'; } }
        }
    }
    echo '<form method="post" enctype="multipart/form-data" class="panel"><input type="hidden" name="csrf" value="' . h($_SESSION['kg_csrf']) . '"><p>CSV（UTF-8・見出しの行つき）を選んでください。名前で種類を見分けます: <code>meetings.csv</code>（会議）・<code>speeches.csv</code>（発言）・<code>sheets.csv</code>（事務事業評価）・<code>docs.csv</code>（予算書・決算書・政務活動費などの資料）。列は docs/03_data.md のとおりです。</p>'
       . '<p><input type="file" name="csv[]" accept=".csv,text/csv" multiple></p><p><label><input type="checkbox" name="replace" value="1"> 選んだ種類を全部入れ替える（印が無ければ、同じ番号だけ置き換えて足す）</label></p><p><button class="btn">取り込む</button></p><p class="src">誤りが1つでもあると、何も入れずに、何行目が違うかを出します。</p></form>';
    echo '<div class="panel"><h3>いま入っているもの</h3><ul><li>会議 ' . (int)kg_val('SELECT count(*) FROM meetings') . '</li><li>発言 ' . (int)kg_val('SELECT count(*) FROM speeches') . '</li><li>事務事業評価 ' . (int)kg_val('SELECT count(*) FROM sheets') . '</li><li>資料 ' . (int)kg_val('SELECT count(*) FROM docs') . '</li></ul></div>';
    kg_foot();
}
