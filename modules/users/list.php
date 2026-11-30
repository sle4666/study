<?php
require_once __DIR__ . '/../../core/bootstrap.php';
requireAdmin();

$users = $pdo->query(
    'SELECT id, login, last_name, first_name, middle_name, email, phone, role, is_blocked, registration_date
     FROM users ORDER BY id ASC'
)->fetchAll();
?>
<div class="module-header">
    <h2>Пользователи</h2>
    <a href="index.php?page=user_create" class="btn btn-primary">+ Создать</a>
    <a href="index.php?page=profile&id=<?= (int)$u['id'] ?>" class="btn btn-sm" title="Открыть профиль">
    👁️ Профиль
</a>
</div>

<div class="users-grid">
<?php foreach ($users as $u): ?>
    <div class="user-card">
        <div class="user-card__header">
            <span class="user-card__name">
                <?= htmlspecialchars($u['last_name'] . ' ' . $u['first_name']) ?>
            </span>
            <span class="badge badge-<?= $u['is_blocked'] === 'да' ? 'blocked' : 'active' ?>">
                <?= $u['is_blocked'] === 'да' ? 'Заблокирован' : 'Активен' ?>
            </span>
        </div>
        <div class="user-card__body">
            <p><strong>Логин:</strong> <?= htmlspecialchars($u['login']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($u['email']) ?></p>
            <p><strong>Телефон:</strong> <?= htmlspecialchars($u['phone'] ?? '—') ?></p>
            <p><strong>Роль:</strong> <?= htmlspecialchars($u['role']) ?></p>
            <p><strong>Регистрация:</strong> <?= htmlspecialchars($u['registration_date']) ?></p>
        </div>
        <div class="user-card__actions">
            <a href="index.php?page=user_edit&id=<?= $u['id'] ?>" class="btn btn-sm">✏️ Изменить</a>
            <a href="modules/users/delete.php?id=<?= $u['id'] ?>"
               class="btn btn-sm btn-danger"
               onclick="return confirm('Удалить пользователя?')">🗑 Удалить</a>
        </div>
    </div>
<?php endforeach; ?>
</div>