<?php
// modules/logs/list.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireModerator();

$logs = $pdo->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 50')->fetchAll();
?>
<div class="module-header">
    <div>
        <h2 class="page-title">🛡️ Журнал аудита системы</h2>
        <p class="page-sub">История действий пользователей, авторизаций и изменений (последние 50 записей)</p>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Дата / Время</th>
                <th>Пользователь</th>
                <th>Действие</th>
                <th>Детали</th>
                <th>IP-адрес</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($logs)): ?>
                <tr><td colspan="6" style="text-align:center;">Записей аудита пока нет</td></tr>
            <?php endif; ?>
            <?php foreach ($logs as $l): ?>
                <tr>
                    <td>#<?= $l['id'] ?></td>
                    <td><?= htmlspecialchars($l['created_at']) ?></td>
                    <td><strong><?= htmlspecialchars($l['username']) ?></strong></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($l['action']) ?></span></td>
                    <td style="white-space: normal; max-width: 350px;"><?= htmlspecialchars($l['details'] ?? '—') ?></td>
                    <td><code><?= htmlspecialchars($l['ip_address']) ?></code></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>