<?php
// index.php
require_once __DIR__ . '/core/bootstrap.php';

$page = $_GET['page'] ?? 'home';

$publicPages = [
    'home', 'login', 'register', 'about', 'contacts', 
    'features', 'news', 'unblock_request'
];

$userPages = [
    'feed', 'games', 'profile', 'dashboard', 'messenger', 'friends'
];

$staffDataPages = [
    'users', 'user_create', 'user_edit', 'user_delete',
    'db_tables', 'db_rows', 'db_row_edit', 'db_row_create', 'db_row_delete',
    'db_export', 'unblock_list', 'activity_logs', 'notices', 'selenium_tests'
];

$moderatorSchemaPages = [
    'db_table_create', 'db_table_drop', 'db_table_structure', 'site_settings', 'backups'
];

if (in_array($page, $userPages, true)) requireLogin();
if (in_array($page, $staffDataPages, true)) requireStaff();
if (in_array($page, $moderatorSchemaPages, true)) requireStructureManager();

require __DIR__ . '/views/layout/header.php';
?>
<main class="content">
<?php
switch ($page) {
    case 'home': require __DIR__ . '/views/layout/home.php'; break;
    case 'login':
        if (isLoggedIn()) { header('Location: index.php?page=feed'); exit; }
        require __DIR__ . '/views/login.php';
        break;
    case 'register': require __DIR__ . '/modules/auth/register.php'; break;
    case 'dashboard': require __DIR__ . '/views/dashboard.php'; break;
    case 'profile': require __DIR__ . '/views/profile.php'; break;
    case 'messenger': require __DIR__ . '/views/messenger.php'; break;
    case 'friends': require __DIR__ . '/views/friends.php'; break;
    case 'feed': require __DIR__ . '/views/feed.php'; break;
    case 'news': require __DIR__ . '/views/news.php'; break;
    case 'games': require __DIR__ . '/views/games.php'; break;
    case 'users': require __DIR__ . '/modules/users/list.php'; break;
    case 'user_create': require __DIR__ . '/modules/users/create.php'; break;
    case 'user_edit': require __DIR__ . '/modules/users/edit.php'; break;
    case 'user_delete': require __DIR__ . '/modules/users/delete.php'; break;
    case 'db_tables': require __DIR__ . '/modules/moderator/tables.php'; break;
    case 'db_rows': require __DIR__ . '/modules/moderator/rows.php'; break;
    case 'db_row_edit': require __DIR__ . '/modules/moderator/row_edit.php'; break;
    case 'db_row_create': require __DIR__ . '/modules/moderator/row_create.php'; break;
    case 'db_row_delete': require __DIR__ . '/modules/moderator/row_delete.php'; break;
    case 'db_table_create': require __DIR__ . '/modules/moderator/table_create.php'; break;
    case 'db_table_drop': require __DIR__ . '/modules/moderator/table_drop.php'; break;
    case 'db_table_structure': require __DIR__ . '/modules/moderator/table_structure.php'; break;
    case 'site_settings': require __DIR__ . '/views/site_settings.php'; break;
    case 'unblock_list': require __DIR__ . '/modules/unblock/list.php'; break;
    case 'unblock_request': require __DIR__ . '/modules/unblock/request.php'; break;
    case 'activity_logs': require __DIR__ . '/modules/logs/list.php'; break;
    case 'notices': require __DIR__ . '/modules/notices/manage.php'; break;
    case 'about': require __DIR__ . '/views/about.php'; break;
    case 'contacts': require __DIR__ . '/views/contacts.php'; break;
    case 'features': require __DIR__ . '/views/features.php'; break;
    case 'selenium_tests': require __DIR__ . '/views/tests.php'; break;
    case 'backups': require __DIR__ . '/modules/moderator/backups_list.php'; break;
    default:
        http_response_code(404);
        echo '<div class="empty-state"><h2>Страница не найдена</h2></div>';
}
?>
</main>
<?php require __DIR__ . '/views/layout/footer.php'; ?>
