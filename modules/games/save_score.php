<?php
// modules/games/save_score.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Метод не поддерживается']);
    exit;
}

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Войдите в аккаунт, чтобы сохранять рекорды']);
    exit;
}

if (!csrfVerify()) {
    echo json_encode(['success' => false, 'error' => 'Ошибка безопасности (CSRF)']);
    exit;
}

$allowedGames = ['snake', 'cyberbeat', 'turret_td'];
$gameSlug     = trim((string)($_POST['game'] ?? ''));
$score        = (int)($_POST['score'] ?? 0);
$userId       = (int)currentUser()['id'];

if (!in_array($gameSlug, $allowedGames, true) || $score <= 0) {
    echo json_encode(['success' => false, 'error' => 'Некорректные данные игры или счёт']);
    exit;
}

try {
    // Вставляем новый рекорд или обновляем только если новый счёт выше прежнего
    $stmt = $pdo->prepare('
        INSERT INTO game_records (user_id, game_slug, score, updated_at)
        VALUES (?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
            score = IF(VALUES(score) > score, VALUES(score), score),
            updated_at = IF(VALUES(score) > score, NOW(), updated_at)
    ');
    $stmt->execute([$userId, $gameSlug, $score]);

    // Возвращаем актуальный топ-5 по этой игре
    $topStmt = $pdo->prepare('
        SELECT gr.score, u.login, u.first_name, u.last_name
        FROM game_records gr
        JOIN users u ON u.id = gr.user_id
        WHERE gr.game_slug = ?
        ORDER BY gr.score DESC, gr.updated_at ASC
        LIMIT 5
    ');
    $topStmt->execute([$gameSlug]);
    $leaderboard = $topStmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success'     => true,
        'leaderboard' => $leaderboard
    ], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Ошибка базы данных при сохранении рекорда']);
}