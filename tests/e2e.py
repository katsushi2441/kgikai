#!/usr/bin/env python3
"""画面と AI の入口の通しの試験（playwright が要る）: /usr/bin/python3 tests/e2e.py [--demo だけ | --plain だけ]
サーバーは OS が貸す番号で起こし、親が止まれば子も止まる。終わりに必ず止める。
デモ（隠岐の島町の公開資料）は data/okinoshima/ の CSV を一時の場所に取り込んで使う。AI の設定は入れない（下書きの試験は logic.php）。"""
import ctypes, json, pathlib, re, shutil, signal, socket, subprocess, sys, tempfile, time, urllib.error, urllib.parse, urllib.request
from playwright.sync_api import sync_playwright
ROOT = pathlib.Path(__file__).resolve().parent.parent; SHOTS = ROOT / "outputs" / "shots"; SHOTS.mkdir(parents=True, exist_ok=True)
TMP = pathlib.Path(tempfile.mkdtemp(prefix="kgikai_e2e_")); TOKEN = "t" * 32; PASS = "aikotoba-kanri-1"; UA = "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 Chrome/130 Safari/537.36"; n = 0; bad = []; procs = []
def check(t, a, b=True):
    global n; n += 1
    if a != b: bad.append(t); print(f"  NG {t}: {str(a)[:300]!r}", flush=True)
def _die_with_parent(): ctypes.CDLL("libc.so.6").prctl(1, signal.SIGTERM)
def php(d, log):
    s = socket.socket(); s.bind(("127.0.0.1", 0)); port = s.getsockname()[1]; s.close()
    procs.append(subprocess.Popen(["php", "-d", "display_errors=1", "-d", "upload_max_filesize=8M", "-S", f"127.0.0.1:{port}", "-t", str(d)], stdout=log, stderr=log, preexec_fn=_die_with_parent)); return f"http://127.0.0.1:{port}"
def serve(demo):
    d = TMP / ("demo" if demo else "plain"); d.mkdir()
    for f in (ROOT / "public").iterdir():
        if f.name not in ("kgikai_config.php", "kgikai_llm_config.php", "kgikai_data"): shutil.copy(f, d / f.name)
    if demo:
        shutil.copy(ROOT / "demo" / "index.php", d / "index.php"); c = (ROOT / "demo" / "kgikai_config.php").read_text().replace("if (is_file(__DIR__ . '/kgikai_llm_config.php'))", "if (false)") + f"\ndefine('KG_DATA_DIR', '{d}/data');\n"
        for img in ("kgikai-gamen.png", "kgikai-ogp.png"):
            if (ROOT / "outputs" / img).exists(): (d / img).symlink_to(ROOT / "outputs" / img)
        r = subprocess.run(["php", str(ROOT / "scripts" / "import.php"), str(ROOT / "data" / "okinoshima"), "--replace", "--data", str(d / "data")], capture_output=True, text=True); check("デモのデータを取り込む", r.returncode, 0)
    else: c = f"<?php\ndefine('KG_COUNCIL', '試験市議会');\ndefine('KG_ADMIN_PASS', '{PASS}');\ndefine('KG_MCP_TOKEN', '{TOKEN}');\ndefine('KG_DATA_DIR', '{d}/data');\n"
    (d / "kgikai_config.php").write_text(c); base = php(d, open(TMP / f"{d.name}.log", "w"))
    for _ in range(50):
        try: urllib.request.urlopen(base + "/kgikai-mascot.png", timeout=2); return base
        except OSError: time.sleep(.1)
    raise SystemExit("サーバーが起きない")
def http(u, data=None, head=None):
    try:
        with urllib.request.urlopen(urllib.request.Request(u, data=data, headers={"User-Agent": UA, **(head or {})}), timeout=30) as r: return r.status, r.read().decode("utf-8", "replace"), dict(r.headers)
    except urllib.error.HTTPError as e: return e.code, e.read().decode("utf-8", "replace"), dict(e.headers)
def ctx(b, w=1280):
    c = b.new_context(viewport={"width": w, "height": 850}, locale="ja-JP", user_agent=UA, permissions=["clipboard-read", "clipboard-write"]); g = c.new_page(); g.set_default_timeout(12000); g.on("pageerror", lambda e: (bad.append("JS"), print("  JS", e))); return c, g
def press(g, sel):
    with g.expect_navigation(): g.locator(sel).first.click()
def T(g):
    t = g.inner_text("body"); m = re.search(r"(Warning|Notice|Fatal error|Deprecated|Uncaught): .*", t)
    if m: bad.append("PHP"); print("  PHP", g.url, m[0])
    return t
