#!/usr/bin/env python3
"""デモのデータ（島根県隠岐の島町）の PDF を取ってくる。取ったものは data/raw/ に置き、取り直さない。

  /usr/bin/python3 scripts/fetch_okinoshima.py [--n 6]

- 会議録: 町議会の「会議録」一覧ページから、名前に「一般質問」を含む PDF を新しい順に --n 本。
- 事務事業外部評価結果報告書: 令和3〜8年度の6本（総合振興計画審議会が、担当課の評価シートをもとにまとめたもの）。

隠岐の島町のホームページ利用規約は政府標準利用規約（第2.0版）に準拠し、商用利用を含む複製・翻案を認めている
（https://www.town.okinoshima.shimane.jp/soshiki/somu/gyomu/11/3/1554.html ・2027-01-01 に確かめた）。
robots.txt は置かれていない（404）。1本ごとに2秒あけ、同じファイルは取り直さない。
"""
import argparse, html, json, pathlib, re, time, urllib.request

ROOT = pathlib.Path(__file__).resolve().parent.parent
RAW = ROOT / "data" / "raw" / "okinoshima"
BASE = "https://www.town.okinoshima.shimane.jp"
LIST = BASE + "/soshiki/gikaijimukyoku/gyomu/1/4/74.html"
EVAL = [(fy, f"{BASE}/material/files/group/17/{fy - 2018:02d}gaibuhyouka.pdf") for fy in range(2021, 2027)]
EVAL_PAGE = BASE + "/chosei/gyosei_unei/seisaku-keikaku/10/8173.html"
UA = "Mozilla/5.0 (compatible; kgikai-demo-fetch/1.0)"


def get(url: str) -> bytes:
    with urllib.request.urlopen(urllib.request.Request(url, headers={"User-Agent": UA}), timeout=90) as r:
        return r.read()


def save(url: str, name: str) -> pathlib.Path:
    p = RAW / name
    if p.exists() and p.stat().st_size > 1000:
        return p
    b = get(url)
    if not b.startswith(b"%PDF"):
        raise SystemExit(f"PDF でない: {url}")
    p.write_bytes(b); time.sleep(2)
    return p


def main() -> None:
    ap = argparse.ArgumentParser(); ap.add_argument("--n", type=int, default=6); a = ap.parse_args()
    RAW.mkdir(parents=True, exist_ok=True)
    page = get(LIST).decode("utf-8", "replace")
    items = []
    for m in re.finditer(r'<a[^>]+href="([^"]+\.pdf)"[^>]*>(.*?)</a>', page, re.S):
        label = html.unescape(re.sub(r"<[^>]+>", "", m.group(2))).strip()
        label = re.sub(r"\s*\(PDFファイル[^)]*\)\s*$", "", label)
        if "一般質問" not in label or not label.startswith("令和"):
            continue
        url = m.group(1); url = "https:" + url if url.startswith("//") else (BASE + url if url.startswith("/") else url)
        items.append({"label": label, "url": url})
    items = items[: a.n]
    out = {"list_page": LIST, "eval_page": EVAL_PAGE, "minutes": [], "evals": []}
    for it in items:
        name = "minutes_" + it["url"].rsplit("/", 1)[1]
        save(it["url"], name); out["minutes"].append(dict(it, file=name)); print("会議録", it["label"])
    for fy, url in EVAL:
        name = f"eval_{fy}.pdf"
        save(url, name); out["evals"].append({"fy": fy, "url": url, "file": name}); print("外部評価", fy)
    (RAW / "sources.json").write_text(json.dumps(out, ensure_ascii=False, indent=1), encoding="utf-8")


if __name__ == "__main__":
    main()
