<?php
// modules/moderator/settings_update.php
declare(strict_types=1);
require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();
if (!hasRole('moderator')) exit('Доступ запрещён');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $siteName = trim((string)($_POST['site_name'] ?? 'Sosnin_log')) ?: 'Sosnin_log';
    $siteIcon = trim((string)($_POST['site_icon'] ?? '⚡'));
    $logoSize = max(16, min(64, (int)($_POST['site_logo_size'] ?? 26)));
    $fontSize = max(12, min(32, (int)($_POST['site_font_size'] ?? 18)));

    $sRows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
    $currentLogo = $sRows['site_logo_image'] ?? '';

    if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['logo_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['png', 'jpg', 'jpeg', 'svg', 'webp'], true)) {
            $dir = __DIR__ . '/../../uploads/site/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $newFile = 'logo_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['logo_file']['tmp_name'], $dir . $newFile)) {
                $currentLogo = 'uploads/site/' . $newFile;
            }
        }
    }
    if (!empty($_POST['delete_logo'])) $currentLogo = '';

    $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute(['site_name', $siteName]);
    $stmt->execute(['site_icon', $siteIcon]);
    $stmt->execute(['site_logo_image', $currentLogo]);
    $stmt->execute(['site_logo_size', (string)$logoSize]);
    $stmt->execute(['site_font_size', (string)$fontSize]);

    $_SESSION['flash_success'] = 'Настройки бренда и размеров сохранены для всех пользователей!';
}
header('Location: ../../index.php?page=site_settings');
exit;
