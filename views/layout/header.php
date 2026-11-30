<?php
// views/layout/header.php
if (!isset($pdo)) { require_once __DIR__ . '/../../core/bootstrap.php'; }
$user = currentUser();
$uid = (int)($user['id'] ?? 0);

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error']   ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$page        = $_GET['page'] ?? 'home';
$isLoginPage = $page === 'login';
$theme       = currentTheme();
$nextTheme   = $theme === 'dark' ? 'light' : 'dark';
$themeParams = $_GET; $themeParams['theme'] = $nextTheme;
$themeUrl    = '?' . http_build_query($themeParams);

$isStaff = hasRole('admin', 'moderator');
$isManageActive = in_array($page, ['users', 'user_create', 'user_edit', 'db_tables', 'db_rows', 'db_row_edit', 'db_row_create', 'activity_logs', 'notices', 'site_settings', 'backups'], true);

$currentSiteName = 'Sosnin_log';
$currentSiteIcon = '⚡';
$currentSiteLogo = '';
$siteLogoSize    = 26;
$siteFontSize    = 18;

if (isset($pdo)) {
    try {
        $sRows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
        $currentSiteName = $sRows['site_name'] ?? 'Sosnin_log';
        $currentSiteIcon = $sRows['site_icon'] ?? '⚡';
        $currentSiteLogo = $sRows['site_logo_image'] ?? '';
        $siteLogoSize    = max(16, min(64, (int)($sRows['site_logo_size'] ?? 26)));
        $siteFontSize    = max(12, min(32, (int)($sRows['site_font_size'] ?? 18)));
    } catch (PDOException $e) {}
}
$hasSiteLogoImg = $currentSiteLogo && file_exists(__DIR__ . '/../../' . $currentSiteLogo);

$unreadMsgs = 0;
$pendingFriends = 0;
$gamesCount = 3;
if (isLoggedIn() && isset($pdo)) {
    try {
        $mStmt = $pdo->prepare('SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0');
        $mStmt->execute([$uid]);
        $unreadMsgs = (int)$mStmt->fetchColumn();

        $fStmt = $pdo->prepare("SELECT COUNT(*) FROM friends WHERE friend_id = ? AND status = 'pending'");
        $fStmt->execute([$uid]);
        $pendingFriends = (int)$fStmt->fetchColumn();

        $gamesCount = (int)$pdo->query('SELECT COUNT(*) FROM games_catalog')->fetchColumn();
    } catch (PDOException $e) {}
}
?>
<!DOCTYPE html>
<html lang="ru" data-theme="<?= htmlspecialchars($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($currentSiteName) ?> — Портал</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
        }
        body.login-page {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
        }
        .topbar {
            width: 100%;
            box-sizing: border-box;
            flex-shrink: 0;
        }
        .portal-layout-wrapper {
            display: flex;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 20px;
            gap: 24px;
            align-items: flex-start;
            flex: 1 0 auto;
            box-sizing: border-box;
        }
        .portal-main-area {
            flex: 1;
            min-width: 0;
        }
        .vk-left-sidebar {
            width: 220px;
            flex-shrink: 0;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 8px;
            position: sticky;
            top: 80px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .vk-menu-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 12px;
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background .15s, color .15s;
        }
        .vk-menu-item:hover, .vk-menu-item.active {
            background: var(--bg-hover-2);
            color: var(--accent);
        }
        .vk-menu-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .vk-menu-icon {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }
        .vk-badge {
            background: var(--bg-hover);
            color: var(--text-strong);
            border: 1px solid var(--border);
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
        }
        .vk-badge.alert {
            background: var(--accent);
            color: #030805;
            border-color: var(--accent);
        }
        .site-footer {
            flex-shrink: 0;
            width: 100%;
            box-sizing: border-box;
        }
        @media (max-width: 900px) {
            .portal-layout-wrapper { flex-direction: column; }
            .vk-left-sidebar { width: 100%; position: static; }
        }
    </style>
</head>
<body class="<?= $isLoginPage ? 'login-page' : '' ?>">

