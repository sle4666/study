<?php
// modules/moderator/backup_action.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if (!hasRole('moderator')) {
    http_response_code(403);
    exit('Доступ запрещён.');
}

$action   = (string)($_REQUEST['action'] ?? '');
$snapName = (string)($_REQUEST['snap'] ?? '');

// Жесткая валидация имени папки (защита от выхода за пределы backups/)
if (!preg_match('/^snapshot_[0-9]{4}-[0-9]{2}-[0-9]{2}_[0-9]{2}-[0-9]{2}-[0-9]{2}$/', $snapName)) {
    $_SESSION['flash_error'] = 'Некорректное имя снимка.';
    header('Location: ../../index.php?page=backups');
    exit;
}

$backupsDir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'backups';
$targetDir  = $backupsDir . DIRECTORY_SEPARATOR . $snapName;

if (!is_dir($targetDir)) {
    $_SESSION['flash_error'] = 'Указанный снимок не найден на диске.';
    header('Location: ../../index.php?page=backups');
    exit;
}

// 1. СКАЧИВАНИЕ ТОЛЬКО SQL-ДАМПА
if ($action === 'download_sql') {
    $sqlFile = $targetDir . DIRECTORY_SEPARATOR . 'full_database.sql';
    if (!file_exists($sqlFile)) {
        $_SESSION['flash_error'] = 'Файл full_database.sql не найден в этом снимке.';
        header('Location: ../../index.php?page=backups');
        exit;
    }

    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $snapName . '_db.sql"');
    header('Content-Length: ' . filesize($sqlFile));
    readfile($sqlFile);
    exit;
}

// 2. СКАЧИВАНИЕ ВСЕГО СНИМКА В ZIP
if ($action === 'download_zip') {
    if (!class_exists('ZipArchive')) {
        $_SESSION['flash_error'] = 'Расширение ZipArchive не включено в PHP.';
        header('Location: ../../index.php?page=backups');
        exit;
    }

    $tmpZip = sys_get_temp_dir() . DIRECTORY_SEPARATOR . $snapName . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($tmpZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($targetDir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::LEAVES_ONLY
        );
        foreach ($iterator as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relPath  = substr($filePath, strlen($targetDir) + 1);
                $zip->addFile($filePath, str_replace('\\', '/', $relPath));
            }
        }
        $zip->close();

        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $snapName . '.zip"');
        header('Content-Length: ' . filesize($tmpZip));
        readfile($tmpZip);
        @unlink($tmpZip);
        exit;
    }
}

// 3. УДАЛЕНИЕ СНИМКА
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) {
        $_SESSION['flash_error'] = 'Ошибка безопасности (CSRF).';
        header('Location: ../../index.php?page=backups');
        exit;
    }

    // Рекурсивное удаление папки снимка
    $it = new RecursiveDirectoryIterator($targetDir, RecursiveDirectoryIterator::SKIP_DOTS);
    $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($files as $file) {
        if ($file->isDir()) {
            @rmdir($file->getRealPath());
        } else {
            @unlink($file->getRealPath());
        }
    }
    @rmdir($targetDir);

    if (function_exists('logActivity')) {
        $u = currentUser();
        logActivity('Удаление снимка', "Модератор {$u['login']} удалил резервную копию {$snapName}");
    }

    $_SESSION['flash_success'] = "Снимок {$snapName} успешно удалён.";
    header('Location: ../../index.php?page=backups');
    exit;
}

header('Location: ../../index.php?page=backups');
exit;