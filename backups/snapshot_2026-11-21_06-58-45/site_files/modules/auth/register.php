<?php
// modules/auth/register.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';

// Авторизованным пользователям регистрация не требуется
if (isLoggedIn()) {
    header('Location: index.php?page=dashboard');
    exit;
}

$errors = [];
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) {
        $errors[] = 'Неверный токен безопасности. Попробуйте еще раз.';
    } else {
        $login    = trim($_POST['login'] ?? '');
        $pass     = $_POST['password'] ?? '';
        $passConf = $_POST['password_confirm'] ?? '';
        $last     = trim($_POST['last_name'] ?? '');
        $first    = trim($_POST['first_name'] ?? '');
        $mid      = trim($_POST['middle_name'] ?? '');
        $phone    = trim($_POST['phone'] ?? '');
        $email    = strtolower(trim($_POST['email'] ?? ''));

        $old = compact('login', 'last', 'first', 'mid', 'phone', 'email');

        // Валидация полей
        if ($login === '') $errors[] = 'Логин обязателен для заполнения.';
        if ($last === '')  $errors[] = 'Фамилия обязательна для заполнения.';
        if ($first === '') $errors[] = 'Имя обязательно для заполнения.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный формат email.';
        if ($pass === '')  $errors[] = 'Пароль обязателен для заполнения.';
        if (mb_strlen($pass) < 6) $errors[] = 'Пароль должен содержать минимум 6 символов.';
        if ($pass !== $passConf) $errors[] = 'Введённые пароли не совпадают.';

        // Проверка наличия логина в БД
        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE login = :login LIMIT 1');
            $stmt->execute([':login' => $login]);
            if ($stmt->fetch()) {
                $errors[] = "Пользователь с логином «{$login}» уже существует.";
            }

            // Проверка email
            $stmtEmail = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $stmtEmail->execute([':email' => $email]);
            if ($stmtEmail->fetch()) {
                $errors[] = "Пользователь с почтой «{$email}» уже зарегистрирован.";
            }
        }

        if (empty($errors)) {
            $hash = password_hash($pass, PASSWORD_BCRYPT);

            $insert = $pdo->prepare('
                INSERT INTO users (login, password, last_name, first_name, middle_name, phone, email, role, is_blocked, failed_login_attempts)
                VALUES (:login, :password, :last, :first, :mid, :phone, :email, "user", "нет", 0)
            ');

            try {
                $insert->execute([
                    ':login'    => $login,
                    ':password' => $hash,
                    ':last'     => $last,
                    ':first'    => $first,
                    ':mid'      => $mid !== '' ? $mid : null,
                    ':phone'    => $phone !== '' ? $phone : null,
                    ':email'    => $email
                ]);

                $newUserId = (int)$pdo->lastInsertId();

                // Автоматический вход после успешной регистрации
                $_SESSION['user_id'] = $newUserId;
                $_SESSION['user'] = [
                    'id'         => $newUserId,
                    'login'      => $login,
                    'first_name' => $first,
                    'last_name'  => $last,
                    'role'       => 'user'
                ];

                $_SESSION['flash_success'] = 'Вы успешно зарегистрировались и вошли в систему!';
                header('Location: index.php?page=dashboard');
                exit;
            } catch (PDOException $e) {
                $errors[] = 'Ошибка регистрации: ' . $e->getMessage();
            }
        }
    }
}

// Отображаем шаблон страницы регистрации
require __DIR__ . '/../../views/register.php';