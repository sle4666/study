<?php
// modules/unblock/request.php
require_once __DIR__ . '/../../core/bootstrap.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) {
        $errors[] = 'Неверный токен безопасности.';
    } else {
        $login   = trim($_POST['login'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($login === '')   $errors[] = 'Укажите ваш логин.';
        if ($contact === '') $errors[] = 'Укажите контакты для связи.';

        if (empty($errors)) {
            $stmt = $pdo->prepare('SELECT id, is_blocked FROM users WHERE login = :login');
            $stmt->execute([':login' => $login]);
            $u = $stmt->fetch();

            if (!$u) {
                $errors[] = 'Пользователь с таким логином не найден.';
            } elseif ($u['is_blocked'] !== 'да') {
                $errors[] = 'Указанная учётная запись не заблокирована.';
            } else {
                $ins = $pdo->prepare('
                    INSERT INTO unblock_requests (user_id, login, contact, message, status)
                    VALUES (:uid, :login, :contact, :msg, "новый")
                ');
                $ins->execute([
                    ':uid'     => $u['id'],
                    ':login'   => $login,
                    ':contact' => $contact,
                    ':msg'     => $message
                ]);
                $success = true;
            }
        }
    }
}
?>
<div class="form-card">
    <h2>Запрос на разблокировку аккаунта</h2>
    <p class="page-sub">Заполните форму, и администратор проверит вашу заявку</p>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <strong>✅ Заявка отправлена!</strong>
            Администратор рассмотрит обращение в ближайшее время.
        </div>
        <p style="text-align: center;"><a href="index.php?page=login" class="btn btn-primary">Вернуться ко входу</a></p>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=unblock_request">
            <?= csrfField() ?>
            <div class="field">
                <label>Ваш логин *</label>
                <input type="text" name="login" required placeholder="Логин заблокированного аккаунта">
            </div>
            <div class="field">
                <label>Контакт для связи (Email / Телефон / Telegram) *</label>
                <input type="text" name="contact" required placeholder="Например: user@mail.ru">
            </div>
            <div class="field">
                <label>Пояснение / Причина</label>
                <textarea name="message" rows="3" placeholder="Опишите ситуацию..."></textarea>
            </div>
            <div class="form-actions">
                <a href="index.php?page=login" class="btn">Назад</a>
                <button type="submit" class="btn btn-primary">Отправить заявку</button>
            </div>
        </form>
    <?php endif; ?>
</div>