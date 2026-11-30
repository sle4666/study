<?php
// views/friends.php
require_once __DIR__ . '/../core/bootstrap.php';
requireLogin();
$myId = (int)currentUser()['id'];

$reqStmt = $pdo->prepare("SELECT u.id, u.login, u.first_name, u.last_name FROM friends f JOIN users u ON f.user_id = u.id WHERE f.friend_id = ? AND f.status = 'pending'");
$reqStmt->execute([$myId]);
$incoming = $reqStmt->fetchAll();

$frStmt = $pdo->prepare("
    SELECT u.id, u.login, u.first_name, u.last_name
    FROM friends f
    JOIN users u ON (CASE WHEN f.user_id = ? THEN f.friend_id ELSE f.user_id END) = u.id
    WHERE (f.user_id = ? OR f.friend_id = ?) AND f.status = 'accepted'
");
$frStmt->execute([$myId, $myId, $myId]);
$myFriends = $frStmt->fetchAll();

$allStmt = $pdo->prepare("SELECT id, login, first_name, last_name FROM users WHERE id != ?");
$allStmt->execute([$myId]);
$others = $allStmt->fetchAll();
?>
<div class="module-header" style="margin-bottom: 20px;">
    <h2 class="page-title">👥 Друзья и участники</h2>
</div>

<?php if (!empty($incoming)): ?>
    <h3 style="color: var(--accent); font-size: 15px; margin-bottom: 10px;">🔔 Входящие заявки (<?= count($incoming) ?>)</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; margin-bottom: 24px;">
        <?php foreach ($incoming as $r): $name = trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')) ?: $r['login']; ?>
            <div class="tile" style="padding: 14px; background: var(--bg-elevated); border: 1px solid var(--accent); border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                <a href="index.php?page=profile&id=<?= (int)$r['id'] ?>" style="font-weight: 700; color: var(--text-strong); text-decoration: none;"><?= htmlspecialchars($name) ?></a>
                <form action="modules/friends/action.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="target_id" value="<?= (int)$r['id'] ?>">
                    <button type="submit" name="act" value="accept" class="btn btn-sm btn-primary">Принять</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h3 style="font-size: 15px; margin-bottom: 10px;">Мои друзья (<?= count($myFriends) ?>)</h3>
<?php if (empty($myFriends)): ?>
    <div class="tile" style="padding: 20px; text-align: center; color: var(--text-dim); margin-bottom: 24px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 10px;">
        Список друзей пока пуст.
    </div>
<?php else: ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; margin-bottom: 24px;">
        <?php foreach ($myFriends as $f): $name = trim(($f['first_name'] ?? '') . ' ' . ($f['last_name'] ?? '')) ?: $f['login']; ?>
            <div class="tile" style="padding: 14px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                <a href="index.php?page=profile&id=<?= (int)$f['id'] ?>" style="font-weight: 700; color: var(--text-strong); text-decoration: none;"><?= htmlspecialchars($name) ?></a>
                <a href="index.php?page=messenger&user_id=<?= (int)$f['id'] ?>" class="btn btn-sm btn-primary">💬 Написать</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<h3 style="font-size: 15px; margin-bottom: 10px;">Все участники портала</h3>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px;">
    <?php foreach ($others as $u): $name = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: $u['login']; ?>
        <div class="tile" style="padding: 14px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
            <a href="index.php?page=profile&id=<?= (int)$u['id'] ?>" style="font-weight: 700; color: var(--text-strong); text-decoration: none;"><?= htmlspecialchars($name) ?></a>
            <div style="display: flex; gap: 6px;">
                <a href="index.php?page=messenger&user_id=<?= (int)$u['id'] ?>" class="btn btn-sm" title="Написать сообщение">💬</a>
                <form action="modules/friends/action.php" method="POST" style="margin:0;">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <input type="hidden" name="target_id" value="<?= (int)$u['id'] ?>">
                    <button type="submit" name="act" value="add" class="btn btn-sm btn-primary">+ Друг</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
</div>
