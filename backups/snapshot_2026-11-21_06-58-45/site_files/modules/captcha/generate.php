<?php
// modules/captcha/generate.php
declare(strict_types=1);

require_once __DIR__ . '/../../core/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

// Создаем холст 200x200
$w = 200;
$h = 200;
$im = imagecreatetruecolor($w, $h);

// Случайный градиент / паттерн фона
$c1 = [random_int(30, 90), random_int(70, 160), random_int(140, 230)];
$c2 = [random_int(140, 230), random_int(40, 100), random_int(80, 180)];

for ($y = 0; $y < $h; $y++) {
    $r = (int)($c1[0] + ($c2[0] - $c1[0]) * ($y / $h));
    $g = (int)($c1[1] + ($c2[1] - $c1[1]) * ($y / $h));
    $b = (int)($c1[2] + ($c2[2] - $c1[2]) * ($y / $h));
    $col = imagecolorallocate($im, $r, $g, $b);
    imageline($im, 0, $y, $w, $y, $col);
}

// Рисуем геометрические узоры для ориентации кусочков
$white = imagecolorallocate($im, 255, 255, 255);
$gold  = imagecolorallocate($im, 251, 191, 36);

imagefilledellipse($im, 100, 100, 110, 110, $gold);
imageellipse($im, 100, 100, 130, 130, $white);
imageline($im, 20, 20, 180, 180, $white);
imageline($im, 180, 20, 20, 180, $white);

// Наносим случайное число в центр
$randNum = (string)random_int(10, 99);
imagestring($im, 5, 92, 92, $randNum, imagecolorallocate($im, 15, 23, 42));

// Режем на 4 плитки 100x100 (2x2)
$tiles = [];
$tileW = 100;
$tileH = 100;
$order = [0, 1, 2, 3];

for ($i = 0; $i < 4; $i++) {
    $sx = ($i % 2) * $tileW;
    $sy = (int)($i / 2) * $tileH;

    $tile = imagecreatetruecolor($tileW, $tileH);
    imagecopy($tile, $im, 0, 0, $sx, $sy, $tileW, $tileH);

    ob_start();
    imagepng($tile);
    $raw = ob_get_clean();
    

    $tiles[$i] = [
        'id'   => $i,
        'data' => 'data:image/png;base64,' . base64_encode($raw)
    ];
}


// Запоминаем правильный порядок (0,1,2,3)
$_SESSION['puzzle_correct'] = '0,1,2,3';

// Перемешиваем фрагменты для пользователя
do {
    shuffle($tiles);
    $currentOrder = implode(',', array_column($tiles, 'id'));
} while ($currentOrder === '0,1,2,3');

echo json_encode([
    'success' => true,
    'tiles'   => $tiles
], JSON_UNESCAPED_UNICODE);