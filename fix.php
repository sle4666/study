<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/core/bootstrap.php';
// ... остальной код
// fix.php — ВРЕМЕННЫЙ файл, удалить после использования!
require_once __DIR__ . '/core/bootstrap.php';

header('Content-Type: text/html; charset=utf-8');
echo '<pre style="background:#0f172a;color:#e2e8f0;padding:20px;font-family:monospace;font-size:14px;">';

$newPassword = 'admin123';   // ← этот пароль будет у ВСЕХ

// 1. Генерируем настоящий bcrypt-хеш
$hash = password_hash($newPassword, PASSWORD_BCRYPT);
echo "🔐 Новый хеш для пароля '{$newPassword}':\n";
echo $hash . "\n";
echo "Длина: " . strlen($hash) . " символов\n\n";

// 2. Обновляем ВСЕ строки в таблице users
try {
    $stmt = $pdo->prepare('
        UPDATE users 
        SET password = :hash, 
            is_blocked = "нет", 
            failed_login_attempts = 0
    ');
    $stmt->execute([':hash' => $hash]);
    echo "✅ Обновлено строк: " . $stmt->rowCount() . "\n\n";
} catch (PDOException $e) {
    echo "❌ Ошибка обновления: " . $e->getMessage() . "\n";
    exit;
}

// 3. Проверяем, что хеш записался и работает
echo "📋 Проверка по пользователям:\n";
echo str_repeat('-', 70) . "\n";
printf("%-15s %-10s %-10s %-15s\n", 'Логин', 'Длина', 'Блокир.', 'Пароль совпал?');
echo str_repeat('-', 70) . "\n";

$check = $pdo->query('SELECT login, password, is_blocked FROM users ORDER BY id');
foreach ($check->fetchAll() as $u) {
    $len = strlen($u['password']);
    $ok  = password_verify($newPassword, $u['password']) ? '✅ ДА' : '❌ НЕТ';
    printf("%-15s %-10d %-10s %-15s\n",
        $u['login'],
        $len,
        $u['is_blocked'],
        $ok
    );
}
echo str_repeat('-', 70) . "\n";

echo "\n🎉 Готово! Теперь войди на http://localhost:3000/index.php?page=login\n";
echo "Пароль для всех: {$newPassword}\n";
echo "\n⚠️  НЕ ЗАБУДЬ УДАЛИТЬ ЭТОТ ФАЙЛ (fix.php)!\n";

echo '</pre>';