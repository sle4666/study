<?php
// modules/users/profile_update.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
    $_SESSION['flash_error'] = 'Ошибка проверки безопасности (CSRF).';
    header('Location: ../../index.php?page=profile');
    exit;
}

$user   = currentUser();
$userId = (int)$user['id'];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $userId]);
$currentUserDb = $stmt->fetch() ?: $user;

$firstName  = trim((string)($_POST['first_name'] ?? ''));
$lastName   = trim((string)($_POST['last_name'] ?? ''));
$patronymic = trim((string)($_POST['patronymic'] ?? ''));
$bio        = trim((string)($_POST['bio'] ?? ''));
$avatarPath = $currentUserDb['avatar'] ?? null;

if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION));

    if (in_array($ext, $allowedExts, true) && $_FILES['avatar_file']['size'] <= 5 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/../../uploads/avatars/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $ext;
        if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $uploadDir . $newFileName)) {
            if (!empty($avatarPath)) {
                $oldFile = __DIR__ . '/../../' . ltrim($avatarPath, '/');
                if (file_exists($oldFile)) @unlink($oldFile);
            }
            $avatarPath = 'uploads/avatars/' . $newFileName;
        }
    }
}

try {
    $stmt = $pdo->prepare('
        UPDATE users 
        SET first_name = :first_name,
            last_name = :last_name,
            patronymic = :patronymic,
            bio = :bio,
            avatar = :avatar
        WHERE id = :id
    ');
    $stmt->execute([
        ':first_name' => $firstName,
        ':last_name'  => $lastName,
        ':patronymic' => $patronymic,
        ':bio'        => $bio,
        ':avatar'     => $avatarPath,
        ':id'         => $userId
    ]);

    $_SESSION['user']['first_name'] = $firstName;
    $_SESSION['user']['last_name']  = $lastName;
    $_SESSION['user']['avatar']     = $avatarPath;
    $_SESSION['flash_success'] = 'Профиль и аватар успешно обновлены!';
} catch (PDOException $e) {
    $_SESSION['flash_error'] = 'Ошибка БД: ' . $e->getMessage();
}

header('Location: ../../index.php?page=profile');
exit;
