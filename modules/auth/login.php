<?php
// modules/auth/login.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
require_once __DIR__ . '/../captcha/verify.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../index.php?page=login');
    exit;
}

$login       = trim((string)($_POST['login'] ?? ''));
$password    = (string)($_POST['password'] ?? '');
$puzzleOrder = trim((string)($_POST['puzzle_order'] ?? ''));

$_SESSION['login_old'] = ['login' => $login];
$errors = [];

if (!csrfVerify()) {
    $errors[] = 'Ошибка безопасности (CSRF). Обновите страницу.';
}

if ($login === '' || $password === '') {
    $errors[] = 'Заполните логин и пароль.';
}

// Обязательная проверка пазл-капчи
if (!verifyCaptcha($puzzleOrder)) {
    $errors[] = 'Пазл проверки безопасности собран неверно или устарел.';
}

if (!empty($errors)) {
    $_SESSION['login_errors'] = $errors;
    session_write_close();
    header('Location: ../../index.php?page=login');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM users WHERE login = :login LIMIT 1');
$stmt->execute([':login' => $login]);
$userRow = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$userRow) {
    $_SESSION['login_errors']     = ["Аккаунта с логином «{$login}» не существует."];
    $_SESSION['no_account_login'] = $login;
    session_write_close();
    header('Location: ../../index.php?page=login');
    exit;
}

if (($userRow['is_blocked'] ?? 'нет') === 'да') {
    $_SESSION['login_errors']      = ['Ваш аккаунт заблокирован.'];
    $_SESSION['is_locked_account'] = true;
    session_write_close();
    header('Location: ../../index.php?page=login');
    exit;
}

$storedPass = (string)($userRow['password'] ?? '');
$passOk = password_verify($password, $storedPass) || ($password === $storedPass && $storedPass !== '');

if (!$passOk) {
    $attempts = (int)($userRow['failed_login_attempts'] ?? 0) + 1;
    $blockVal = $attempts >= 3 ? 'да' : 'нет';

    $upd = $pdo->prepare('UPDATE users SET failed_login_attempts = ?, is_blocked = ? WHERE id = ?');
    $upd->execute([$attempts, $blockVal, $userRow['id']]);

    if ($blockVal === 'да') {
        $_SESSION['login_errors']      = ['Неверный пароль. Аккаунт заблокирован после 3 неудачных попыток.'];
        $_SESSION['is_locked_account'] = true;
    } else {
        $left = 3 - $attempts;
        $_SESSION['login_errors'] = ["Неверный пароль. Осталось попыток: {$left}."];
    }

    session_write_close();
    header('Location: ../../index.php?page=login');
    exit;
}

$pdo->prepare("UPDATE users SET failed_login_attempts = 0, is_blocked = 'нет' WHERE id = ?")->execute([$userRow['id']]);
unset($_SESSION['login_old'], $_SESSION['login_errors'], $_SESSION['is_locked_account'], $_SESSION['no_account_login']);

$_SESSION['user_id'] = (int)$userRow['id'];
$_SESSION['user']    = [
    'id'         => (int)$userRow['id'],
    'login'      => $userRow['login'],
    'role'       => $userRow['role'],
    'first_name' => $userRow['first_name'] ?? '',
    'last_name'  => $userRow['last_name'] ?? '',
    'avatar'     => $userRow['avatar'] ?? ''
];

if (function_exists('logActivity')) {
    logActivity('Вход в систему', "Пользователь {$userRow['login']} вошел в систему");
}

session_write_close();

if (in_array($userRow['role'], ['admin', 'moderator'], true)) {
    header('Location: ../../index.php?page=dashboard');
} else {
    header('Location: ../../index.php?page=feed');
}
exit;