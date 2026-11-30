<?php
// modules/notices/manage.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireModerator();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $msg   = trim($_POST['message'] ?? '');
        $type  = $_POST['type'] ?? 'info';

        if ($title !== '' && $msg !== '') {
            $stmt = $pdo->prepare('INSERT INTO notices (title, message, type, is_active, author_id) VALUES (:t, :m, :type, 1, :aid)');
            $stmt->execute([':t' => $title, ':m' => $msg, ':type' => $type, ':aid' => $_SESSION['user_id']]);
            logActivity('Создание объявления', "Создано объявление: {$title}");
            $_SESSION['flash_success'] = 'Объявление опубликовано!';
        }
    } elseif ($action === 'delete') {
        $nid = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM notices WHERE id = :id')->execute([':id' => $nid]);
        $_SESSION['flash_success'] = 'Объявление удалено.';
    }
    header('Location: index.php?page=notices');
    exit;
}

$notices = $pdo->query('SELECT n.*, u.login as author FROM notices n LEFT JOIN users u ON u.id = n.author_id ORDER BY n.id DESC')->fetchAll();
?>
<div class="module-header">
    <h2 class="page-title">📢 Управление объявлениями</h2>
</div>

<div class="form-card" style="margin-bottom: 24px;">
    <h3>Опубликовать новое объявление</h3>
    <form method="POST" action="index.php?page=notices">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="create">
        <div class="field">
            <label>Заголовок *</label>
            <input type="text" name="title" required placeholder="Например: Технические работы в 22:00">
        </div>
        <div class="field">
            <label>Текст сообщения *</label>
            <textarea name="message" rows="3" required placeholder="Подробный текст для всех пользователей..."></textarea>
        </div>
        <div class="field">
            <label>Тип важности</label>
            <select name="type">
                <option value="info">ℹ️ Информационное (синий)</option>
                <option value="warning">⚠️ Предупреждение (жёлтый)</option>
                <option value="danger">⛔ Срочное / Критическое (красный)</option>
            </select>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Опубликовать</button>
        </div>
    </form>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Заголовок</th>
                <th>Тип</th>
                <th>Автор</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notices as $n): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($n['title']) ?></strong></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($n['type']) ?></span></td>
                    <td><?= htmlspecialchars($n['author'] ?? 'Администратор') ?></td>
                    <td><?= htmlspecialchars($n['created_at']) ?></td>
                    <td>
                        <form method="POST" action="index.php?page=notices" onsubmit="return confirm('Удалить объявление?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $n['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">🗑 Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>