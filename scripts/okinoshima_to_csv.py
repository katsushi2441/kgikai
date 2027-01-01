#!/usr/bin/env python3
"""デモのデータ（隠岐の島町）の PDF を、取り込み用の CSV（docs/03_data.md の形）に直す。

  /usr/bin/python3 scripts/okinoshima_to_csv.py      → data/okinoshima/*.csv
  php scripts/import.php data/okinoshima              → kgikai_data/kgikai.sqlite

要るもの: poppler の pdftotext（-bbox-layout・-bbox）。Python は標準の部品だけ。
本文は PDF の字のまま。要約も言い換えもしない。行の折り返しをつなぎ、字の間の空白（「村 上 一」）だけを詰める。

会議録: 「○２番（ 村 上 一 ）」「○番外（ 町長 … ）」「○議長（ … ）」の行で発言を分ける。
  字下げの行（左端が本文の行より右）で段落を分ける。「（本会議休憩宣告 …）」のような中央の注記は除く。
評価: 事務事業外部評価結果報告書の1事業の区画を、字の位置で読む（事業名・基本目標・基本施策・担当課・指標・目的・概要・方向性・意見）。
  各報告書の「合計」の事業数と、読めた区画の数が合わなければ止める。
"""
import csv, html, json, pathlib, re, subprocess, sys

ROOT = pathlib.Path(__file__).resolve().parent.parent
RAW = ROOT / "data" / "raw" / "okinoshima"
OUT = ROOT / "data" / "okinoshima"
ZEN = str.maketrans("０１２３４５６７８９", "0123456789")
WORD = re.compile(r'<word xMin="([\d.]+)" yMin="([\d.]+)" xMax="([\d.]+)" yMax="([\d.]+)">([^<]*)</word>')


def pdf_pages(path: pathlib.Path):
    """ページごとの語（x0, y0, x1, 字）"""
    s = subprocess.run(["pdftotext", "-bbox", str(path), "-"], capture_output=True, text=True, check=True).stdout
    for body in re.findall(r"<page [^>]*>(.*?)</page>", s, re.S):
        yield [(float(a), float(b), float(c), html.unescape(t)) for a, b, c, d, t in WORD.findall(body)]


def glue(parts):
    """語をつなぐ。英数字どうしのときだけ空白を入れる"""
    out = ""
    for p in parts:
        if out and re.match(r"[A-Za-z0-9]", p) and re.search(r"[A-Za-z0-9]$", out):
            out += " "
        out += p
    return out


def rows(words, tol=3.0):
    """同じ高さの語を1行に（左から）。[(y, x0, 文字)]"""
    ws = sorted(words, key=lambda w: (w[1], w[0])); out = []
    for w in ws:
        if out and abs(out[-1][0] - w[1]) <= tol:
            out[-1][3].append(w)
        else:
            out.append([w[1], 0, "", [w]])
    res = []
    for y, _, _, g in out:
        g.sort(key=lambda w: w[0]); res.append((y, g[0][0], glue([w[3] for w in g]), max(w[2] for w in g)))
    return res


# ── 会議録 ────────────────────────────────────────────────
SPK = re.compile(r"^[○〇]?\s*((?:副?議長|[0-9０-９]+番|番外|委員長|副委員長))（(.+?)）\s*(.*)$")


def wareki_date(s: str) -> str:
    m = re.search(r"令和\s*([0-9０-９元]+)\s*年\s*([0-9０-９]+)\s*月\s*([0-9０-９]+)\s*日", s)
    if not m:
        return ""
    y = 1 if m.group(1) == "元" else int(m.group(1).translate(ZEN))
    return f"{2018 + y:04d}-{int(m.group(2).translate(ZEN)):02d}-{int(m.group(3).translate(ZEN)):02d}"


