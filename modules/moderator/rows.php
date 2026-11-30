<?php
// modules/moderator/rows.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireStaff();

$table = trim($_GET['table'] ?? '');

// Получаем список всех таблиц БД
$stmtAll = $pdo->query('SHOW TABLES');
$allTables = $stmtAll->fetchAll(PDO::FETCH_COLUMN);

if ($table === '' || !in_array($table, $allTables, true)) {
    $_SESSION['flash_error'] = 'Таблица не найдена в базе данных.';
    header('Location: index.php?page=db_tables');
    exit;
}

// Пагинация
$page = max(1, (int)($_GET['p'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$totalRows = (int)$pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $limit));

// Колонки таблицы
$columnsStmt = $pdo->query("SHOW COLUMNS FROM `{$table}`");
$columns = $columnsStmt->fetchAll();
$primaryKey = 'id';
foreach ($columns as $col) {
    if ($col['Key'] === 'PRI') {
        $primaryKey = $col['Field'];
        break;
    }
}

// Данные таблицы
$rowsStmt = $pdo->query("SELECT * FROM `{$table}` LIMIT {$limit} OFFSET {$offset}");
$rows = $rowsStmt->fetchAll();
?>
<div class="module-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:12px;">
    <div>
        <h2 class="page-title">Таблица: <code><?= htmlspecialchars($table) ?></code></h2>
        <p class="page-sub" style="margin-bottom:0;">Всего строк: <strong><?= $totalRows ?></strong></p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a href="index.php?page=db_tables" class="btn">← К списку таблиц</a>
        <a href="modules/moderator/export.php?table=<?= urlencode($table) ?>" class="btn" style="border-color: var(--accent); color: var(--accent-link);">📥 Экспорт CSV</a>
        <a href="index.php?page=db_row_create&table=<?= urlencode($table) ?>" class="btn btn-primary">+ Добавить запись</a>
    </div>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <?php foreach ($columns as $c): ?>
                    <th><?= htmlspecialchars($c['Field']) ?></th>
                <?php endforeach; ?>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="<?= count($columns) + 1 ?>" style="text-align:center; padding: 24px; color:var(--text-dim);">
                        В таблице нет данных
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <?php foreach ($columns as $c): 
                        $val = $r[$c['Field']] ?? null;
                    ?>
                        <td>
                            <?php if ($val === null): ?>
                                <span style="color:var(--text-dim); font-style:italic;">NULL</span>
                            <?php else: ?>
                                <?= htmlspecialchars(mb_strimwidth((string)$val, 0, 45, '...')) ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="index.php?page=db_row_edit&table=<?= urlencode($table) ?>&id=<?= urlencode((string)($r[$primaryKey] ?? '')) ?>" class="btn btn-sm">✏️</a>
                            <a href="index.php?page=db_row_delete&table=<?= urlencode($table) ?>&id=<?= urlencode((string)($r[$primaryKey] ?? '')) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Удалить эту запись?')">🗑</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalPages > 1): ?>
    <div style="display:flex; gap:6px; justify-content:center; margin-top:20px;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="index.php?page=db_rows&table=<?= urlencode($table) ?>&p=<?= $i ?>" 
               class="btn btn-sm <?= $i === $page ? 'btn-primary' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
<?php endif; ?>