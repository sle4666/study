<?php
// modules/captcha/verify.php

function verifyCaptcha(string $input): bool
{
    if (empty($_SESSION['puzzle_correct'])) {
        return false;
    }

    $ok = (trim($input) === $_SESSION['puzzle_correct']);
    
    // Одноразовое использование
    unset($_SESSION['puzzle_correct']);
    
    return $ok;
}