def minutes(path: pathlib.Path, label: str, url: str):
    lines = []
    for pw in pdf_pages(path):
        for y, x, t, _ in rows(pw):
            t = t.strip()
            if re.fullmatch(r"-\s*\d+\s*-", t):
                continue
            lines.append((x, t))
    date = ""
    for x, t in lines[:40]:
        if "開" in t or "令和" in t:
            date = date or wareki_date(t)
    body_x = sorted(x for x, t in lines)[len(lines) // 2]           # 本文の行の左端（いちばん多い位置）
    speeches, cur, started = [], None, False
    i = 0
    while i < len(lines):
        x, t = lines[i]
        head = t
        if x < body_x - 5 and re.match(r"^[○〇]?\s*(副?議長|[0-9０-９]+番|番外|委員長|副委員長)（", t):
            while "）" not in head and i + 1 < len(lines):              # 「○２番（ 村 上」「一 ）」のように2行に分かれる
                i += 1; head += lines[i][1]
            m = SPK.match(head.replace(" ", "").replace("　", ""))
            if m:
                started = True
                title, inner, rest = m.group(1), m.group(2), m.group(3)
                if title == "番外":
                    mm = re.match(r"^(町長|副町長|教育長|[^\s]{1,12}?(?:課長|室長|局長|部長|所長|長|監))(.+)$", inner)
                    role, t2, name = "執行部", (mm.group(1) if mm else ""), (mm.group(2) if mm else inner)
                elif "議長" in title or "委員長" in title:
                    role, t2, name = "議長", title, inner
                else:
                    role, t2, name = "議員", title.translate(ZEN), inner
                cur = {"role": role, "title": t2, "name": name, "paras": [rest] if rest else []}
                speeches.append(cur); i += 1; continue
        if not started or cur is None:
            i += 1; continue
        if x > body_x + 60 and t.startswith("（"):                       # 中央の注記（休憩・再開の宣告）
            i += 1; continue
        if x > body_x + 6 or not cur["paras"]:
            cur["paras"].append(t)
        else:
            cur["paras"][-1] = glue([cur["paras"][-1], t])
        i += 1
    m = re.search(r"令和(\d+)年第(\d+)回\((\d+)月\)定例会\s*第(\d+)日", label)
    mid = f"r{m.group(1)}-{m.group(2)}-d{m.group(4)}" if m else path.stem
    meeting = {"meeting_id": mid, "title": "隠岐の島町議会 " + label, "date": date, "body": "本会議", "source_url": url}
    out = []
    for n, s in enumerate(speeches, 1):
        text = "\n".join(p.strip() for p in s["paras"] if p.strip())
        if text:
            out.append({"meeting_id": mid, "seq": n, "role": s["role"], "title": s["title"], "name": s["name"], "text": text})
    return meeting, out


# ── 事務事業外部評価 ──────────────────────────────────────
LABEL = re.compile(r"^(令和.*|令|和|年|度|目|標|値|実|績|\d{1,2}|年度目標値|年度実績値)$")


def evals(path: pathlib.Path, fy: int, url: str):
    total, sheets = None, []
    for pno, pw in enumerate(pdf_pages(path), 1):
        for y, x, t, _ in rows(pw):
            m = re.fullmatch(r"合計\s*(\d+)", t.replace(" ", ""))
            if m and total is None:
                total = int(m.group(1))
        anchors = sorted((w[1], w[0] - 104) for w in pw if w[3] == "名" and 98 <= w[0] <= 120 and any(v[3] == "事" and v[0] < 70 and abs(v[1] - w[1]) < 2 for v in pw))
        for k, (ya, dx) in enumerate(anchors):
            yb = anchors[k + 1][0] - 5 if k + 1 < len(anchors) else 775
            ws = [w for w in pw if ya - 3 <= w[1] < yb]
            row_of = lambda dy, x0, x1: glue([w[3] for w in sorted(ws, key=lambda w: w[0]) if abs(w[1] - (ya + dy)) < 4 and x0 <= w[0] < x1])
            name, goal, policy = row_of(0, 120 + dx, 445), row_of(14, 120 + dx, 445), row_of(27, 120 + dx, 445)
            dept = " ".join(p for p in (row_of(14, 445, 600), row_of(27, 445, 600)) if p)
            ind = []
            marks = sorted((w[1], w[3]) for w in ws if w[3] in "①②③④⑤⑥" and w[0] < 72 + dx)
            for ym, mk in marks:
                cell = lambda x0, x1: glue([w[3] for w in sorted(ws, key=lambda w: w[0]) if abs(w[1] - ym) < 5 and x0 <= w[0] < x1 and not LABEL.match(w[3])])
                nm = cell(73 + dx, 325)
                if nm:
                    ind.append({"name": nm, "target": cell(350, 440), "actual": cell(440, 600)})
            yo = next((w[1] for w in ws if w[3] == "的" and 160 < w[0] < 195), None)
            ye = next((w[1] for w in ws if w[3] == "外" and 255 < w[0] < 290), None)
            if ye is None:   # 「外部評価」の見出しが無い区画もある。「方向性」の見出しの1行上を使う
                ye = next((w[1] - 13 for w in ws if w[3] == "方" and 55 < w[0] < 85), None)
            if yo is None or ye is None:
                raise SystemExit(f"{path.name} {pno}頁: 区画が読めない（{name}）")
            purpose = "".join(t for y, x, t, _ in rows([w for w in ws if yo + 6 < w[1] < ye - 2 and w[0] < 240 + dx]))
            srows = rows([w for w in ws if yo + 6 < w[1] < ye - 2 and w[0] >= 240 + dx])
            summary, right = [], max([r[3] for r in srows] or [0])
            for k2, (y, x, t, x1) in enumerate(srows):
                prev_full = k2 > 0 and srows[k2 - 1][3] >= right - 14
                if summary and prev_full and not re.match(r"^[・○〇●◆■□◇※（(【\[\d０-９①-⑩]", t):
                    summary[-1] += t
                else:
                    summary.append(t)
            direction = glue([w[3] for w in sorted(ws, key=lambda w: (w[1], w[0])) if w[1] > ye + 20 and w[0] < 140 + dx and w[3] not in ("方", "向", "性")])
            orows = rows([w for w in ws if w[1] > ye + 20 and w[0] >= 140 + dx])
            left, op = min([r[1] for r in orows] or [0]), []
            for y, x, t, x1 in orows:
                if op and x < left + 5:
                    op[-1] += t
                else:
                    op.append(t)
            sheets.append({"fy": fy, "name": name, "goal": goal, "policy": policy, "dept": dept, "indicators": ind,
                           "purpose": purpose, "summary": "\n".join(summary), "direction": direction,
                           "opinion": "\n".join(p.strip() for p in op), "page": pno})
    if total is None or total != len(sheets):
        raise SystemExit(f"{path.name}: 合計 {total} 事業のはずが {len(sheets)} 区画")
    return sheets


def main() -> None:
    src = json.loads((RAW / "sources.json").read_text(encoding="utf-8"))
    OUT.mkdir(parents=True, exist_ok=True)
    meetings, speeches = [], []
    for it in src["minutes"]:
        m, ss = minutes(RAW / it["file"], it["label"], it["url"]); meetings.append(m); speeches += ss
        print(f"{m['meeting_id']} {m['date']} 発言 {len(ss)}（議員 {sum(s['role'] == '議員' for s in ss)}・執行部 {sum(s['role'] == '執行部' for s in ss)}）")
    sheets = []
    for it in src["evals"]:
        ss = evals(RAW / it["file"], it["fy"], it["url"])
        for n, s in enumerate(ss, 1):
            s["sheet_id"] = f"{it['fy']}-{n:02d}"; s["source_url"] = it["url"]
            s["source_label"] = f"隠岐の島町 令和{it['fy'] - 2018}年度 事務事業外部評価結果報告書 {s.pop('page')}頁"
        sheets += ss; print(f"外部評価 {it['fy']} {len(ss)}事業")
    def w(name, cols, rows_):
        with open(OUT / name, "w", encoding="utf-8", newline="") as f:
            dw = csv.DictWriter(f, cols); dw.writeheader(); dw.writerows(rows_)
    w("meetings.csv", ["meeting_id", "title", "date", "body", "source_url"], meetings)
    w("speeches.csv", ["meeting_id", "seq", "role", "title", "name", "text"], speeches)
    for s in sheets:
        s["indicators"] = "\n".join(f"{i['name']}｜{i['target']}｜{i['actual']}" for i in s["indicators"])
    w("sheets.csv", ["sheet_id", "fy", "name", "goal", "policy", "dept", "purpose", "summary", "indicators", "direction", "opinion", "source_url", "source_label"], sheets)
    (OUT / "SOURCE.md").write_text(
        "# デモのデータの出どころ\n\n"
        "島根県隠岐の島町のホームページに公開されている PDF から、機械的に抜き出したもの。本文は原文の字のまま（行の折り返しをつなぎ、字の間の空白を詰めただけ）。\n\n"
        f"- 会議録（一般質問の日）: {src['list_page']}\n- 事務事業外部評価結果報告書（令和3〜8年度）: {src['eval_page']}\n"
        "- 利用規約: https://www.town.okinoshima.shimane.jp/soshiki/somu/gyomu/11/3/1554.html （政府標準利用規約（第2.0版）に準拠。商用利用を含む複製・翻案が可。出典の記載と、加工したことの記載が条件）\n\n"
        "出典: 隠岐の島町ホームページ（上の URL）をもとに株式会社エクスブリッジが加工して作成。\n", encoding="utf-8")
    print(f"→ {OUT}  会議 {len(meetings)}・発言 {len(speeches)}・評価 {len(sheets)}")


if __name__ == "__main__":
    main()
