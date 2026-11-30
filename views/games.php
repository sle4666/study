<?php
// views/games.php
require_once __DIR__ . '/../core/bootstrap.php';

$games = [];
try {
    $games = $pdo->query('SELECT * FROM games_catalog ORDER BY id ASC')->fetchAll();
} catch (PDOException $e) {
    $games = [
        ['slug' => 'snake', 'title' => 'Ретро-Змейка', 'category' => 'Аркады', 'icon' => '🐍', 'author' => 'Sosnin Hub', 'description' => 'Классическая змейка на реакцию.'],
        ['slug' => 'rhythm', 'title' => 'Ритм-Аркада (CyberBeat)', 'category' => 'Музыкальные', 'icon' => '🎵', 'author' => 'Sosnin Hub', 'description' => 'Ловите биты на клавишах D-F-J-K.'],
        ['slug' => 'tower_defense', 'title' => 'Оборона Базы (Turret TD)', 'category' => 'Стратегии', 'icon' => '🏰', 'author' => 'Sosnin Hub', 'description' => 'Защита периметра и прокачка турелей.']
    ];
}
?>

<style>
.games-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 18px; }
.game-card { background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; cursor: pointer; transition: transform .2s, border-color .2s; }
.game-card:hover { transform: translateY(-4px); border-color: var(--accent); }
.game-card__poster { height: 130px; background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(5, 150, 105, 0.05)); display: flex; align-items: center; justify-content: center; font-size: 54px; border-bottom: 1px solid var(--border-soft); }
.game-card__body { padding: 14px; display: flex; flex-direction: column; flex-grow: 1; }
.game-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 9999; align-items: center; justify-content: center; padding: 20px; }
.game-modal.active { display: flex; }
.game-modal__content { background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 16px; width: 100%; max-width: 840px; overflow: hidden; }
.game-modal__header { display: flex; justify-content: space-between; align-items: center; padding: 14px 20px; background: var(--bg-hover-2); border-bottom: 1px solid var(--border); }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 class="page-title" style="margin: 0 0 4px;">🎮 Игровой портал</h2>
        <p class="page-sub" style="margin: 0;">Каталог браузерных HTML5 Canvas игр</p>
    </div>
    <?php if (isLoggedIn()): ?>
        <button type="button" class="btn btn-primary" onclick="document.getElementById('addGameModal').classList.add('active')">➕ Добавить игру</button>
    <?php endif; ?>
</div>

<div class="games-grid">
    <?php foreach ($games as $g): ?>
        <div class="game-card" onclick="launchGame('<?= htmlspecialchars($g['slug']) ?>', '<?= htmlspecialchars(addslashes($g['title'])) ?>')">
            <div class="game-card__poster"><?= htmlspecialchars($g['icon'] ?: '🎮') ?></div>
            <div class="game-card__body">
                <span style="font-size: 11px; font-weight: 700; color: var(--accent); text-transform: uppercase;"><?= htmlspecialchars($g['category']) ?></span>
                <h3 style="font-size: 16px; margin: 4px 0 6px; color: var(--text-strong);"><?= htmlspecialchars($g['title']) ?></h3>
                <p style="font-size: 12px; color: var(--text-dim); flex-grow: 1; margin-bottom: 12px;"><?= htmlspecialchars($g['description'] ?? '') ?></p>
                <button type="button" class="btn btn-primary btn-sm btn-block">Играть сейчас ▶</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div id="addGameModal" class="game-modal" onclick="if(event.target === this) this.classList.remove('active')">
    <div class="game-modal__content" style="max-width: 480px;">
        <div class="game-modal__header">
            <h3 style="margin: 0; font-size: 16px;">➕ Добавить игру</h3>
            <button type="button" onclick="document.getElementById('addGameModal').classList.remove('active')" style="background:none;border:none;color:var(--text-dim);font-size:20px;cursor:pointer;">✕</button>
        </div>
        <form action="modules/games/add.php" method="POST" style="padding: 20px; display: flex; flex-direction: column; gap: 12px;">
            <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
            <div class="field"><label>Название игры:</label><input type="text" name="title" required></div>
            <div class="field"><label>Категория:</label><input type="text" name="category" value="Аркады"></div>
            <div class="field"><label>Иконка (эмодзи):</label><input type="text" name="icon" value="🎮" maxlength="4"></div>
            <div class="field"><label>Описание:</label><textarea name="description" rows="2"></textarea></div>
            <button type="submit" class="btn btn-primary">Опубликовать</button>
        </form>
    </div>
