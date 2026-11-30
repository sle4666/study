<?php
// views/layout/home.php
$ad1Path = 'assets/img/ads/banner1.jpg';
$ad2Path = 'assets/img/ads/banner2.jpg';

$hasAd1 = file_exists(__DIR__ . '/../../' . $ad1Path);
$hasAd2 = file_exists(__DIR__ . '/../../' . $ad2Path);
?>

<div style="display: grid; grid-template-columns: 1fr 210px; gap: 24px; align-items: start;">

    <div>
        <div style="text-align: center; padding: 30px 0 24px;">
            <h1 style="font-size: 30px; font-weight: 800; color: var(--text-strong); margin-bottom: 12px; line-height: 1.2;">
                Управление пользователями & <span style="color: var(--accent);">Панель БД</span>
            </h1>
            <p style="color: var(--text-muted); font-size: 14px; max-width: 580px; margin: 0 auto 24px; line-height: 1.5;">
                Многофункциональная веб-платформа с ролевой моделью доступа, аудитом безопасности и интерактивными сервисами.
            </p>

            <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                <?php if (isLoggedIn()): ?>
                    <a href="index.php?page=dashboard" class="btn btn-primary">Рабочий стол →</a>
                    <a href="index.php?page=profile" class="btn">Мой профиль</a>
                <?php else: ?>
                    <a href="index.php?page=login" class="btn btn-primary">Вход в систему →</a>
                    <a href="index.php?page=register" class="btn">Регистрация</a>
                <?php endif; ?>

                <?php if (hasRole('admin', 'moderator')): ?>
                    <a href="index.php?page=db_tables" class="btn" style="background: var(--bg-hover);">🗄 База данных</a>
                <?php endif; ?>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-top: 12px;">
            <a href="index.php?page=games" class="tile" style="text-decoration: none; padding: 20px; border-radius: 12px; background: var(--bg-elevated); border: 1px solid var(--border);">
                <div style="font-size: 30px; margin-bottom: 8px;">🎮</div>
                <h3 style="font-size: 16px; color: var(--text-strong); margin: 0 0 6px;">Каталог игр</h3>
                <p style="font-size: 13px; color: var(--text-dim); margin: 0;">HTML5 игры в стиле Яндекс Игр с модальным запуском.</p>
            </a>

            <a href="index.php?page=feed" class="tile" style="text-decoration: none; padding: 20px; border-radius: 12px; background: var(--bg-elevated); border: 1px solid var(--border);">
                <div style="font-size: 30px; margin-bottom: 8px;">📡</div>
                <h3 style="font-size: 16px; color: var(--text-strong); margin: 0 0 6px;">Живая лента</h3>
                <p style="font-size: 13px; color: var(--text-dim); margin: 0;">Посты, новости, лайки и ветки комментариев участников.</p>
            </a>
        </div>
    </div>

    <aside style="display: flex; flex-direction: column; gap: 14px; width: 210px;">
        <div class="ad-box" style="background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 10px; overflow: hidden;">
            <div style="padding: 4px 10px; background: var(--bg-hover-2); border-bottom: 1px solid var(--border-soft); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 9px; text-transform: uppercase; color: var(--text-dim); font-weight: 700;">Реклама</span>
                <span style="font-size: 10px; color: var(--text-dim);">#1</span>
            </div>
            <a href="index.php?page=games" style="display: block; text-decoration: none;">
                <?php if ($hasAd1): ?>
                    <img src="<?= $ad1Path ?>?v=<?= time() ?>" alt="Реклама 1" style="width: 100%; max-height: 170px; object-fit: cover; display: block;">
                <?php else: ?>
                    <div style="height: 150px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(6, 78, 59, 0.2)); color: var(--accent); text-align: center; padding: 10px;">
                        <span style="font-size: 28px; margin-bottom: 4px;">📢</span>
                        <strong style="font-size: 12px; color: var(--text-strong);">Баннер 1</strong>
                        <small style="color: var(--text-dim); font-size: 10px;"><code>banner1.jpg</code></small>
                    </div>
                <?php endif; ?>
            </a>
        </div>

        <div class="ad-box" style="background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 10px; overflow: hidden;">
            <div style="padding: 4px 10px; background: var(--bg-hover-2); border-bottom: 1px solid var(--border-soft); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 9px; text-transform: uppercase; color: var(--text-dim); font-weight: 700;">Реклама</span>
                <span style="font-size: 10px; color: var(--text-dim);">#2</span>
            </div>
            <a href="index.php?page=feed" style="display: block; text-decoration: none;">
                <?php if ($hasAd2): ?>
                    <img src="<?= $ad2Path ?>?v=<?= time() ?>" alt="Реклама 2" style="width: 100%; max-height: 170px; object-fit: cover; display: block;">
                <?php else: ?>
                    <div style="height: 150px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(30, 58, 138, 0.2)); color: #60a5fa; text-align: center; padding: 10px;">
                        <span style="font-size: 28px; margin-bottom: 4px;">🎯</span>
                        <strong style="font-size: 12px; color: var(--text-strong);">Баннер 2</strong>
                        <small style="color: var(--text-dim); font-size: 10px;"><code>banner2.jpg</code></small>
                    </div>
                <?php endif; ?>
            </a>
        </div>
    </aside>

</div>
