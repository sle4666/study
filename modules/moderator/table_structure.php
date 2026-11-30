<?php
// modules/moderator/table_structure.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireStructureManager();

$tableName = trim($_GET['table'] ?? '');
if ($tableName === '') {
    header('Location: index.php?page=db_tables');
    exit;
}

$errors = [];

// Обработка добавления новой колонки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $colName = trim($_POST['column_name'] ?? '');
    $colType =$_POST['column_type'] ?? 'VARCHAR(255)';

    if (!preg_match('/^[a-zA-Z0-9_]{1,50}$/', $colName)) {$errors[] = 'Некорректное имя поля (только буквы и цифры).';
    } else {
        try {
            $pdo->exec("ALTER TABLE `{$tableName}` ADD COLUMN `{$colName}` {$colType} NULL");
            $_SESSION['flash_success'] = "Поле «{$colName}» добавлено в таблицу «{$tableName}».";
            header("Location: index.php?page=db_table_structure&table=" . urlencode($tableName));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка: ' . $e->getMessage();
        }
    }
}

// Обработка удаления колонки
if (isset($_GET['drop_col'])) {
    $dropCol = trim($_GET['drop_col']);
    if ($dropCol === 'id') {$errors[] = 'Нельзя удалить первичный ключ (id).';
    } else {
        try {
            $pdo->exec("ALTER TABLE `{$tableName}` DROP COLUMN `{$dropCol}`");
            $_SESSION['flash_success'] = "Поле «{$dropCol}» удалено.";
            header("Location: index.php?page=db_table_structure&table=" . urlencode($tableName));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка удаления: ' . $e->getMessage();
        }
    }
}

// Получаем текущие колонки таблицы
$cols =$pdo->query("SHOW COLUMNS FROM `{$tableName}`")->fetchAll();
?>
<div class="module-header">
    <div>
        <h2 class="page-title">Структура таблицы: <?= htmlspecialchars($tableName) ?></h2>
        <p class="page-sub">Управление колонками и типами данных</p>
    </div>
    <a href="index.php?page=db_tables" class="btn">← К списку таблиц</a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="form-card" style="margin-bottom: 24px;">
    <h3>Добавить новую колонку в таблицу</h3>
    <form method="POST" action="index.php?page=db_table_structure&table=<?= urlencode($tableName) ?>">
        <?= csrfField() ?>
        <div style="display:grid; grid-template-columns: 2fr 2fr 1fr; gap:12px; align-items:end;">
            <div class="field" style="margin:0;">
                <label>Имя нового поля *</label>
                <input type="text" name="column_name" required placeholder="например: description">
            </div>
            <div class="field" style="margin:0;">
                <label>Тип данных *</label>
                <select name="column_type">
                    <option value="VARCHAR(255)">VARCHAR(255) — Строка</option>
                    <option value="TEXT">TEXT — Текст</option>
                    <option value="INT(11)">INT — Число</option>
                    <option value="DECIMAL(10,2)">DECIMAL(10,2) — Дробное число</option>
                    <option value="DATETIME">DATETIME — Дата и время</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="height:42px;">+ Добавить</button>
        </div>
    </form>
</div>

<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Имя поля</th>
                <th>Тип данных</th>
                <th>NULL?</th>
                <th>Ключ</th>
                <th>По умолчанию</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cols as$c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['Field']) ?></strong></td>
                    <td><code><?= htmlspecialchars($c['Type']) ?></code></td>
                    <td><?= htmlspecialchars($c['Null']) ?></td>
                    <td><?= htmlspecialchars($c['Key']) ?></td>
                    <td><?= htmlspecialchars($c['Default'] ?? 'NULL') ?></td>
                    <td>
                        <?php if ($c['Field'] !== 'id'): ?>
                            <a href="index.php?page=db_table_structure&table=<?= urlencode($tableName) ?>&drop_col=<?= urlencode($c['Field']) ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Удалить поле <?= htmlspecialchars($c['Field']) ?>? Все данные в этом столбце пропадут!')">
                                Удалить поле
                            </a>
                        <?php else: ?>
                            <span style="color:var(--text-dim); font-size:12px;">Первичный ключ</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>