<?php
// modules/users/delete.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);

// Нельзя удалить самого себя
if ($id === (int)($_SESSION['user_id'] ?? 0)) {
    $_SESSION['flash_error'] = 'Нельзя удалить свою собственную учётную запись.';
    header('Location: index.php?page=users');
    exit;
}

if ($id > 0) {
    try {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $_SESSION['flash_success'] = 'Пользователь успешно удалён.';
    } catch (PDOException $e) {
        $_SESSION['flash_error'] = 'Ошибка при удалении: ' . $e->getMessage();
    }
}

header('Location: index.php?page=users');
exit;