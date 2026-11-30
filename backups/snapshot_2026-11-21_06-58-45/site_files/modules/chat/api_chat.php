<?php
// modules/chat/api_chat.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Не авторизован']);
    exit;
}

$myId   = (int)currentUser()['id'];
$action = $_REQUEST['action'] ?? '';

if ($action === 'fetch') {
    $partnerId = (int)($_GET['partner_id'] ?? 0);
    if ($partnerId <= 0) {
        echo json_encode(['success' => true, 'messages' => []]);
        exit;
    }

    // Используем позиционные параметры ?, чтобы избежать ошибки PDO HY093
    $stmt = $pdo->prepare('
        SELECT * FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) 
           OR (sender_id = ? AND receiver_id = ?)
        ORDER BY id ASC LIMIT 100
    ');
    $stmt->execute([$myId, $partnerId, $partnerId, $myId]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Помечаем входящие как прочитанные
    $pdo->prepare('UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0')
        ->execute([$partnerId, $myId]);

    $formatted = array_map(fn($r) => [
        'id'      => (int)$r['id'],
        'is_mine' => ((int)$r['sender_id'] === $myId),
        'text'    => nl2br(htmlspecialchars((string)$r['message_text'])),
        'time'    => date('H:i', strtotime((string)$r['created_at']))
    ], $rows);

    echo json_encode(['success' => true, 'messages' => $formatted]);
    exit;
}

if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) {
        echo json_encode(['success' => false, 'error' => 'CSRF ошибка']);
        exit;
    }
    $receiverId = (int)($_POST['receiver_id'] ?? 0);
    $text       = trim((string)($_POST['text'] ?? ''));

    if ($receiverId > 0 && $text !== '') {
        $stmt = $pdo->prepare('INSERT INTO messages (sender_id, receiver_id, message_text, created_at) VALUES (?, ?, ?, NOW())');
        $stmt->execute([$myId, $receiverId, $text]);
        echo json_encode(['success' => true]);
        exit;
    }
}

echo json_encode(['success' => false]);