<header class="topbar">
    <div style="display: flex; align-items: center; gap: 24px;">
        <div class="topbar__logo">
            <a href="index.php?page=home" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; font-size: <?= $siteFontSize ?>px;">
                <?php if ($hasSiteLogoImg): ?>
                    <img src="<?= htmlspecialchars($currentSiteLogo) ?>?v=<?= time() ?>" alt="" style="width: <?= $siteLogoSize ?>px; height: <?= $siteLogoSize ?>px; border-radius: 4px; object-fit: contain;">
                <?php else: ?>
                    <span style="font-size: <?= $siteLogoSize ?>px; line-height: 1;"><?= htmlspecialchars($currentSiteIcon) ?></span>
                <?php endif; ?>
                <span><?= htmlspecialchars($currentSiteName) ?></span>
            </a>
        </div>
        
        <nav class="topbar__nav">
            <a href="index.php?page=home" class="<?= $page === 'home' ? 'active' : '' ?>">Главная</a>
            
            <?php if (isLoggedIn()): ?>
                <a href="index.php?page=dashboard" class="<?= $page === 'dashboard' ? 'active' : '' ?>">Рабочий стол</a>
            <?php endif; ?>

            <a href="index.php?page=games" class="<?= $page === 'games' ? 'active' : '' ?>">🎮 Игры</a>
            <a href="index.php?page=feed" class="<?= $page === 'feed' ? 'active' : '' ?>">📡 Лента</a>
            <a href="index.php?page=news" class="<?= $page === 'news' ? 'active' : '' ?>">📰 Новости</a>

            <?php if ($isStaff): ?>
                <div class="nav-dropdown">
                    <button type="button" class="nav-dropdown__btn <?= $isManageActive ? 'active' : '' ?>">
                        ⚙️ Управление <span style="font-size: 10px; margin-left: 4px;">▼</span>
                    </button>
                    <div class="nav-dropdown__menu">
                        <a href="index.php?page=users" class="<?= in_array($page, ['users', 'user_create', 'user_edit'], true) ? 'active' : '' ?>">👥 Пользователи</a>
                        <a href="index.php?page=db_tables" class="<?= in_array($page, ['db_tables', 'db_rows', 'db_row_edit', 'db_row_create'], true) ? 'active' : '' ?>">🗄 База данных</a>
                        <a href="index.php?page=activity_logs" class="<?= $page === 'activity_logs' ? 'active' : '' ?>">🛡️ Журнал аудита</a>
                        <a href="index.php?page=notices" class="<?= $page === 'notices' ? 'active' : '' ?>">📢 Объявления</a>
                        <?php if (hasRole('moderator')): ?>
                          <a href="index.php?page=site_settings" class="<?= $page === 'site_settings' ? 'active' : '' ?>">🎨 Брендинг и размеры</a>
                          <a href="index.php?page=backups" class="<?= $page === 'backups' ? 'active' : '' ?>" style="color: #34d399;">📦 Снимки системы (Бекапы)</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!isLoggedIn()): ?>
                <a href="index.php?page=features" class="<?= $page === 'features' ? 'active' : '' ?>">Возможности</a>
                <a href="index.php?page=about" class="<?= $page === 'about' ? 'active' : '' ?>">О системе</a>
                <a href="index.php?page=contacts" class="<?= $page === 'contacts' ? 'active' : '' ?>">Контакты</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="topbar__user">
        <a href="<?= htmlspecialchars($themeUrl) ?>" class="theme-toggle" title="Переключить тему">
            <?= $theme === 'dark' ? '☀️' : '🌙' ?>
        </a>

        <?php if (isLoggedIn()): 
            $userAvatar = !empty($user['avatar']) && file_exists(__DIR__ . '/../../' . $user['avatar'])
                ? htmlspecialchars($user['avatar'])
                : null;
        ?>
            <a href="index.php?page=profile" class="topbar__profile-link <?= $page === 'profile' ? 'active' : '' ?>" style="display: inline-flex; align-items: center; gap: 8px;" title="Перейти в профиль">
                <?php if ($userAvatar): ?>
                    <img src="<?= $userAvatar ?>?v=<?= time() ?>" alt="" style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover; border: 1px solid var(--accent);">
                <?php else: ?>
                    <span>👤</span>
                <?php endif; ?>
                <?= htmlspecialchars($user['first_name'] ?: $user['login']) ?>
            </a>
            <span class="badge badge-role"><?= htmlspecialchars($user['role']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-danger">Выйти</a>
        <?php else: ?>
            <span class="badge" style="background: var(--bg-hover); color: var(--text-dim);">Гость</span>
            <a href="index.php?page=login" class="btn btn-sm btn-primary">Вход</a>
            <a href="index.php?page=register" class="btn btn-sm">Регистрация</a>
        <?php endif; ?>
    </div>
</header>

<?php if ($flashSuccess): ?>
    <div class="flash flash-success" style="max-width: 1280px; width: 100%; margin: 12px auto 0; box-sizing: border-box;">✅ <?= htmlspecialchars($flashSuccess) ?></div>
<?php endif; ?>
<?php if ($flashError): ?>
    <div class="flash flash-error" style="max-width: 1280px; width: 100%; margin: 12px auto 0; box-sizing: border-box;">⛔ <?= htmlspecialchars($flashError) ?></div>
<?php endif; ?>

<div class="portal-layout-wrapper">
    <?php if (isLoggedIn()): ?>
        <aside class="vk-left-sidebar">
            <a href="index.php?page=profile" class="vk-menu-item <?= $page === 'profile' ? 'active' : '' ?>">
                <span class="vk-menu-left"><span class="vk-menu-icon">👤</span> Профиль</span>
            </a>

            <a href="index.php?page=feed" class="vk-menu-item <?= $page === 'feed' ? 'active' : '' ?>">
                <span class="vk-menu-left"><span class="vk-menu-icon">📰</span> Лента</span>
            </a>

            <a href="index.php?page=messenger" class="vk-menu-item <?= $page === 'messenger' ? 'active' : '' ?>">
                <span class="vk-menu-left"><span class="vk-menu-icon">💬</span> Мессенджер</span>
                <?php if ($unreadMsgs > 0): ?>
                    <span class="vk-badge alert"><?= $unreadMsgs ?></span>
                <?php endif; ?>
            </a>

            <a href="index.php?page=friends" class="vk-menu-item <?= $page === 'friends' ? 'active' : '' ?>">
                <span class="vk-menu-left"><span class="vk-menu-icon">👥</span> Друзья</span>
                <?php if ($pendingFriends > 0): ?>
                    <span class="vk-badge alert"><?= $pendingFriends ?></span>
                <?php endif; ?>
            </a>

            <a href="index.php?page=games" class="vk-menu-item <?= $page === 'games' ? 'active' : '' ?>">
                <span class="vk-menu-left"><span class="vk-menu-icon">🎮</span> Игры</span>
                <span class="vk-badge"><?= $gamesCount ?></span>
            </a>
        </aside>
    <?php endif; ?>

    <div class="portal-main-area">