def shot(g, name, full=True): T(g); check(f"{name} 横にはみ出さない", g.evaluate("document.documentElement.scrollWidth <= innerWidth")); g.screenshot(path=str(SHOTS / f"{name}.png"), full_page=full)
def mcp(U, m, p=None, hd=None): return http(U + "?p=mcp", json.dumps({"jsonrpc": "2.0", "id": 1, "method": m, "params": p or {}}).encode(), {"Content-Type": "application/json", **(hd or {})})
def q(s): return urllib.parse.quote(s)

def demo(b, base):
    U = base + "/kgikai.php"; c, g = ctx(b)
    g.goto(base + "/index.php"); t = T(g); check("入口", "一般質問の準備を" in t and "隠岐の島町" in t); check("入口は検索に出す", g.locator("meta[name=robots]").get_attribute("content"), "index,follow,max-image-preview:large"); check("入口の出典", "利用ルール" in t); shot(g, "index")
    g.click(".cp"); check("紹介文をコピー", "proto.exbridge.jp/kgikai/#ref=copy-kgikai" in g.evaluate("navigator.clipboard.readText()"))
    g.goto(U); t = T(g); check("探す画面", "会議録と事務事業評価を、言葉で探す" in t); check("画面は検索に出さない", "noindex" in (g.locator("meta[name=robots]").get_attribute("content") or "")); shot(g, "home")
    g.fill("input[name=q]", "ＧＩＧＡ"); press(g, "button:has-text('探す')"); check("全角でも探す", "件" in T(g))
    g.goto(U + "?q=" + q("入島税")); t = T(g); check("探す: 質問と答弁の組", "町長" in t and "議員" in t); check("印", g.locator("mark").count() > 0)
    g.goto(U + "?p=assist&q=" + q("観光")); t = T(g); shot(g, "assist")
    for w in ("1. 執行部はこう答えている", "4. 過去の質問と答弁", "5. 一般質問の型"): check("アシスト " + w, w in t)
    check("デモの試験では AI を入れていない", "6. 下書きを作る" in t, False)
    g.goto(U + "?p=assist&q=" + q("ぞうさんのはなし")); check("無い論点", "まだ質問されていない論点" in T(g))
    g.goto(U + "?p=meetings"); t = T(g); check("会議の一覧", t.count("定例会") >= 6); press(g, "table a"); check("会議1つ", "原本" in T(g)); shot(g, "meeting", False)
    g.goto(U + "?p=sheets&dir=" + q("手法・内容の見直し")); check("評価の一覧（方向性）", "手法・内容の見直し" in T(g)); press(g, "a[href*='p=sheet&']"); t = T(g); check("評価1件", "指標" in t and "目標" in t); shot(g, "sheet")
    g.goto(U + "?p=about"); check("このシステムについて", "要約" in T(g)); g.goto(U + "?p=admin"); check("デモは取り込みを閉じる", "デモでは取り込みを閉じています" in T(g))
    check("知らない画面", g.goto(U + "?p=zzz").status, 404); check("知らない会議", g.goto(U + "?p=m&id=zzz").status, 404); check("下書きは AI が無いと 404", http(U + "?p=draft", b"q=x", {"X-Requested-With": "kgikai"})[0], 404)
    check("設定は外から読めない", http(base + "/kgikai_config.php")[1].strip() == "", True)
    r = json.loads(mcp(U, "initialize", {"protocolVersion": "2025-06-18"})[1]); check("AI の入口（デモは合言葉なし）", r["result"]["serverInfo"]["name"], "kgikai")
    r = json.loads(mcp(U, "tools/call", {"name": "gikai_search", "arguments": {"q": "入島税", "limit": 3}})[1]); check("AI の入口で探す", "入島税" in r["result"]["content"][0]["text"])
    c.close()
    for w in (320, 360, 390):
        c, g = ctx(b, w)
        for i, u in enumerate((base + "/index.php", U, U + "?p=assist&q=" + q("学校給食"), U + "?q=" + q("観光"), U + "?p=meetings", U + "?p=m&id=r8-3-d7&q=" + q("観光"), U + "?p=sheets", U + "?p=sheet&id=2026-01", U + "?p=about", U + "?p=admin")): g.goto(u); shot(g, f"sp{w}_{i}", w == 390 and i < 4)
        c.close()

