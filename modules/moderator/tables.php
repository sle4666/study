<?php
// modules/moderator/tables.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireStaff();

$stmt = $pdo->query('SHOW TABLES');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
$isModerator = hasRole('moderator');
?>
<div class="module-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h2 class="page-title">🗄 Таблицы базы данных</h2>
        <p class="page-sub">
            <?= $isModerator 
                ? 'Вы вошли как <strong>Модератор</strong>: вам доступно создание, удаление и изменение колонок таблиц.' 
                : 'Вы вошли как <strong>Администратор</strong>: доступен только просмотр и редактирование данных (строк).' ?>
        </p>
    </div>

    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="modules/moderator/export.php?all=1" class="btn" style="background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid #10b981;">
            💾 Экспорт всей БД (SQL)
        </a>
        <?php if ($isModerator): ?>
            <a href="index.php?page=db_table_create" class="btn btn-primary">+ Создать новую таблицу</a>
        <?php endif; ?>
    </div>
</div>

<div class="table-grid">
    <?php foreach ($tables as $t): 
        $count = $pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
    ?>
        <div class="table-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
                <span class="table-card__icon">📊</span>
                <a href="index.php?page=db_rows&table=<?= urlencode($t) ?>" class="table-card__name" style="font-size:16px;">
                    <?= htmlspecialchars($t) ?>
                </a>
                <div class="table-card__meta" style="margin-top:4px;">Записей: <strong><?= $count ?></strong></div>
            </div>

            <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;">
                <a href="index.php?page=db_rows&table=<?= urlencode($t) ?>" class="btn btn-sm">Данные (<?= $count ?>)</a>
                <a href="modules/moderator/export.php?table=<?= urlencode($t) ?>" class="btn btn-sm" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid #10b981;">📥 CSV</a>

                <?php if ($isModerator): ?>
                    <a href="index.php?page=db_table_structure&table=<?= urlencode($t) ?>" class="btn btn-sm" style="background:var(--bg-hover);">⚙ Структура</a>
                    <a href="index.php?page=db_table_drop&table=<?= urlencode($t) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Удалить таблицу <?= htmlspecialchars($t) ?>?')">🗑</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
