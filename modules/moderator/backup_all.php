<?php
// modules/moderator/backup_all.php
declare(strict_types=1);
require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();
if (!hasRole('moderator')) exit('Доступ запрещён');

$rootDir = realpath(__DIR__ . '/../../');
$timestamp = date('Y-m-d_H-i-s');
$backupFolder = $rootDir . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR . 'snapshot_' . $timestamp;

if (!is_dir($backupFolder)) {
    mkdir($backupFolder, 0777, true);
}

$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$sqlDump = "-- Sosnin_log FULL SYSTEM SNAPSHOT\n-- Date: " . date('Y-m-d H:i:s') . "\n\nSET FOREIGN_KEY_CHECKS = 0;\n\n";

foreach ($tables as $tbl) {
    $createRow = $pdo->query("SHOW CREATE TABLE `{$tbl}`")->fetch(PDO::FETCH_NUM);
    $sqlDump .= "DROP TABLE IF EXISTS `{$tbl}`;\n" . $createRow[1] . ";\n\n";
    $rows = $pdo->query("SELECT * FROM `{$tbl}`")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $cols = array_map(fn($c) => "`{$c}`", array_keys($r));
        $vals = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote((string)$v), array_values($r));
        $sqlDump .= "INSERT INTO `{$tbl}` (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ");\n";
    }
    $sqlDump .= "\n";
}
$sqlDump .= "SET FOREIGN_KEY_CHECKS = 1;\n";

file_put_contents($backupFolder . DIRECTORY_SEPARATOR . 'full_database.sql', $sqlDump);

$siteCopyDir = $backupFolder . DIRECTORY_SEPARATOR . 'site_files';
mkdir($siteCopyDir, 0777, true);

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($rootDir, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$copiedCount = 0;
foreach ($iterator as $item) {
    $subPath = substr($item->getPathname(), strlen($rootDir) + 1);
    if (strpos($subPath, 'backups') === 0 || strpos($subPath, '.git') === 0 || strpos($subPath, '.pytest_cache') === 0) {
        continue;
    }
    $targetPath = $siteCopyDir . DIRECTORY_SEPARATOR . $subPath;
    if ($item->isDir()) {
        if (!is_dir($targetPath)) mkdir($targetPath, 0777, true);
    } else {
        copy($item->getPathname(), $targetPath);
        $copiedCount++;
    }
}

if (function_exists('logActivity')) {
    $u = currentUser();
    logActivity('Снимок системы', "Модератор {$u['login']} создал полный бекап в backups/snapshot_{$timestamp}");
}

$_SESSION['flash_success'] = "Полный снимок системы создан! Папка: backups/snapshot_{$timestamp} (Скопировано файлов: {$copiedCount} + полная БД).";
header('Location: ../../index.php?page=backups');
exit;
