<?php
// modules/feed/toggle_like.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Требуется авторизация.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
    echo json_encode(['success' => false, 'error' => 'Неверный токен безопасности.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$postId = (int)($_POST['post_id'] ?? 0);
$user   = currentUser();
$userId = (int)$user['id'];

if ($postId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Некорректный ID поста.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Проверяем, стоит ли уже лайк
$checkStmt = $pdo->prepare('SELECT id FROM feed_likes WHERE post_id = :pid AND user_id = :uid LIMIT 1');
$checkStmt->execute([':pid' => $postId, ':uid' => $userId]);
$existingLike = $checkStmt->fetch();

$liked = false;
if ($existingLike) {
    // Снимаем лайк
    $delStmt = $pdo->prepare('DELETE FROM feed_likes WHERE id = :id');
    $delStmt->execute([':id' => $existingLike['id']]);
    $liked = false;
} else {
    // Ставим лайк
    $insStmt = $pdo->prepare('INSERT INTO feed_likes (post_id, user_id, created_at) VALUES (:pid, :uid, NOW())');
    $insStmt->execute([':pid' => $postId, ':uid' => $userId]);
    $liked = true;
}

// Синхронизируем счетчик в feed_posts
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM feed_likes WHERE post_id = :pid');
$countStmt->execute([':pid' => $postId]);
$likesCount = (int)$countStmt->fetchColumn();

$updStmt = $pdo->prepare('UPDATE feed_posts SET likes_count = :cnt WHERE id = :pid');
$updStmt->execute([':cnt' => $likesCount, ':pid' => $postId]);

echo json_encode([
    'success'     => true,
    'liked'       => $liked,
    'likes_count' => $likesCount
], JSON_UNESCAPED_UNICODE);
exit;