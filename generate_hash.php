<?php
// generate_hash.php — временный файл, ПОТОМ УДАЛИТЬ!

// Список паролей, которые хочешь захешировать
$passwords = [
    'admin1'     => 'admin123',
    'admin2'     => 'admin123',
    'moderator1' => 'moder123',
    'user1'      => 'user123',
    'user2'      => 'user123',
    'blocked1'   => 'user123',
    'test_good'  => 'test123',
];

header('Content-Type: text/html; charset=utf-8');
echo '<pre style="background:#0f172a;color:#e2e8f0;padding:20px;font-size:14px;">';
echo "КОПИРУЙ SQL НИЖЕ В phpMyAdmin:\n\n";

foreach ($passwords as $login => $plain) {
    $hash = password_hash($plain, PASSWORD_BCRYPT);
    // Экранируем для SQL
    $safeHash = str_replace("'", "''", $hash);
    echo "UPDATE `users` SET `password` = '{$safeHash}' WHERE `login` = '{$login}';\n";
}

echo "\n\n--- Проверка (пароль → совпадает ли с хешем) ---\n";
foreach ($passwords as $login => $plain) {
    $hash = password_hash($plain, PASSWORD_BCRYPT);
    $ok = password_verify($plain, $hash) ? '✓' : '✗';
    echo "{$ok} {$login} / {$plain}\n";
}
echo '</pre>';