<?php
// modules/friends/action.php
declare(strict_types=1);
require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $myId = (int)currentUser()['id'];
    $targetId = (int)($_POST['target_id'] ?? 0);
    $act = $_POST['act'] ?? '';
    if ($targetId > 0 && $targetId !== $myId) {
        if ($act === 'add') {
            $pdo->prepare("INSERT IGNORE INTO friends (user_id, friend_id, status) VALUES (?, ?, 'pending')")->execute([$myId, $targetId]);
            $_SESSION['flash_success'] = 'Заявка отправлена!';
        } elseif ($act === 'accept') {
            $pdo->prepare("UPDATE friends SET status = 'accepted' WHERE user_id = ? AND friend_id = ?")->execute([$targetId, $myId]);
            $_SESSION['flash_success'] = 'Добавлено в друзья!';
        }
    }
}
header('Location: ../../index.php?page=friends');
exit;