</div>

<div id="gamePlayModal" class="game-modal" onclick="if(event.target === this) closeGameModal()">
    <div class="game-modal__content">
        <div class="game-modal__header">
            <h3 id="modalGameTitle" style="margin: 0; font-size: 16px;">Игра</h3>
            <button type="button" onclick="closeGameModal()" style="background:none;border:none;color:var(--text-dim);font-size:20px;cursor:pointer;">✕</button>
        </div>
        <div style="padding: 20px; background: #020604; display: flex; justify-content: center;">
            <canvas id="gameCanvas" width="800" height="480" style="background: #000; border-radius: 8px;"></canvas>
        </div>
    </div>
</div>

<script>
let currentGameLoop = null;
function closeGameModal() {
    if (currentGameLoop) cancelAnimationFrame(currentGameLoop);
    document.getElementById('gamePlayModal').classList.remove('active');
}
function launchGame(slug, title) {
    document.getElementById('modalGameTitle').textContent = title;
    document.getElementById('gamePlayModal').classList.add('active');
    const canvas = document.getElementById('gameCanvas');
    const ctx = canvas.getContext('2d');
    if (currentGameLoop) cancelAnimationFrame(currentGameLoop);
    if (slug === 'snake') startSnakeGame(canvas, ctx);
    else if (slug === 'rhythm') startRhythmGame(canvas, ctx);
    else if (slug === 'tower_defense') startTdGame(canvas, ctx);
    else {
        ctx.fillStyle = '#050c08'; ctx.fillRect(0,0,800,480);
        ctx.fillStyle = '#10b981'; ctx.font = '22px monospace'; ctx.textAlign = 'center';
        ctx.fillText('🎮 ' + title, 400, 240);
    }
}
function startSnakeGame(canvas, ctx) {
    let grid = 20, count = 0, snake = { x: 160, y: 160, dx: 20, dy: 0, cells: [], maxCells: 4, score: 0 }, apple = { x: 320, y: 320 };
    window.onkeydown = e => {
        if (e.which === 37 && snake.dx === 0) { snake.dx = -20; snake.dy = 0; }
        else if (e.which === 38 && snake.dy === 0) { snake.dy = -20; snake.dx = 0; }
        else if (e.which === 39 && snake.dx === 0) { snake.dx = 20; snake.dy = 0; }
        else if (e.which === 40 && snake.dy === 0) { snake.dy = 20; snake.dx = 0; }
    };
    function loop() {
        currentGameLoop = requestAnimationFrame(loop);
        if (++count < 6) return; count = 0;
        ctx.clearRect(0, 0, 800, 480);
        snake.x += snake.dx; snake.y += snake.dy;
        if (snake.x < 0) snake.x = 780; else if (snake.x >= 800) snake.x = 0;
        if (snake.y < 0) snake.y = 460; else if (snake.y >= 480) snake.y = 0;
        snake.cells.unshift({ x: snake.x, y: snake.y });
        if (snake.cells.length > snake.maxCells) snake.cells.pop();
        ctx.fillStyle = '#ef4444'; ctx.fillRect(apple.x, apple.y, 19, 19);
        ctx.fillStyle = '#10b981';
        snake.cells.forEach((cell, idx) => {
            ctx.fillRect(cell.x, cell.y, 19, 19);
            if (cell.x === apple.x && cell.y === apple.y) {
                snake.maxCells++; snake.score += 10;
                apple.x = Math.floor(Math.random() * 40) * 20; apple.y = Math.floor(Math.random() * 24) * 20;
            }
            for (let i = idx + 1; i < snake.cells.length; i++) {
                if (cell.x === snake.cells[i].x && cell.y === snake.cells[i].y) {
                    snake.x = 160; snake.y = 160; snake.cells = []; snake.maxCells = 4; snake.score = 0;
                }
            }
        });
        ctx.fillStyle = '#fff'; ctx.font = '16px monospace'; ctx.textAlign = 'left'; ctx.fillText('Счёт: ' + snake.score, 16, 28);
    }
    loop();
}
function startRhythmGame(canvas, ctx) {
    let lanes = [200, 320, 440, 560], keys = ['KeyD', 'KeyF', 'KeyJ', 'KeyK'], notes = [], score = 0, tick = 0;
    window.onkeydown = e => {
        let idx = keys.indexOf(e.code);
        if (idx !== -1) {
            for (let i = 0; i < notes.length; i++) {
                if (notes[i].lane === idx && Math.abs(notes[i].y - 420) < 45) { notes.splice(i, 1); score += 50; break; }
            }
        }
    };
    function loop() {
        currentGameLoop = requestAnimationFrame(loop);
        ctx.fillStyle = '#0b0f19'; ctx.fillRect(0, 0, 800, 480);
        ctx.fillStyle = 'rgba(16,185,129,0.2)'; ctx.fillRect(140, 400, 480, 40);
        if (++tick % 35 === 0) notes.push({ lane: Math.floor(Math.random() * 4), y: 0 });
        ctx.fillStyle = '#38bdf8';
        for (let i = notes.length - 1; i >= 0; i--) {
            notes[i].y += 5; ctx.beginPath(); ctx.arc(lanes[notes[i].lane], notes[i].y, 16, 0, Math.PI * 2); ctx.fill();
            if (notes[i].y > 480) notes.splice(i, 1);
        }
        ctx.fillStyle = '#fff'; ctx.font = '16px monospace'; ctx.textAlign = 'left'; ctx.fillText('Клавиши [D][F][J][K] | Счёт: ' + score, 20, 30);
    }
    loop();
}
function startTdGame(canvas, ctx) {
    let enemies = [], towers = [{ x: 300, y: 160 }, { x: 500, y: 300 }], hp = 100, gold = 150, tick = 0;
    function loop() {
        currentGameLoop = requestAnimationFrame(loop);
        ctx.fillStyle = '#061a12'; ctx.fillRect(0, 0, 800, 480);
        ctx.strokeStyle = '#27272a'; ctx.lineWidth = 40; ctx.beginPath(); ctx.moveTo(0, 240); ctx.lineTo(800, 240); ctx.stroke(); ctx.lineWidth = 1;
        if (++tick % 60 === 0) enemies.push({ x: 0, y: 240, hp: 50 });
        for (let t of towers) {
            ctx.fillStyle = '#10b981'; ctx.beginPath(); ctx.arc(t.x, t.y, 20, 0, Math.PI * 2); ctx.fill();
            for (let e of enemies) {
                if (Math.hypot(e.x - t.x, e.y - t.y) < 150) {
                    ctx.strokeStyle = '#34d399'; ctx.beginPath(); ctx.moveTo(t.x, t.y); ctx.lineTo(e.x, e.y); ctx.stroke();
                    e.hp -= 1.2; break;
                }
            }
        }
        for (let i = enemies.length - 1; i >= 0; i--) {
            enemies[i].x += 2; ctx.fillStyle = '#ef4444'; ctx.fillRect(enemies[i].x - 10, enemies[i].y - 10, 20, 20);
            if (enemies[i].hp <= 0) { enemies.splice(i, 1); gold += 15; }
            else if (enemies[i].x > 800) { enemies.splice(i, 1); hp -= 10; }
        }
        ctx.fillStyle = '#fff'; ctx.font = '16px monospace'; ctx.textAlign = 'left'; ctx.fillText(`HP: ${hp} | Золото: ${gold}`, 20, 30);
    }
    loop();
}
</script>
