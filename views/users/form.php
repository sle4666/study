<?php
// views/users/form.php

// Инициализируем переменные, которых может не быть в create.php
$user   = $user   ?? [];
$old    = $old    ?? [];
$errors = $errors ?? [];

$isEdit = !empty($user['id']);
$action = $isEdit
    ? "index.php?page=user_edit&id={$user['id']}"
    : 'index.php?page=user_create';
$title  = $isEdit ? 'Редактировать пользователя' : 'Добавить пользователя';

// Безопасный хелпер: null → '', защита от deprecation в PHP 8.1+
$v = static function (string $key, string $default = '') use ($old): string {
    $val = $old[$key] ?? $default;
    return htmlspecialchars((string)($val ?? $default), ENT_QUOTES, 'UTF-8');
};
?>
<div class="form-card">
    <h2><?= $title ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $action ?>">
        <?= csrfField() ?>

        <?php if (!$isEdit): ?>
            <div class="field">
                <label>Логин *</label>
                <input type="text" name="login" required value="<?= $v('login') ?>">
            </div>
        <?php else: ?>
            <div class="field">
                <label>Логин</label>
                <input type="text" value="<?= $v('login') ?>" disabled>
            </div>
        <?php endif; ?>

        <div class="field">
            <label>Пароль <?= $isEdit ? '(оставьте пустым, чтобы не менять)' : '*' ?></label>
            <input type="password" name="password" <?= $isEdit ? '' : 'required' ?>>
        </div>

        <div class="field">
            <label>Фамилия *</label>
            <input type="text" name="last_name" required value="<?= $v('last_name') ?>">
        </div>

        <div class="field">
            <label>Имя *</label>
            <input type="text" name="first_name" required value="<?= $v('first_name') ?>">
        </div>

        <div class="field">
            <label>Отчество</label>
            <input type="text" name="middle_name" value="<?= $v('middle_name') ?>">
        </div>

        <div class="field">
            <label>Телефон</label>
            <input type="text" name="phone" value="<?= $v('phone') ?>">
        </div>

        <div class="field">
            <label>Email *</label>
            <input type="email" name="email" required value="<?= $v('email') ?>">
        </div>

        <div class="field">
            <label>Роль</label>
            <select name="role">
                <?php foreach (['user'=>'Пользователь','moderator'=>'Модератор','admin'=>'Администратор'] as $k=>$lbl): ?>
                    <option value="<?= $k ?>" <?= ($old['role'] ?? 'user') === $k ? 'selected' : '' ?>>
                        <?= $lbl ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <?php if ($isEdit): ?>
            <div class="field">
                <label>Статус</label>
                <select name="is_blocked">
                    <option value="нет" <?= ($old['is_blocked'] ?? 'нет') === 'нет' ? 'selected' : '' ?>>Активен</option>
                    <option value="да"  <?= ($old['is_blocked'] ?? '')   === 'да'  ? 'selected' : '' ?>>Заблокирован</option>
                </select>
            </div>
        <?php endif; ?>

        <div class="form-actions">
            <a href="index.php?page=users" class="btn">Отмена</a>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </div>
    </form>
</div>
