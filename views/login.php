<?php
// views/login.php
if (!isset($pdo)) { require_once __DIR__ . '/../core/bootstrap.php'; }

$errors   = $_SESSION['login_errors'] ?? [];
$old      = $_SESSION['login_old'] ?? [];
$isLocked = $_SESSION['is_locked_account'] ?? false;
$noAcc    = $_SESSION['no_account_login'] ?? '';
unset($_SESSION['login_errors'], $_SESSION['login_old'], $_SESSION['is_locked_account'], $_SESSION['no_account_login']);
?>
<div class="login-wrapper" style="max-width: 440px; margin: 20px auto;">
    <div class="login-card">
        <h1>Вход в систему</h1>
        <p class="sub">Соберите картинку-пазл из 4 частей и введите данные</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>⛔ Ошибка авторизации</strong>
                <ul>
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
                <?php if ($noAcc !== ''): ?>
                    <div style="margin-top: 10px; padding-top: 8px; border-top: 1px solid rgba(255,255,255,0.15); text-align: center;">
                        <a href="index.php?page=register" class="btn btn-primary btn-sm">
                            ➕ Создать аккаунт «<?= htmlspecialchars($noAcc) ?>»
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($isLocked): ?>
            <div class="alert" style="background: var(--bg-hover-2); border: 1px solid var(--accent); text-align: center;">
                <p>Ваш аккаунт заблокирован из-за превышения попыток.</p>
                <a href="index.php?page=unblock_request" class="btn btn-primary btn-sm" style="margin-top: 10px;">
                    ✉️ Подать заявку на разблокировку
                </a>
            </div>
        <?php endif; ?>

        <form method="POST" action="modules/auth/login.php" class="login-form" id="loginForm">
            <?= csrfField() ?>

            <div class="field">
                <label>Логин *</label>
                <input type="text" name="login" required
                       value="<?= htmlspecialchars($old['login'] ?? '') ?>"
                       placeholder="Введите логин" autocomplete="username">
            </div>

            <div class="field">
                <label>Пароль *</label>
                <input type="password" name="password" required
                       placeholder="Введите пароль" autocomplete="current-password">
            </div>

            <div class="field">
                <label>Проверка безопасности (Соберите 4 фрагмента) *</label>
                <div class="puzzle-container">
                    <div id="puzzleBoard" class="puzzle-board">
                        <div class="puzzle-loading">Загрузка фрагментов...</div>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:8px;">
                        <small style="color:var(--text-dim)">Кликайте по фрагментам, чтобы менять их местами</small>
                        <button type="button" id="reloadPuzzleBtn" class="btn btn-sm" style="padding:4px 8px;">🔄 Сброс</button>
                    </div>
                </div>
                <input type="hidden" name="puzzle_order" id="puzzleOrderInput" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 15px;">Войти</button>
            <div style="text-align: center; margin-top: 14px; font-size: 13px;">
                Ещё нет учётной записи? <a href="index.php?page=register">Зарегистрироваться</a>
            </div>
        </form>

        <a href="index.php?page=home" class="btn btn-block" style="margin-top: 12px; background: transparent; border: 1px solid var(--border);">
            Продолжить как Гость →
        </a>
    </div>
</div>

<style>
.puzzle-board {
    display: grid;
    grid-template-columns: repeat(2, 100px);
    grid-template-rows: repeat(2, 100px);
    gap: 6px;
    justify-content: center;
    padding: 8px;
    background: var(--bg-input);
    border: 1px solid var(--border);
    border-radius: 10px;
    user-select: none;
}
.puzzle-piece {
    width: 100px;
    height: 100px;
    border-radius: 6px;
    cursor: pointer;
    background-size: cover;
    background-position: center;
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s ease, border-color 0.25s ease;
    border: 2px solid transparent;
}
.puzzle-piece:hover { transform: scale(1.03); }
.puzzle-piece.selected {
    border-color: var(--accent);
    box-shadow: 0 0 10px rgba(14, 165, 233, 0.6);
    transform: scale(1.05);
}
.puzzle-loading {
    grid-column: span 2;
    text-align: center;
    padding: 35px 0;
    color: var(--text-muted);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const board = document.getElementById('puzzleBoard');
    const orderInput = document.getElementById('puzzleOrderInput');
    const reloadBtn = document.getElementById('reloadPuzzleBtn');
    let selectedPiece = null;

    function updateOrder() {
        const pieces = board.querySelectorAll('.puzzle-piece');
        const current = Array.from(pieces).map(p => p.dataset.id);
        orderInput.value = current.join(',');
    }

    function loadPuzzle() {
        board.innerHTML = '<div class="puzzle-loading">Загрузка фрагментов...</div>';
        selectedPiece = null;
        fetch('modules/captcha/generate.php?' + Date.now())
            .then(res => res.json())
            .then(data => {
                if (!data.success) return;
                board.innerHTML = '';
                data.tiles.forEach(t => {
                    const div = document.createElement('div');
                    div.className = 'puzzle-piece';
                    div.dataset.id = t.id;
                    div.style.backgroundImage = `url(${t.data})`;
                    div.addEventListener('click', () => onPieceClick(div));
                    board.appendChild(div);
                });
                updateOrder();
            })
            .catch(() => {
                board.innerHTML = '<div class="puzzle-loading" style="color:var(--danger)">Ошибка загрузки капчи</div>';
            });
    }

    function onPieceClick(piece) {
        if (!selectedPiece) {
            selectedPiece = piece;
            piece.classList.add('selected');
        } else if (selectedPiece === piece) {
            selectedPiece.classList.remove('selected');
            selectedPiece = null;
        } else {
            const sibling1 = selectedPiece.nextSibling === piece ? selectedPiece : selectedPiece.nextSibling;
            piece.parentNode.insertBefore(selectedPiece, piece);
            piece.parentNode.insertBefore(piece, sibling1);

            selectedPiece.classList.remove('selected');
            selectedPiece = null;
            updateOrder();
        }
    }

    reloadBtn.addEventListener('click', loadPuzzle);
    loadPuzzle();
});
</script>