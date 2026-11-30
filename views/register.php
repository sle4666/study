<?php
// views/register.php
$errors = $errors ?? [];
$old    = $old ?? [];
?>
<div class="form-card" style="max-width: 520px;">
    <h2>Регистрация нового пользователя</h2>
    <p class="page-sub">Заполните поля аккаунта для получения доступа</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <strong>⛔ Исправьте ошибки:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register">
        <?= csrfField() ?>

        <div class="field">
            <label>Логин *</label>
            <input type="text" name="login" required value="<?= htmlspecialchars($old['login'] ?? '') ?>" placeholder="Придумайте логин">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="field">
                <label>Фамилия *</label>
                <input type="text" name="last_name" required value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" placeholder="Иванов">
            </div>
            <div class="field">
                <label>Имя *</label>
                <input type="text" name="first_name" required value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" placeholder="Иван">
            </div>
        </div>

        <div class="field">
            <label>Отчество (при наличии)</label>
            <input type="text" name="middle_name" value="<?= htmlspecialchars($old['middle_name'] ?? '') ?>" placeholder="Иванович">
        </div>

        <div class="field">
            <label>Email *</label>
            <input type="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="example@mail.ru">
        </div>

        <div class="field">
            <label>Телефон</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" placeholder="+7 (999) 000-00-00">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="field">
                <label>Пароль *</label>
                <input type="password" name="password" required placeholder="Минимум 6 знаков">
            </div>
            <div class="field">
                <label>Повтор пароля *</label>
                <input type="password" name="password_confirm" required placeholder="Повторите пароль">
            </div>
        </div>

        <div class="form-actions" style="justify-content: space-between; align-items: center; margin-top: 20px;">
            <a href="index.php?page=login" style="font-size: 13px;">Уже есть аккаунт? Войти</a>
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </div>
    </form>
</div>