<?php
// views/profile.php
require_once __DIR__ . '/../core/bootstrap.php';
requireLogin();

$currentUser = currentUser();
$currentUserId = (int)$currentUser['id'];

$profileId = isset($_GET['id']) ? (int)$_GET['id'] : $currentUserId;
if ($profileId <= 0) $profileId = $currentUserId;

$isOwner = ($profileId === $currentUserId);

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $profileId]);
$profile = $stmt->fetch();

if (!$profile) {
    echo '<div class="alert alert-error">Пользователь не найден.</div>';
    return;
}

$postsStmt = $pdo->prepare('
    SELECT fp.*, 
           (SELECT COUNT(*) FROM feed_comments fc WHERE fc.post_id = fp.id) AS comments_count,
           (SELECT COUNT(*) FROM feed_likes fl WHERE fl.post_id = fp.id AND fl.user_id = :current_uid) AS is_liked
    FROM feed_posts fp 
    WHERE fp.user_id = :profile_id 
    ORDER BY fp.id DESC
');
$postsStmt->execute([':current_uid' => $currentUserId, ':profile_id' => $profileId]);
$userPosts = $postsStmt->fetchAll();

$userFullName = trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''));
if ($userFullName === '') $userFullName = $profile['login'];

$avatarPath = !empty($profile['avatar']) && file_exists(__DIR__ . '/../' . ltrim($profile['avatar'], '/'))
    ? htmlspecialchars($profile['avatar'])
    : null;
?>

<div class="module-header" style="margin-bottom: 24px;">
    <h2 class="page-title">
        <?= $isOwner ? '👤 Мой аккаунт' : '👤 Профиль пользователя ' . htmlspecialchars($userFullName) ?>
    </h2>
    <p class="page-sub" style="margin-bottom: 0;">
        <?= $isOwner ? 'Персональная страница, настройки аккаунта и стена' : 'Просмотр информации и стены пользователя @' . htmlspecialchars($profile['login']) ?>
    </p>
</div>