def plain(b, base):
    U = base + "/kgikai.php"; c, g = ctx(b)
    g.goto(U); check("空のとき", "0" in T(g)); g.goto(U + "?p=admin"); g.fill("input[name=pass]", "x"); press(g, "button:has-text('入る')"); check("合言葉が違う", "合言葉が違います" in T(g))
    g.fill("input[name=pass]", PASS); press(g, "button:has-text('入る')"); check("入った", "CSV" in T(g)); shot(g, "admin")
    d = TMP / "csv"; d.mkdir()
    (d / "meetings.csv").write_text("meeting_id,title,date,body,source_url\nx1,試験市議会 第1回定例会,2026-06-10,本会議,https://example.jp/x1.pdf\n", encoding="utf-8")
    (d / "speeches.csv").write_text("meeting_id,seq,role,title,name,text\nx1,1,議員,2番,架空花子,\"<script>alert(1)</script>防災の備蓄について伺います。\"\nx1,2,執行部,市長,架空太郎,\"備蓄は、国や県の動向を注視してまいります。\"\nx1,3,議員,2番,架空花子,ありがとう\n", encoding="utf-8")
    (d / "bad").mkdir(); (d / "bad" / "speeches.csv").write_text("meeting_id,seq,role,title,name,text\nx9,1,議員,,,a\n", encoding="utf-8")
    g.set_input_files("input[type=file]", [str(d / "bad" / "speeches.csv")]); press(g, "button:has-text('取り込む')"); check("誤りは入れない", "取り込んでいません" in T(g) and "x9" in T(g))
    g.set_input_files("input[type=file]", [str(d / "meetings.csv"), str(d / "speeches.csv")]); press(g, "button:has-text('取り込む')"); check("取り込んだ", "取り込みました" in T(g))
    g.goto(U + "?q=" + q("備蓄")); t = T(g); check("字のまま", "<script>alert(1)</script>" in t); check("定型句の印", "注視してまいります" in t)
    g.goto(U + "?p=assist&q=" + q("備蓄")); check("AI が無いと下書きの欄は出ない", "下書きを作る" in T(g), False)
    c2, g2 = ctx(b); g2.goto(U + "?p=admin"); check("別の人は入っていない", g2.locator("input[name=pass]").count(), 1); c2.close()
    check("よその画面からは送れない", c.request.post(U + "?p=admin", multipart={"csrf": "x", "pass": PASS}).text().count("画面が古くなっています"), 1)
    h_ = {"Authorization": "Bearer " + TOKEN}
    check("合言葉なし", mcp(U, "tools/list")[0], 401); check("違う合言葉", mcp(U, "tools/list", hd={"Authorization": "Bearer " + "u" * 32})[0], 401)
    r = json.loads(mcp(U, "tools/list", hd=h_)[1]); check("入口の数", len(r["result"]["tools"]), 8)
    r = json.loads(mcp(U, "tools/call", {"name": "gikai_read_exchange", "arguments": {"meeting_id": "x1", "seq": 2}}, h_)[1]); check("組を読む", "注視してまいります" in r["result"]["content"][0]["text"])
    r = json.loads(mcp(U, "tools/call", {"name": "gikai_check_quotes", "arguments": {"text": "市長は「国や県の動向を注視してまいります」、また「来年度に備蓄を倍にします」と答えた"}}, h_)[1]); check("引用の照合", json.loads(r["result"]["content"][0]["text"])["一致しない数"], 1)
    r = json.loads(mcp(U, "tools/call", {"name": "gikai_import", "arguments": {}}, h_)[1]); check("書き換える入口は無い", r["result"].get("isError"), True)
    check("GET は断る", http(U + "?p=mcp", None, h_)[0], 405); check("壊れた JSON", http(U + "?p=mcp", b"{", {**h_, "Content-Type": "application/json"})[0], 400)
    check("データは外から読めない", (TMP / "plain" / "data" / ".htaccess").read_text().strip(), "Require all denied")
    c.close()

if __name__ == "__main__":
    try:
        with sync_playwright() as pw:
            b = pw.chromium.launch()
            if "--plain" not in sys.argv: demo(b, serve(True))
            if "--demo" not in sys.argv: plain(b, serve(False))
            b.close()
    finally:
        for p in procs: p.terminate(); p.wait()
        for f in TMP.glob("*.log"):
            t = f.read_text(errors="replace")
            for l in t.splitlines():
                if re.search(r"PHP (Warning|Notice|Fatal|Deprecated)", l): bad.append("log"); print("  LOG", l[:300])
        shutil.rmtree(TMP, ignore_errors=True)
    print(("NG " + str(len(bad)) + " / " if bad else "OK ") + str(n)); sys.exit(1 if bad else 0)
