<?php
// views/site_settings.php
require_once __DIR__ . '/../core/bootstrap.php';
requireLogin();
if (!hasRole('moderator')) exit('Доступ запрещён');

$sRows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll(PDO::FETCH_KEY_PAIR);
$siteName = $sRows['site_name'] ?? 'Sosnin_log';
$siteIcon = $sRows['site_icon'] ?? '⚡';
$logoImg  = $sRows['site_logo_image'] ?? '';
$logoSize = (int)($sRows['site_logo_size'] ?? 26);
$fontSize = (int)($sRows['site_font_size'] ?? 18);
?>
<div class="module-header" style="margin-bottom: 24px;">
    <h2 class="page-title">⚙️ Настройки брендинга и размеров</h2>
    <p class="page-sub">Изменения применяются для всех пользователей и гостей портала</p>
</div>
<div style="max-width: 540px;">
    <div class="form-card" style="margin: 0; padding: 24px;">
        <form action="modules/moderator/settings_update.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div class="field" style="margin-bottom: 14px;">
                <label>Название портала:</label>
                <input type="text" name="site_name" value="<?= htmlspecialchars($siteName) ?>" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                <div class="field">
                    <label>Размер шрифта названия (px):</label>
                    <input type="number" name="site_font_size" value="<?= $fontSize ?>" min="12" max="32" required>
                </div>
                <div class="field">
                    <label>Размер логотипа/иконки (px):</label>
                    <input type="number" name="site_logo_size" value="<?= $logoSize ?>" min="16" max="64" required>
                </div>
            </div>
            <div class="field" style="margin-bottom: 14px;">
                <label>Иконка (эмодзи, если нет картинки):</label>
                <input type="text" name="site_icon" value="<?= htmlspecialchars($siteIcon) ?>" maxlength="4" style="width: 80px; text-align: center;">
            </div>
            <div class="field" style="margin-bottom: 14px;">
                <label>Картинка логотипа:</label>
                <input type="file" name="logo_file" accept="image/*">
            </div>
            <?php if ($logoImg): ?>
                <div style="margin-bottom: 14px;">
                    <label><input type="checkbox" name="delete_logo" value="1"> Удалить картинку и вернуть эмодзи</label>
                </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-block">Сохранить изменения</button>
        </form>
    </div>
</div>
