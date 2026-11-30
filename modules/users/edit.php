<?php
require_once __DIR__ . '/../../core/bootstrap.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    exit('Пользователь не найден');
}

$errors = [];
$old    = $user;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last  = trim($_POST['last_name'] ?? '');
    $first = trim($_POST['first_name'] ?? '');
    $mid   = trim($_POST['middle_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $role  = $_POST['role'] ?? $user['role'];
    $blocked = $_POST['is_blocked'] ?? $user['is_blocked'];

    if ($last === '')  $errors[] = 'Фамилия обязательна.';
    if ($first === '') $errors[] = 'Имя обязательно.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Некорректный email.';

    $old = array_merge($user, compact('last', 'first', 'mid', 'phone', 'email', 'role', 'blocked'));

    if (!$errors) {
        // Триггер БД сам поднимет ошибку, если заблокированный назначен admin
        $sql = 'UPDATE users SET last_name=:last, first_name=:first, middle_name=:mid,
                phone=:phone, email=:email, role=:role, is_blocked=:blocked';
        $params = [
            ':last' => $last, ':first' => $first, ':mid' => $mid ?: null,
            ':phone' => $phone ?: null, ':email' => $email,
            ':role' => $role, ':blocked' => $blocked, ':id' => $id,
        ];

        // Смена пароля — опционально
        if (!empty($_POST['password'])) {
            $sql .= ', password = :password';
            $params[':password'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }
        $sql .= ' WHERE id = :id';

        try {
            $pdo->prepare($sql)->execute($params);
            header('Location: index.php?page=users');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка БД: ' . $e->getMessage();
        }
    }
}
require __DIR__ . '/../../views/users/form.php';