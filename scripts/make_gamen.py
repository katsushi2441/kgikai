#!/usr/bin/env python3
"""デモの入口に出す画面の絵（1500×900）を作る。先に bash scripts/build_demo.sh（AI つき）で devgate に載せておく:
/usr/bin/python3 scripts/make_gamen.py [画面の URL（既定 http://127.0.0.1:18401/kgikai/kgikai.php）]
左はアシストの画面（答弁の段落と評価）、右はスマホの幅で作った下書き（引用は原文と照合済み）。"""
import pathlib, sys, urllib.parse
from PIL import Image
from playwright.sync_api import sync_playwright
ROOT = pathlib.Path(__file__).resolve().parent.parent; O = ROOT / "outputs"; S = O / "shots"; S.mkdir(parents=True, exist_ok=True)
U = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:18401/kgikai/kgikai.php"
with sync_playwright() as p:
    b = p.chromium.launch()
    g = b.new_page(viewport={"width": 1280, "height": 900}); g.goto(U + "?p=assist&q=" + urllib.parse.quote("学校給食")); g.screenshot(path=str(S / "gamen_pc.png")); g.close()
    g = b.new_page(viewport={"width": 390, "height": 844}, device_scale_factor=2); g.goto(U + "?p=assist&q=" + urllib.parse.quote("学校給食") + "#draft")
    g.click("#mk"); g.wait_for_selector("#out pre.draft, #out p.bad", timeout=240000)
    if g.locator("#out pre.draft").count() == 0: raise SystemExit("下書きが出なかった: " + g.inner_text("#out"))
    g.locator("#out").scroll_into_view_if_needed(); g.evaluate("document.getElementById('out').scrollIntoView({block:'start'}); window.scrollBy(0,-70)"); g.screenshot(path=str(S / "gamen_sp.png")); b.close()
c = Image.new("RGB", (1500, 900), "#d7ece8")
m = Image.open(S / "gamen_pc.png").convert("RGB"); m = m.crop((0, 0, 1280, 900)).resize((900, round(900 * 900 / 1280))); c.paste(m, (30, (900 - m.height) // 2))
m = Image.open(S / "gamen_sp.png").convert("RGB").resize((480, round(480 * 1688 / 780))).crop((0, 0, 480, 840)); c.paste(m, (990, 30))
c.save(O / "kgikai-gamen.png", optimize=True); print(O / "kgikai-gamen.png")
