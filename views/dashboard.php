<?php
// views/dashboard.php
$user = currentUser();
?>
<h2 class="page-title">Рабочий стол</h2>
<p class="page-sub">Здравствуйте, <?= htmlspecialchars($user['first_name']) ?>! Ваша роль: <strong><?= htmlspecialchars($user['role']) ?></strong></p>

<div class="dashboard-blocks">

    <?php if (hasRole('admin', 'moderator')): ?>
    <a href="index.php?page=users" class="tile">
        ...
    </a>
<?php endif; ?>

    <?php if (hasRole('admin', 'moderator')): ?>
        <a href="index.php?page=db_tables" class="tile">
            <span class="tile__icon">🗄</span>
            <span class="tile__title">База данных</span>
            <span class="tile__desc">Полный доступ к таблицам: CRUD</span>
        </a>
    <?php endif; ?>

    <div class="tile tile--info">
        <span class="tile__icon">👤</span>
        <span class="tile__title">Ваш профиль</span>
        <span class="tile__desc">
            <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?><br>
            Логин: <strong><?= htmlspecialchars($user['login']) ?></strong><br>
            Роль: <strong><?= htmlspecialchars($user['role']) ?></strong>
        </span>
    </div>

    <?php if (hasRole('user')): ?>
    <div class="tile tile--info">
        <span class="tile__icon">ℹ️</span>
        <span class="tile__title">Ограниченный доступ</span>
        <span class="tile__desc">Панели управления недоступны для вашей роли.</span>
    </div>
<?php endif; ?>
</div>
<?php if (hasRole('admin', 'moderator')): 
    $pendingCount = $pdo->query('SELECT COUNT(*) FROM unblock_requests WHERE status = "новый"')->fetchColumn();
?>
    <a href="index.php?page=unblock_list" class="tile">
        <span class="tile__icon">🔓</span>
        <span class="tile__title">Заявки на разблокировку</span>
        <span class="tile__desc">
            Ожидают решения: <strong><?= $pendingCount ?></strong>
        </span>
    </a>
<?php endif; ?>