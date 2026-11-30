<?php
// modules/games/add.php
declare(strict_types=1);
require_once __DIR__ . '/../../core/bootstrap.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfVerify()) {
    $title = trim((string)($_POST['title'] ?? ''));
    $category = trim((string)($_POST['category'] ?? 'Аркады'));
    $description = trim((string)($_POST['description'] ?? ''));
    $icon = trim((string)($_POST['icon'] ?? '🎮'));
    $slug = 'game_' . time();
    $u = currentUser();
    $author = $u['first_name'] ? ($u['first_name'] . ' ' . $u['last_name']) : $u['login'];

    if ($title !== '') {
        $stmt = $pdo->prepare('INSERT INTO games_catalog (slug, title, category, description, icon, author) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$slug, $title, $category, $description, $icon ?: '🎮', $author]);
        $_SESSION['flash_success'] = "Игра «{$title}» добавлена!";
    }
}
header('Location: ../../index.php?page=games');
exit;
