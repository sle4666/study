<?php
// core/bootstrap.php
declare(strict_types=1);

// 1. Старт сессии (ДОЛЖЕН быть первым делом)
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true,
    ]);
}

// 2. Тема по умолчанию
if (empty($_SESSION['theme'])) {
    $_SESSION['theme'] = 'dark';
}

// 3. Переключение темы через GET — ДО любого вывода!
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'], true)) {
    $_SESSION['theme'] = $_GET['theme'];

    // Формируем URL БЕЗ параметра theme
    $params = $_GET;
    unset($params['theme']);
    $url = strtok($_SERVER['REQUEST_URI'], '?');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }

    // Редирект — браузер перезагрузит страницу с новой темой
    header('Location: ' . $url);
    exit;
}

// 4. Подключение к БД
$config = require __DIR__ . '/../config/database.php';

try {
    $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $pdo->exec("SET NAMES utf8mb4");
} catch (PDOException $e) {
    die('Ошибка подключения к БД: ' . htmlspecialchars($e->getMessage()));
}

// 5. Вспомогательные модули
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/logger.php';

// 6. Хелпер для темы
function currentTheme(): string {
    return $_SESSION['theme'] ?? 'dark';
}

function getSiteSetting(string $key, string $default = ''): string {
    global $pdo;
    static $settingsCache = null;

    if ($settingsCache === null && isset($pdo)) {
        try {
            $stmt = $pdo->query('SELECT setting_key, setting_value FROM site_settings');
            $settingsCache = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            $settingsCache = [];
        }
    }

    return $settingsCache[$key] ?? $default;
}