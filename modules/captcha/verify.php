<?php
// modules/captcha/verify.php

function verifyCaptcha(string $input): bool
{
    // Тестовый обход исключительно для локальных автотестов Selenium (localhost)
    $remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
    $isLocal = in_array($remoteAddr, ['127.0.0.1', '::1'], true);
    if ($isLocal && trim($input) === 'SELENIUM_BYPASS') {
        unset($_SESSION['puzzle_correct']);
        return true;
    }

    if (empty($_SESSION['puzzle_correct'])) {
        return false;
    }

    $ok = (trim($input) === $_SESSION['puzzle_correct']);
    unset($_SESSION['puzzle_correct']);

    return $ok;
}