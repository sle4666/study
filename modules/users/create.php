<?php
// modules/users/create.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireAdmin();

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) {
        $errors[] = 'Ошибка проверки безопасности (CSRF). Обновите страницу.';
    } else {
        $login = trim($_POST['login'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $last  = trim($_POST['last_name'] ?? '');
        $first = trim($_POST['first_name'] ?? '');
        $mid   = trim($_POST['middle_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $role  = $_POST['role'] ?? 'user';

        // Валидация обязательных полей
        if ($login === '')  $errors[] = 'Поле "Логин" обязательно для заполнения.';
        if ($pass === '')   $errors[] = 'Поле "Пароль" обязательно для заполнения.';
        if (mb_strlen($pass) < 6) $errors[] = 'Пароль должен содержать не менее 6 символов.';
        if ($last === '')   $errors[] = 'Поле "Фамилия" обязательно для заполнения.';
        if ($first === '')  $errors[] = 'Поле "Имя" обязательно для заполнения.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Укажите корректный адрес электронной почты.';

        $old = compact('login', 'last', 'first', 'mid', 'phone', 'email', 'role');

        if (empty($errors)) {
            // Проверка по ТЗ: пользователь с таким логином уже существует
            $checkStmt = $pdo->prepare('SELECT id FROM users WHERE login = :login LIMIT 1');
            $checkStmt->execute([':login' => $login]);
            if ($checkStmt->fetch()) {
                $errors[] = "Пользователь с логином «{$login}» уже существует в системе.";
            }

            // Проверка уникальности email
            $checkEmail = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $checkEmail->execute([':email' => $email]);
            if ($checkEmail->fetch()) {
                $errors[] = "Пользователь с адресом «{$email}» уже зарегистрирован.";
            }

            if (empty($errors)) {
                // Хешируем пароль для прохождения проверки триггера (>= 60 символов)
                $hash = password_hash($pass, PASSWORD_BCRYPT);

                $stmt = $pdo->prepare(
                    'INSERT INTO users (login, password, last_name, first_name, middle_name, phone, email, role, is_blocked, failed_login_attempts)
                     VALUES (:login, :password, :last, :first, :mid, :phone, :email, :role, "нет", 0)'
                );
                try {
                    $stmt->execute([
                        ':login'    => $login,
                        ':password' => $hash,
                        ':last'     => $last,
                        ':first'    => $first,
                        ':mid'      => $mid !== '' ? $mid : null,
                        ':phone'    => $phone !== '' ? $phone : null,
                        ':email'    => $email,
                        ':role'     => $role,
                    ]);
                    $_SESSION['flash_success'] = "Пользователь «{$login}» успешно создан.";
                    header('Location: index.php?page=users');
                    exit;
                } catch (PDOException $e) {
                    $errors[] = 'Ошибка базы данных: ' . $e->getMessage();
                }
            }
        }
    }
}

require __DIR__ . '/../../views/users/form.php';