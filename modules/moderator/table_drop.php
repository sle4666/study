<?php
// modules/moderator/table_drop.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireStructureManager();

$tableName = trim($_GET['table'] ?? '');

// Системные таблицы, которые нельзя случайно стереть
$protected = ['users', 'unblock_requests'];

if (in_array($tableName,$protected, true)) {
    $_SESSION['flash_error'] = "Таблицу «{$tableName}» удалять запрещено (системная)!";
    header('Location: index.php?page=db_tables');
    exit;
}

if ($tableName !== '') {
    try {
        $pdo->exec("DROP TABLE IF EXISTS `{$tableName}`");
        $_SESSION['flash_success'] = "Таблица «{$tableName}» успешно удалена из базы данных.";
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = "Ошибка при удалении таблицы: " . $e->getMessage();
    }
}

header('Location: index.php?page=db_tables');
exit;