<?php
// modules/moderator/table_create.php
require_once __DIR__ . '/../../core/bootstrap.php';
requireStructureManager();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $tableName = trim($_POST['table_name'] ?? '');
    $firstCol  = trim($_POST['first_col'] ?? '');
    $colType   =$_POST['col_type'] ?? 'VARCHAR(255)';

    // Валидация имени (только латиница, цифры и подчеркивание)
    if (!preg_match('/^[a-zA-Z0-9_]{2,50}$/', $tableName)) {$errors[] = 'Имя таблицы должно быть на латинице (2-50 символов) без пробелов.';
    } elseif ($firstCol !== '' && !preg_match('/^[a-zA-Z0-9_]{1,50}$/', $firstCol)) {$errors[] = 'Некорректное имя первой колонки.';
    } else {
        try {
            // Формируем безопасный CREATE TABLE с автоинкрементным id
            $sql = "CREATE TABLE `{$tableName}` (
                `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY";

            if ($firstCol !== '') {$sql .= ", `{$firstCol}` {$colType} NOT NULL";
            }
            $sql .= ", `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

            $pdo->exec($sql);
            $_SESSION['flash_success'] = "Таблица «{$tableName}» успешно создана!";
            header('Location: index.php?page=db_tables');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка MySQL: ' . $e->getMessage();
        }
    }
}
?>
<div class="form-card">
    <h2>Создание новой таблицы</h2>
    <p class="page-sub">Модуль создания таблиц (Доступно: Модератор)</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=db_table_create">
        <?= csrfField() ?>
        <div class="field">
            <label>Имя таблицы (на английском) *</label>
            <input type="text" name="table_name" required placeholder="например: products или news_items">
            <small>По умолчанию будут автоматически добавлены поля: <code>id</code> (AUTO_INCREMENT) и <code>created_at</code>.</small>
        </div>

        <div class="field">
            <label>Дополнительное первое поле</label>
            <input type="text" name="first_col" placeholder="например: title или name">
        </div>

        <div class="field">
            <label>Тип данных поля</label>
            <select name="col_type">
                <option value="VARCHAR(255)">VARCHAR(255) — Короткий текст</option>
                <option value="TEXT">TEXT — Длинный текст</option>
                <option value="INT(11)">INT — Целое число</option>
                <option value="DECIMAL(10,2)">DECIMAL(10,2) — Деньги / Дробное</option>
                <option value="DATETIME">DATETIME — Дата и время</option>
            </select>
        </div>

        <div class="form-actions">
            <a href="index.php?page=db_tables" class="btn">Отмена</a>
            <button type="submit" class="btn btn-primary">Создать таблицу</button>
        </div>
    </form>
</div>