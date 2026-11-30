<?php
// core/auth.php

function isLoggedIn(): bool { 
    return !empty($_SESSION['user_id']); 
}

function currentUser(): array { 
    if (!empty($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    return [
        'id'         => 0,
        'login'      => 'guest',
        'first_name' => 'Гость',
        'last_name'  => '',
        'role'       => 'guest'
    ];
}

function hasRole(string ...$roles): bool {
    $user = currentUser();
    return in_array($user['role'], $roles, true);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: index.php?page=login');
        exit;
    }
}

// Доступ к данным строк (DML): доступно и админу, и модератору
function requireStaff(): void {
    requireLogin();
    if (!hasRole('admin', 'moderator')) {
        http_response_code(403);
        exit('Доступ запрещён: требуется роль администратора или модератора');
    }
}

// Алиас для обратной совместимости
function requireModerator(): void {
    requireStaff();
}

function requireAdmin(): void {
    requireStaff();
}

// Доступ к изменению структуры БД (DDL): ТОЛЬКО для модератора
function requireStructureManager(): void {
    requireLogin();
    if (!hasRole('moderator')) {
        http_response_code(403);
        exit('Доступ запрещён: управление структурой таблиц доступно только модератору. Администратор может работать только с данными.');
    }
}