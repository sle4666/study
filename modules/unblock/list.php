<?php
// modules/unblock/list.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireModerator();

// Обработка действий (разблокировать или отклонить)
if (isset($_GET['action'], $_GET['id'])) {
    $reqId  = (int)$_GET['id'];
    $action = $_GET['action'];

    $stmt = $pdo->prepare('SELECT * FROM unblock_requests WHERE id = :id');
    $stmt->execute([':id' => $reqId]);
    $req = $stmt->fetch();

    if ($req) {
        if ($action === 'approve') {
            // Снимаем блокировку с пользователя
            $pdo->prepare('UPDATE users SET is_blocked = "нет", failed_login_attempts = 0 WHERE id = :uid')
                ->execute([':uid' => $req['user_id']]);

            $pdo->prepare('UPDATE unblock_requests SET status = "обработан", processed_at = NOW(), processed_by = :admin WHERE id = :id')
                ->execute([':admin' => $_SESSION['user_id'], ':id' => $reqId]);

            $_SESSION['flash_success'] = "Пользователь {$req['login']} успешно разблокирован!";
        } elseif ($action === 'reject') {
            $pdo->prepare('UPDATE unblock_requests SET status = "отклонён", processed_at = NOW(), processed_by = :admin WHERE id = :id')
                ->execute([':admin' => $_SESSION['user_id'], ':id' => $reqId]);

            $_SESSION['flash_error'] = "Заявка #{$reqId} отклонена.";
        }
    }
    header('Location: index.php?page=unblock_list');
    exit;
}

$requests = $pdo->query('
    SELECT r.*, u.is_blocked as current_blocked
    FROM unblock_requests r
    LEFT JOIN users u ON u.id = r.user_id
    ORDER BY r.id DESC
')->fetchAll();
?>
<div class="module-header">
    <h2>Заявки на разблокировку</h2>
    <a href="index.php?page=users" class="btn">Вернуться к списку пользователей</a>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата</th>
                <th>Логин</th>
                <th>Контакты</th>
                <th>Сообщение</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($requests)): ?>
                <tr><td colspan="7" style="text-align:center;">Заявок пока нет</td></tr>
            <?php endif; ?>
            <?php foreach ($requests as $r): ?>
                <tr>
                    <td>#<?= $r['id'] ?></td>
                    <td><?= htmlspecialchars($r['created_at']) ?></td>
                    <td><strong><?= htmlspecialchars($r['login']) ?></strong></td>
                    <td><?= htmlspecialchars($r['contact'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($r['message'] ?? '—') ?></td>
                    <td>
                        <span class="badge badge-<?= $r['status'] === 'обработан' ? 'active' : ($r['status'] === 'отклонён' ? 'blocked' : 'role') ?>">
                            <?= htmlspecialchars($r['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($r['status'] === 'новый'): ?>
                            <a href="index.php?page=unblock_list&action=approve&id=<?= $r['id'] ?>" class="btn btn-sm btn-primary">Разблокировать</a>
                            <a href="index.php?page=unblock_list&action=reject&id=<?= $r['id'] ?>" class="btn btn-sm btn-danger">Отклонить</a>
                        <?php else: ?>
                            <span style="color:var(--text-dim); font-size:12px;">Завершено</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>