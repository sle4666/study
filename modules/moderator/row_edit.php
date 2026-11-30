<?php
// modules/moderator/row_edit.php
requireModerator();

$table = $_GET['table'] ?? '';
$pkVal = $_GET['pk']   ?? '';

if (!preg_match('/^[A-Za-z0-9_]+$/', $table)) { exit('Некорректная таблица'); }

$columns = $pdo->query("SHOW COLUMNS FROM `$table`")->fetchAll();
$pk = null;
foreach ($columns as $c) { if ($c['Key'] === 'PRI') { $pk = $c['Field']; break; } }
if (!$pk) exit('У таблицы нет первичного ключа — редактирование невозможно.');

$stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$pk` = :pk LIMIT 1");
$stmt->execute([':pk' => $pkVal]);
$row = $stmt->fetch();
if (!$row) exit('Запись не найдена.');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfVerify()) $errors[] = 'Ошибка CSRF.';

    if (!$errors) {
        $set = []; $params = [':pk' => $pkVal];
        foreach ($columns as $c) {
            if ($c['Field'] === $pk) continue;  // PK не трогаем
            $key = 'f_' . $c['Field'];
            if (!array_key_exists($key, $_POST)) continue;
            $val = $_POST[$key];
            // Пустая строка → NULL для nullable-полей
            if ($val === '' && $c['Null'] === 'YES') $val = null;
            $set[] = "`{$c['Field']}` = :$key";
            $params[":$key"] = $val;
        }
        $sql = "UPDATE `$table` SET " . implode(', ', $set) . " WHERE `$pk` = :pk";

        try {
            $pdo->prepare($sql)->execute($params);
            $_SESSION['flash_success'] = "Запись в «{$table}» обновлена.";
            header("Location: index.php?page=db_rows&table=" . urlencode($table));
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Ошибка БД: ' . $e->getMessage();
        }
    }
}
?>
<div class="form-card form-card--wide">
    <h2>✏️ Изменить запись в «<?= htmlspecialchars($table) ?>»</h2>

    <?php if ($errors): ?>
        <div class="alert alert-error"><ul>
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <form method="POST">
        <?= csrfField() ?>

        <?php foreach ($columns as $c): ?>
            <?php if ($c['Field'] === $pk) continue; ?>
            <div class="field">
                <label>
                    <?= htmlspecialchars($c['Field']) ?>
                    <small class="muted">(<?= htmlspecialchars($c['Type']) ?><?= $c['Null'] === 'NO' ? ', NOT NULL' : '' ?>)</small>
                </label>
                <?php $val = $row[$c['Field']]; ?>
                <?php if (str_contains($c['Type'], 'enum')): ?>
                    <?php preg_match_all("/'([^']+)'/", $c['Type'], $m); ?>
                    <select name="f_<?= htmlspecialchars($c['Field']) ?>">
                        <?php foreach ($m[1] as $opt): ?>
                            <option value="<?= htmlspecialchars($opt) ?>" <?= $val === $opt ? 'selected' : '' ?>>
                                <?= htmlspecialchars($opt) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif (str_contains($c['Type'], 'text')): ?>
                    <textarea name="f_<?= htmlspecialchars($c['Field']) ?>" rows="3"><?= htmlspecialchars((string)$val) ?></textarea>
                <?php else: ?>
                    <input type="text" name="f_<?= htmlspecialchars($c['Field']) ?>" value="<?= htmlspecialchars((string)$val) ?>">
                <?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="form-actions">
            <a href="index.php?page=db_rows&table=<?= urlencode($table) ?>" class="btn">Отмена</a>
            <button type="submit" class="btn btn-primary">Сохранить</button>
        </div>
    </form>
</div>