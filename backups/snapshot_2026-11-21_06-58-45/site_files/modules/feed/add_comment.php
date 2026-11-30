<?php
// modules/feed/add_comment.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Требуется авторизация.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
    echo json_encode(['success' => false, 'error' => 'Ошибка безопасности (CSRF).'], JSON_UNESCAPED_UNICODE);
    exit;
}

$postId  = (int)($_POST['post_id'] ?? 0);
$content = trim((string)($_POST['content'] ?? ''));
$user    = currentUser();

if ($postId <= 0 || $content === '') {
    echo json_encode(['success' => false, 'error' => 'Комментарий не может быть пустым.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Запись в базу
$stmt = $pdo->prepare('
    INSERT INTO feed_comments (post_id, user_id, comment_text, created_at) 
    VALUES (:pid, :uid, :text, NOW())
');
$stmt->execute([
    ':pid'  => $postId,
    ':uid'  => (int)$user['id'],
    ':text' => $content
]);

$authorName = $user['first_name'] ? ($user['first_name'] . ' ' . $user['last_name']) : $user['login'];

if (function_exists('logActivity')) {
    logActivity('Новый комментарий в ленте', "Пользователь {$user['login']} ответил на пост #{$postId}");
}

echo json_encode([
    'success' => true,
    'comment' => [
        'author'     => htmlspecialchars($authorName),
        'role'       => htmlspecialchars($user['role']),
        'text'       => nl2br(htmlspecialchars($content)),
        'date'       => date('d.m.Y H:i')
    ]
], JSON_UNESCAPED_UNICODE);
exit;