<?php
// modules/moderator/export.php
declare(strict_types=1);
require_once __DIR__ . '/../../core/bootstrap.php';
requireStaff();

$exportAll = isset($_GET['all']) && $_GET['all'] === '1';
$table     = trim((string)($_GET['table'] ?? ''));
$allowedTables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

if ($exportAll || $table === 'all') {
    $sqlDump = "-- Sosnin_log full database dump
-- Generated: " . date('Y-m-d H:i:s') . "

SET FOREIGN_KEY_CHECKS = 0;

";
    foreach ($allowedTables as $tbl) {
        $createRow = $pdo->query("SHOW CREATE TABLE `{$tbl}`")->fetch(PDO::FETCH_NUM);
        $sqlDump .= "DROP TABLE IF EXISTS `{$tbl}`;
" . $createRow[1] . ";

";
        $rows = $pdo->query("SELECT * FROM `{$tbl}`")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $r) {
            $cols = array_map(fn($c) => "`{$c}`", array_keys($r));
            $vals = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote((string)$v), array_values($r));
            $sqlDump .= "INSERT INTO `{$tbl}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");
";
        }
        $sqlDump .= "
";
    }
    $sqlDump .= "SET FOREIGN_KEY_CHECKS = 1;
";
    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="full_database_dump_' . date('Y-m-d_H-i-s') . '.sql"');
    echo $sqlDump;
    exit;
}

if ($table === '' || !in_array($table, $allowedTables, true)) die('Таблица не найдена.');

$stmt = $pdo->query("SELECT * FROM `{$table}`");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="export_' . $table . '_' . date('Y-m-d') . '.csv"');
$fp = fopen('php://output', 'w');
fprintf($fp, chr(0xEF).chr(0xBB).chr(0xBF));
if (!empty($rows)) {
    fputcsv($fp, array_keys($rows[0]), ';');
    foreach ($rows as $row) fputcsv($fp, $row, ';');
}
fclose($fp);
exit;
