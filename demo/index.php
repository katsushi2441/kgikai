<?php
// デモのトップ：Kurage 地方議会アシスト の説明。画面は kgikai.php
$url = 'https://proto.exbridge.jp/kgikai/';
$kapp = '8bfb621f9396ab7b';   // Kurage App Store の商品の番号
$book = 'https://www.exdirect.net/mind/hamada-chihou-giin';   // 進め方の本の URL（公開したら入れる）
$title = '一般質問の準備を、会議録と事務事業評価から（Kurage 地方議会アシスト）';
$desc = '地方議員と議員事務所のための、一般質問の準備のシステムのデモです。自治体の会議録と事務事業評価を取り込み、本文の中まで言葉で探し、同じ論点で過去に誰が何を質問し、執行部が何と答えたかを並べます。下書きの引用は、原文と一字一句照合し、合わないものは出しません。';
$share = '【Kurage 地方議会アシスト】一般質問の準備に。会議録と事務事業評価を本文の中まで探し、同じ論点の過去の質問と答弁を並べ、引用を原文と照合した下書きを作ります。隠岐の島町の公開資料で試せます。';
$faq = array(
    array('どの議会の資料が入っていますか？', 'このデモには、島根県隠岐の島町が町のホームページで公開している一般質問の会議録と、外部評価の報告書（事務事業評価）を入れています。町の利用ルールは政府標準利用規約（第2.0版）に準拠しており、加工と商用の利用が認められています。導入すると、あなたの議会の資料を入れて使います。'),
    array('自分の議会の会議録は、どう入れますか？', '会議録・発言・事務事業評価・資料を、決まった列の CSV にして取り込みます。会議録の検索システムやPDFから CSV を作るところは、議会ごとに形が違うので、導入のときに一緒に作ります。取り込むときに、日付や番号の形が違う行があれば、1件も入れずに何行目が違うかを示します。'),
    array('AIが書いた下書きは、そのまま使えますか？', '使えません。出す前に、議員ご本人が原文で確かめてください。このシステムは、下書きの中の「」の引用が、渡した答弁や評価の原文に一字一句あるか、前提の事実の数字が原文にあるかをサーバーで確かめ、合わないものは捨てます。それでも、問いの立て方が良いかどうかは判断しません。'),
    array('AIを使わずに使えますか？', '使えます。AIの設定をしなければ、探す・並べる・型を見る、だけのシステムになり、外へは何も送りません。AIを使うときは、自社のサーバーで動かすAIや、契約しているAIのどれにつなぐかを、設定のファイルで決めます。'),
    array('議員ごとの発言の数や、答弁の良し悪しは出ますか？', '出しません。並べるのは原文と、その機械的な抜き出しだけです。「検討してまいります」などの言い回しに印が付きますが、語が一致したという印で、答弁の評価ではありません。要約も論評もしません。'),
    array('Claude Code などのAIから使えますか？', '使えます（MCP）。探す、質問と答弁の組を読む、会議の発言の一覧、事務事業評価の一覧と1件、資料を読む、下書きの材料を受け取る、引用を照合する、の8つです。どれも読むだけで、取り込む・消す命令は作っていません。このデモでは、合言葉なしでつなげます。'),
    array('レンタルサーバーに置けますか？', '置けます。PHP 8.1 以上と SQLite があれば動きます。データベースのサーバーは要りません。'),
);
$ld = array('@context' => 'https://schema.org', '@graph' => array(
    array('@type' => 'WebPage', 'name' => $title, 'url' => $url, 'description' => $desc, 'inLanguage' => 'ja'),
    array('@type' => 'SoftwareApplication', 'name' => 'Kurage 地方議会アシスト', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Web（PHP）', 'url' => $url, 'image' => $url . 'kgikai-ogp.png', 'description' => $desc, 'publisher' => array('@type' => 'Organization', 'name' => '株式会社エクスブリッジ', 'url' => 'https://exbridge.jp/')),
    array('@type' => 'FAQPage', 'mainEntity' => array_map(fn($q) => array('@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => array('@type' => 'Answer', 'text' => $q[1])), $faq)),
    array('@type' => 'BreadcrumbList', 'itemListElement' => array(array('@type' => 'ListItem', 'position' => 1, 'name' => 'デモ一覧', 'item' => 'https://proto.exbridge.jp/'), array('@type' => 'ListItem', 'position' => 2, 'name' => 'Kurage 地方議会アシスト', 'item' => $url))),
));
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$A = 'kgikai.php';
?><!doctype html>
<html lang="ja"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($url) ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="color-scheme" content="light only">
<meta property="og:type" content="website"><meta property="og:site_name" content="株式会社エクスブリッジ">
<meta property="og:title" content="<?= e($title) ?>"><meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:url" content="<?= e($url) ?>"><meta property="og:image" content="<?= e($url) ?>kgikai-ogp.png"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:locale" content="ja_JP">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="<?= e($url) ?>kgikai-ogp.png">
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<style>
:root{--b:#0a7f76;--bd:#075a54;--ink:#1b2329;--mut:#55626c;--line:#cbdfda;--paper:#f4faf8}
*{box-sizing:border-box}html,body{overflow-x:hidden;max-width:100%}
body{margin:0;background:var(--paper);color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","Hiragino Sans","Noto Sans JP",sans-serif;line-height:1.8}
img{max-width:100%;height:auto}a{color:var(--bd)}
.wrap{width:min(1060px,calc(100% - 32px));margin:0 auto}
header{background:#fff;border-bottom:1px solid var(--line)}
header .wrap{display:flex;align-items:center;gap:10px;padding:12px 0}
header a.brand{display:flex;align-items:center;gap:9px;color:var(--ink);text-decoration:none;font-weight:900}
.brand-mark{width:29px;height:33px;object-fit:contain}
.hero{display:grid;grid-template-columns:minmax(0,1.4fr) minmax(0,.8fr);gap:28px;align-items:center;padding:36px 0 18px}
.hero>*{min-width:0}
.eyebrow{display:inline-block;background:#e0f1ed;color:var(--bd);border-radius:99px;padding:4px 12px;font-size:12.5px;font-weight:900}
h1{font-size:clamp(25px,5.4vw,40px);line-height:1.35;margin:12px 0}
.lead{color:var(--mut);font-size:16.5px;margin:0 0 14px}
.mascot{width:240px;height:auto;object-fit:contain;justify-self:center}
.btns{display:flex;gap:10px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;gap:6px;background:var(--b);color:#fff;font-weight:900;text-decoration:none;padding:13px 24px;border-radius:999px;border:0;font-size:16px;font-family:inherit;cursor:pointer}
.btn.ghost{background:#fff;color:var(--bd);border:1.5px solid var(--b)}
.pshare{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0 0 18px}
.pshare .btn{padding:7px 15px;font-size:13.5px;background:#fff;color:var(--ink);border:1.5px solid #9fcabf}
.pshare .btn.xb{background:#1b2329;color:#fff;border-color:#1b2329}.pshare .ok{font-size:13px;color:var(--bd);font-weight:800}
.hint{font-size:13px;color:var(--mut);margin-top:8px}
section{padding:22px 0}
h2{font-size:23px;margin:0 0 12px}
h3{font-size:17px;margin:0 0 6px}
.grid3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.grid2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:18px 20px;box-shadow:0 1px 2px rgba(20,40,25,.04);min-width:0}
.card p{margin:0;font-size:15px;color:#2c373f}
.tag{display:inline-block;font-size:12px;font-weight:900;color:var(--bd);background:#e0f1ed;border-radius:99px;padding:2px 10px;margin-bottom:8px}
.rule{border-left:6px solid var(--b)}
.scroll-x{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{border-collapse:collapse;width:100%;font-size:14.5px;background:#fff}th,td{border:1px solid var(--line);padding:8px 10px;text-align:left;vertical-align:top}th{background:#e0f1ed}
.steps{counter-reset:s;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.steps .card::before{counter-increment:s;content:counter(s);display:inline-flex;width:30px;height:30px;border-radius:50%;background:var(--b);color:#fff;font-weight:900;align-items:center;justify-content:center;margin-bottom:8px}
details{background:#fff;border:1px solid var(--line);border-radius:12px;padding:12px 16px;margin:0 0 10px}
summary{font-weight:800;cursor:pointer}details p{margin:8px 0 0;color:#2c373f}
footer{padding:26px 0 36px;text-align:center;font-size:13px;color:var(--mut)}footer a{color:var(--mut)}
@media(max-width:820px){.hero,.grid3,.grid2,.steps{grid-template-columns:minmax(0,1fr)}.mascot{width:150px}}</style></head><body>
<header><div class="wrap"><a class="brand" href="./"><img class="brand-mark" src="kgikai-mascot.png" width="29" height="33" alt="Kurage のマスコット">Kurage 地方議会アシスト</a></div></header>
<main class="wrap">
<div class="hero">
  <div>
    <span class="eyebrow">地方議員・議員事務所・議員を目指す人へ</span>
    <h1>一般質問の準備を、<br>会議録と事務事業評価から。</h1>
    <p class="lead">同じ論点で、過去に誰が何を質問し、執行部が何と答えたか。事務事業評価の指標は目標に届いているか。原文を1画面に並べ、引用を原文と照合した下書きを作ります。どの問いを出すかを決めるのは、議員ご本人です。</p>
    <div class="pshare">
      <a class="btn xb" target="_blank" rel="noopener" href="https://x.com/intent/post?<?= e(http_build_query(array('text' => $share, 'url' => $url . '#ref=x-share-kgikai'))) ?>">𝕏 Xで共有</a>
      <button class="btn cp" type="button" data-copy="<?= e($share . "\n" . $url . '#ref=copy-kgikai') ?>">紹介文とURLをコピー</button>
      <span class="ok" hidden>コピーしました</span>
    </div>
    <div class="btns"><a class="btn" href="<?= $A ?>?p=assist&amp;q=<?= e(rawurlencode('観光')) ?>">「観光」で試す</a> <a class="btn ghost" href="<?= $A ?>">探す画面を開く</a><?php if ($kapp !== ''): ?> <a class="btn ghost" href="https://kappstore.exbridge.jp/app.php?id=<?= e($kapp) ?>#ref=kgikai-demo">導入版を見る</a><?php endif; ?><?php if ($book !== ''): ?> <a class="btn ghost" href="<?= e($book) ?>#ref=kgikai-demo">進め方の本を見る</a><?php endif; ?></div>
    <p class="hint">島根県隠岐の島町が公開している会議録と外部評価の報告書を入れています。正式な記録は町の原本をご覧ください。</p>
  </div>
  <img class="mascot" src="kgikai-mascot.png" width="213" height="240" alt="Kurage のマスコット">
</div>
<?php if (is_file(__DIR__ . '/kgikai-gamen.png')): ?><section><h2>アシストの画面</h2><img src="kgikai-gamen.png" width="1500" height="900" alt="左は、論点の語を入れると、執行部の答弁の段落と事務事業評価が並ぶ画面。右は、引用を原文と照合した一般質問の下書き" style="border:1px solid var(--line);border-radius:14px;display:block"></section><?php endif; ?>
<section><h2>まず試すこと</h2><div class="steps">
  <div class="card"><h3>同じ論点の答弁を並べる</h3><p>アシストに「学校給食」と入れてみてください。語を含む答弁の段落、「検討してまいります」と答えた組、関係する事務事業評価が、原文のまま並びます。</p><p style="margin-top:10px"><a href="<?= $A ?>?p=assist&amp;q=<?= e(rawurlencode('学校給食')) ?>">「学校給食」で開く</a></p></div>
  <div class="card"><h3>評価シートの指標を見る</h3><p>事務事業評価の一覧で、方向性が「手法・内容の見直し」のものを開くと、指標の目標と実績と、外部評価の意見が読めます。</p><p style="margin-top:10px"><a href="<?= $A ?>?p=sheets&amp;dir=<?= e(rawurlencode('手法・内容の見直し')) ?>">見直しの事業を開く</a></p></div>
  <div class="card"><h3>下書きを作る</h3><p>アシストの下の「下書きを作る」を押すと、AI が型に沿って書きます。引用が原文と一字一句合わないときは、下書きを捨てて、その旨を出します。</p><p style="margin-top:10px"><a href="<?= $A ?>?p=assist&amp;q=<?= e(rawurlencode('入島税')) ?>#draft">「入島税」で開く</a></p></div>
</div></section>
<section><h2>できること</h2><div class="grid3">
  <div class="card"><span class="tag">探す</span><h3>本文の中まで、言葉で</h3><p>会議録・事務事業評価・予算書などの資料を、本文の中まで探します。全角と半角の違いは同じに見ます。発言者・期間・質問か答弁かで絞れます。</p></div>
  <div class="card"><span class="tag">並べる</span><h3>質問と答弁を組にして</h3><p>議員の質問1つと、それに続く執行部の答弁を1組にして、新しい順に並べます。前の定例会で何と答えたかを、原文で追えます。</p></div>
  <div class="card"><span class="tag">評価</span><h3>事務事業評価の指標</h3><p>事業の目的・概要・指標の目標と実績・方向性・意見を1件ずつ読めます。事業名の語から、関係する質問と答弁も並べます。</p></div>
  <div class="card"><span class="tag">下書き</span><h3>引用は原文と照合</h3><p>AI の設定があるときだけ、一般質問の下書きを作ります。引用は一字一句、数字は原文にあるかを確かめ、合わなければ出しません。</p></div>
  <div class="card"><span class="tag">取り込み</span><h3>CSV で、あなたの議会の資料を</h3><p>会議録・発言・評価・資料を CSV で取り込みます。形の違う行が1つでもあれば、何も入れずに何行目かを示します。</p></div>
  <div class="card"><span class="tag">AI の入口</span><h3>Claude Code から使う（MCP）</h3><p>探す・読む・材料を受け取る・引用を照合する、の読むだけの窓口です。AI が自分で書いた下書きの引用も、原文と照合できます。</p></div>
</div></section>
<section><h2>できないこと</h2><div class="card rule"><p>要約・論評・答弁の良し悪しの判定はしません。議員ごとの発言の数や順位も出しません。会議録のPDFや検索システムから CSV を作るところは議会ごとに形が違い、導入のときに作ります。PDFから文字を取り出したものなので、原本と字が違う所がありえます。AI の下書きは、引用と数字を照合しても、問いの立て方が適切かどうかは判断しません。出す前に必ず原本で確かめてください。</p></div></section>
<section><h2>よくある質問</h2><?php foreach ($faq as $q): ?><details><summary><?= e($q[0]) ?></summary><p><?= e($q[1]) ?></p></details><?php endforeach; ?></section>
<section><h2>出典</h2><p style="font-size:14px;color:var(--mut)">このデモの会議録と事務事業評価は、<a href="https://www.town.okinoshima.shimane.jp/">隠岐の島町ホームページ</a>で公開されている資料（<a href="https://www.town.okinoshima.shimane.jp/soshiki/somu/gyomu/11/3/1554.html">利用ルール</a>）をもとに、株式会社エクスブリッジが文字を取り出して作成したものです。</p></section>
</main>
<footer>株式会社エクスブリッジ　<a href="https://exbridge.jp/">exbridge.jp</a></footer>
<script>document.querySelectorAll('.cp').forEach(function(b){b.addEventListener('click',function(){navigator.clipboard.writeText(b.dataset.copy).then(function(){var o=b.parentNode.querySelector('.ok');o.hidden=false;setTimeout(function(){o.hidden=true},2000)})})})</script>
</body></html>
