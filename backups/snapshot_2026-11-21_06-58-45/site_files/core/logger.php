<?php
// core/logger.php
declare(strict_types=1);

function logActivity(string $action, ?string $details = null): void {
    global $pdo;
    if (!$pdo) return;

    $user = currentUser();
    $userId = !empty($user['id']) ? (int)$user['id'] : null;
    $username = !empty($user['login']) ? $user['login'] : 'Гость';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    try {
        $stmt = $pdo->prepare('
            INSERT INTO activity_logs (user_id, username, action, details, ip_address, created_at)
            VALUES (:uid, :uname, :action, :details, :ip, NOW())
        ');
        $stmt->execute([
            ':uid'     => $userId,
            ':uname'   => $username,
            ':action'  => $action,
            ':details' => $details,
            ':ip'      => $ip
        ]);
    } catch (PDOException $e) {
        // Логгер не должен ронять приложение при ошибке
        error_log('Audit log error: ' . $e->getMessage());
    }
}