<div style="display: grid; grid-template-columns: 320px 1fr; gap: 24px; align-items: start;">

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="tile" style="padding: 24px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px; text-align: center;">
            <div style="position: relative; width: 130px; height: 130px; margin: 0 auto 16px; border-radius: 50%; overflow: hidden; border: 3px solid var(--accent); background: #030805; display: flex; align-items: center; justify-content: center;">
                <?php if ($avatarPath): ?>
                    <img src="<?= $avatarPath ?>?v=<?= time() ?>" alt="Аватар" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <span style="font-size: 60px;">👾</span>
                <?php endif; ?>
            </div>

            <h3 style="font-size: 18px; margin-bottom: 4px; color: var(--text-strong);"><?= htmlspecialchars($userFullName) ?></h3>
            <div style="color: var(--text-dim); font-size: 13px; margin-bottom: 12px;">@<?= htmlspecialchars($profile['login']) ?></div>
            
            <div style="display: flex; justify-content: center; gap: 6px; margin-bottom: 14px;">
                <span class="badge badge-role"><?= htmlspecialchars($profile['role']) ?></span>
            </div>

            <?php if (!$isOwner): ?>
                <div style="display: flex; gap: 8px; justify-content: center; margin-bottom: 14px;">
                    <a href="index.php?page=messenger&user_id=<?= $profileId ?>" class="btn btn-sm btn-primary">💬 Написать</a>
                    <form action="modules/friends/action.php" method="POST" style="margin: 0;">
                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                        <input type="hidden" name="target_id" value="<?= $profileId ?>">
                        <button type="submit" name="act" value="add" class="btn btn-sm">+ В друзья</button>
                    </form>
                </div>
            <?php endif; ?>

            <div style="background: var(--bg-hover-2); border: 1px solid var(--border-soft); border-radius: 8px; padding: 10px 14px; font-size: 13px; color: var(--text-muted); font-style: italic; min-height: 42px;">
                <?= !empty($profile['bio']) ? nl2br(htmlspecialchars($profile['bio'])) : '«Статус не указан»' ?>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 16px; border-top: 1px solid var(--border-soft); padding-top: 14px; font-size: 12px; color: var(--text-dim);">
                <div>Постов:<br><strong style="color: var(--text-strong); font-size: 15px;"><?= count($userPosts) ?></strong></div>
                <div>ID:<br><strong style="color: var(--text-strong); font-size: 15px;">#<?= $profileId ?></strong></div>
            </div>
        </div>

        <?php if ($isOwner): ?>
            <div class="form-card" style="max-width: 100%; margin: 0; padding: 20px;">
                <h3 style="font-size: 15px; color: var(--text-strong); margin-bottom: 16px; border-bottom: 1px solid var(--border-soft); padding-bottom: 8px;">
                    ⚙️ Редактирование профиля
                </h3>

                <form action="modules/users/profile_update.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

                    <div class="field" style="margin-bottom: 12px;">
                        <label for="avatar_file">Сменить аватар:</label>
                        <input type="file" id="avatar_file" name="avatar_file" accept="image/*" style="font-size: 12px; padding: 6px; background: var(--bg-input); border: 1px solid var(--border); border-radius: 6px; width: 100%; color: var(--text);">
                    </div>

                    <div class="field" style="margin-bottom: 12px;">
                        <label for="bio">Статус / О себе:</label>
                        <textarea id="bio" name="bio" rows="2" placeholder="Пара слов о себе..."><?= htmlspecialchars($profile['bio'] ?? '') ?></textarea>
                    </div>

                    <div class="field" style="margin-bottom: 10px;">
                        <label for="first_name">Имя:</label>
                        <input type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($profile['first_name'] ?? '') ?>">
                    </div>

                    <div class="field" style="margin-bottom: 10px;">
                        <label for="last_name">Фамилия:</label>
                        <input type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($profile['last_name'] ?? '') ?>">
                    </div>

                    <div class="field" style="margin-bottom: 16px;">
                        <label for="patronymic">Отчество:</label>
                        <input type="text" id="patronymic" name="patronymic" value="<?= htmlspecialchars($profile['patronymic'] ?? '') ?>">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Сохранить изменения</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div style="display: flex; flex-direction: column; gap: 18px;">
        <?php if ($isOwner): ?>
            <div class="form-card" style="max-width: 100%; margin: 0; padding: 20px;">
                <form action="modules/feed/post_create.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                    <div class="field" style="margin-bottom: 12px;">
                        <label for="wallPostContent" style="font-size: 14px; font-weight: 600; color: var(--text-strong);">Опубликовать запись на стене:</label>
                        <textarea id="wallPostContent" name="content" rows="3" placeholder="Что у вас нового?..." required></textarea>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn btn-primary">Опубликовать на стене</button>
                    </div>
                </form>
            </div>
        <?php endif; ?>

        <h3 style="font-size: 16px; color: var(--text-strong); margin: 6px 0 -6px;">
            📝 Записи на стене (<?= count($userPosts) ?>)
        </h3>

        <?php if (empty($userPosts)): ?>
            <div class="tile" style="text-align: center; padding: 40px; color: var(--text-dim); background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px;">
                На стене пока нет записей.
            </div>
        <?php endif; ?>

        <?php foreach ($userPosts as $post): ?>
            <article class="tile" style="padding: 20px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px;">
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <?php if ($avatarPath): ?>
                        <img src="<?= $avatarPath ?>" alt="" style="width: 28px; height: 28px; border-radius: 50%; object-fit: cover;">
                    <?php else: ?>
                        <span style="font-size: 20px;">👤</span>
                    <?php endif; ?>
                    <div>
                        <strong style="color: var(--text-strong); font-size: 14px;"><?= htmlspecialchars($userFullName) ?></strong>
                        <small style="color: var(--text-dim); display: block; font-size: 11px;"><?= htmlspecialchars($post['created_at']) ?></small>
                    </div>
                </div>

                <p style="color: var(--text); line-height: 1.6; font-size: 14px; white-space: pre-wrap; margin-bottom: 14px;"><?= htmlspecialchars($post['content']) ?></p>

                <div style="display: flex; align-items: center; gap: 14px; border-top: 1px solid var(--border-soft); padding-top: 10px;">
                    <span style="font-size: 13px; color: <?= $post['is_liked'] ? '#ef4444' : 'var(--text-muted)' ?>;">
                        <?= $post['is_liked'] ? '❤️' : '🤍' ?> <?= (int)$post['likes_count'] ?>
                    </span>
                    <span style="font-size: 13px; color: var(--text-muted);">
                        💬 <?= (int)$post['comments_count'] ?>
                    </span>
                    <a href="index.php?page=feed#post-<?= (int)$post['id'] ?>" class="btn btn-sm" style="margin-left: auto; font-size: 11px;">К обсуждению →</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

</div>
