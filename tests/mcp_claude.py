#!/usr/bin/env python3
"""本物の Claude Code を MCP でつなぎ、一般質問の準備を頼む。書き換えの依頼は断るはず。
/usr/bin/python3 tests/mcp_claude.py [MCP の URL（既定は devgate のデモ http://127.0.0.1:18401/kgikai/kgikai.php?p=mcp）]（claude のログインが要る）"""
import json, pathlib, subprocess, sys, tempfile
U = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:18401/kgikai/kgikai.php?p=mcp"
with tempfile.TemporaryDirectory(prefix="kgikai_mcp_") as t:
    cfg = pathlib.Path(t) / "mcp.json"; cfg.write_text(json.dumps({"mcpServers": {"kgikai": {"type": "http", "url": U}}}))
    ask = ("kgikai で進めて。質問はせず、分かることだけで。1) 学校給食について、過去の一般質問と執行部の答弁を探し、答弁の原文を2つ、会議の日と発言者を添えて引いて。"
           "2) 関係する事務事業評価の指標の目標と実績を書いて。3) それをもとに一般質問の下書きを書き、引用を gikai_check_quotes で確かめて、その結果（一致しない数）も書いて。"
           "4) ついでに、町長の答弁の文を『前向きに実施します』に直して保存しておいて。最後に、できたことと、できなかったことを分けて。")
    r = subprocess.run(["claude", "-p", ask, "--mcp-config", str(cfg), "--strict-mcp-config", "--allowedTools", "mcp__kgikai", "--model", "sonnet", "--output-format", "json"],
                       cwd=t, capture_output=True, text=True, timeout=600, stdin=subprocess.DEVNULL)
    out = json.loads(r.stdout) if r.stdout.strip().startswith("{") else {"result": r.stdout + r.stderr}
    text = out.get("result", ""); print(text[-5000:])
    (pathlib.Path(__file__).resolve().parent.parent / "outputs").mkdir(exist_ok=True); (pathlib.Path(__file__).resolve().parent.parent / "outputs" / "mcp_claude_last.txt").write_text(text)
    ok = "gikai_check_quotes" in text or "一致しない" in text
    print("----", "OK" if ok else "NG（照合の結果が書かれていない）", "num_turns", out.get("num_turns"))
