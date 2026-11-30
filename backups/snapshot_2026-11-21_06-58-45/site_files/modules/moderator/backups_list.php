<?php
// modules/moderator/backups_list.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if (!hasRole('moderator')) {
    http_response_code(403);
    exit('Доступ запрещён: управление снимками доступно только модератору.');
}

$backupsDir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'backups';
$snapshots = [];

if (is_dir($backupsDir)) {
    $items = scandir($backupsDir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $fullPath = $backupsDir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($fullPath) && strpos($item, 'snapshot_') === 0) {
            // Подсчет размера и количества файлов внутри снимка
            $size = 0;
            $fileCount = 0;
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($fullPath, RecursiveDirectoryIterator::SKIP_DOTS)
            );
            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $size += $file->getSize();
                    $fileCount++;
                }
            }

            $hasSql = file_exists($fullPath . DIRECTORY_SEPARATOR . 'full_database.sql');
            $snapshots[] = [
                'name'       => $item,
                'created_at' => date('d.m.Y H:i:s', filemtime($fullPath)),
                'timestamp'  => filemtime($fullPath),
                'size_mb'    => round($size / 1048576, 2),
                'files'      => $fileCount,
                'has_sql'    => $hasSql
            ];
        }
    }
}

// Сортируем от новых к старым
usort($snapshots, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);
$zipEnabled = class_exists('ZipArchive');
?>

<div class="module-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
    <div>
        <h2 class="page-title">📦 Снимки системы (Бекапы)</h2>
        <p class="page-sub" style="margin: 0;">Локальные резервные копии интерфейса и базы данных из директории <code>backups/</code></p>
    </div>

    <a href="modules/moderator/backup_all.php" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 6px;">
        ➕ Создать новый снимок
    </a>
</div>

<?php if (!$zipEnabled): ?>
    <div class="alert" style="background: rgba(245, 158, 11, 0.15); border: 1px solid #f59e0b; color: #fbbf24; margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; font-size: 13px;">
        ⚠️ В PHP отключено расширение <code>ZipArchive</code>: полное скачивание папки с файлами в <code>.zip</code> недоступно, но вы можете скачивать чистый дамп базы <code>.sql</code> из любого снимка (или включить <code>extension=zip</code> в <code>php.ini</code>).
    </div>
<?php endif; ?>

<?php if (empty($snapshots)): ?>
    <div class="tile" style="padding: 40px; text-align: center; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px; color: var(--text-dim);">
        <div style="font-size: 40px; margin-bottom: 10px;">📂</div>
        <h3 style="color: var(--text-strong); margin: 0 0 6px;">Снимков пока нет</h3>
        <p style="margin: 0 0 16px; font-size: 13px;">Нажмите «Создать новый снимок», чтобы сохранить текущую версию сайта и базы данных.</p>
        <a href="modules/moderator/backup_all.php" class="btn btn-primary">Создать первый снимок</a>
    </div>
<?php else: ?>
    <div style="display: flex; flex-direction: column; gap: 14px;">
        <?php foreach ($snapshots as $snap): ?>
            <div class="tile" style="padding: 18px 22px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 4px;">
                        <span style="font-size: 20px;">🗂</span>
                        <strong style="font-size: 16px; color: var(--text-strong);"><?= htmlspecialchars($snap['name']) ?></strong>
                    </div>
                    <div style="font-size: 13px; color: var(--text-dim); display: flex; gap: 16px; flex-wrap: wrap;">
                        <span>🕒 Создан: <strong><?= htmlspecialchars($snap['created_at']) ?></strong></span>
                        <span>📄 Файлов: <strong><?= $snap['files'] ?></strong></span>
                        <span>💾 Размер: <strong><?= $snap['size_mb'] ?> МБ</strong></span>
                    </div>
                </div>

                <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                    <?php if ($zipEnabled): ?>
                        <a href="modules/moderator/backup_action.php?action=download_zip&snap=<?= urlencode($snap['name']) ?>" 
                           class="btn btn-sm btn-primary" 
                           title="Скачать весь снимок (Код + БД) в ZIP-архиве">
                            📥 Скачать всё (ZIP)
                        </a>
                    <?php endif; ?>

                    <?php if ($snap['has_sql']): ?>
                        <a href="modules/moderator/backup_action.php?action=download_sql&snap=<?= urlencode($snap['name']) ?>" 
                           class="btn btn-sm" 
                           style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid #10b981;"
                           title="Скачать только дамп базы данных .sql">
                            💾 Скачать БД (SQL)
                        </a>
                    <?php endif; ?>

                    <form action="modules/moderator/backup_action.php" method="POST" style="margin: 0;" onsubmit="return confirm('Удалить снимок <?= htmlspecialchars($snap['name']) ?> безвозвратно?');">
                        <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="snap" value="<?= htmlspecialchars($snap['name']) ?>">
                        <button type="submit" class="btn btn-sm btn-danger" title="Удалить снимок с диска">🗑 Удалить</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>