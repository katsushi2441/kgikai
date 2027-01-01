<?php
/**
 * CSV の取り込み（コマンドで）。画面の ?p=admin と同じ検査をして、全部が正しいときだけ入れる。
 *   php scripts/import.php <CSV のフォルダ> [--replace] [--data <kgikai_data のフォルダ>]
 * フォルダの中の meetings.csv・speeches.csv・sheets.csv・docs.csv のうち、あるものを読む。
 * --replace は、同じ種類のデータを消してから入れる（無ければ足す・同じ番号は上書き）。
 */
declare(strict_types=1);
$args = array_slice($argv, 1); $dir = ''; $replace = false;
for ($i = 0; $i < count($args); $i++) {
    if ($args[$i] === '--replace') $replace = true;
    elseif ($args[$i] === '--data') define('KG_DATA_DIR', rtrim($args[++$i] ?? '', '/'));
    else $dir = $args[$i];
}
if ($dir === '' || !is_dir($dir)) { fwrite(STDERR, "使い方: php scripts/import.php <CSV のフォルダ> [--replace] [--data <フォルダ>]\n"); exit(2); }
require __DIR__ . '/../public/kgikai_lib.php';
$files = array();
foreach (array_keys(KG_CSV) as $k) if (is_file("$dir/$k.csv")) $files[$k] = "$dir/$k.csv";
if (!$files) { fwrite(STDERR, "CSV がありません: $dir\n"); exit(2); }
$r = kg_import_files($files, $replace);
if (!$r['ok']) { fwrite(STDERR, "取り込みませんでした:\n  " . implode("\n  ", $r['errors']) . "\n"); exit(1); }
echo "取り込みました: " . json_encode($r['counts'], JSON_UNESCAPED_UNICODE) . "\n";
foreach (array('meetings', 'speeches', 'sheets', 'docs') as $t) echo "  $t: " . kg_val("SELECT COUNT(*) FROM $t") . "\n";
