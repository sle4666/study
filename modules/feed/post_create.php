<?php
// modules/feed/post_create.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
    $_SESSION['flash_error'] = 'Ошибка отправки формы.';
    header('Location: ../../index.php?page=feed');
    exit;
}

$user = currentUser();
$content = trim($_POST['content'] ?? '');

if ($content === '') {
    $_SESSION['flash_error'] = 'Текст записи не может быть пустым.';
    header('Location: ../../index.php?page=feed');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO feed_posts (user_id, content, created_at) VALUES (:uid, :content, NOW())');
$stmt->execute([
    ':uid'     => $user['id'],
    ':content' => $content
]);

if (function_exists('logActivity')) {
    logActivity('Новый пост в ленте', "Пользователь {$user['login']} опубликовал запись");
}

$_SESSION['flash_success'] = 'Запись опубликована в ленте!';
header('Location: ../../index.php?page=feed');
exit;