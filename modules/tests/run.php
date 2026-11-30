<?php
// modules/tests/run.php
declare(strict_types=1);

@ini_set('display_errors', '0');
@set_time_limit(180);

require_once __DIR__ . '/../../core/bootstrap.php';
requireStaff();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfVerify()) {
    echo json_encode([
        'success'   => false,
        'exit_code' => 403,
        'output'    => 'Ошибка CSRF-токена. Перезагрузите страницу.'
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$projectRoot = realpath(__DIR__ . '/../../');
$testFile    = $projectRoot . DIRECTORY_SEPARATOR . 'tests' . DIRECTORY_SEPARATOR . 'test_portal.py';

if (!file_exists($testFile)) {
    echo json_encode([
        'success'   => false,
        'exit_code' => 404,
        'output'    => "Тестовый файл не найден: {$testFile}"
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// Прямой путь к вашему Python 3.13 с установленными pytest и selenium
$pythonBin = 'C:\\Users\\User\\AppData\\Local\\Programs\\Python\\Python313\\python.exe';

if (!file_exists($pythonBin)) {
    // Резервный поиск, если имя пользователя другое
    $userEnv = getenv('USERNAME') ?: 'User';
    $alt = "C:\\Users\\{$userEnv}\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";
    if (file_exists($alt)) {
        $pythonBin = $alt;
    }
}

// Запуск pytest через proc_open (не блокирует веб-сервер Windows)
$command = "\"{$pythonBin}\" -m pytest \"{$testFile}\" -v";

$descriptors = [
    0 => ['pipe', 'r'],
    1 => ['pipe', 'w'],
    2 => ['pipe', 'w']
];

$process = proc_open($command, $descriptors, $pipes, $projectRoot);

$stdout = '';
$stderr = '';
$exitCode = -1;

if (is_resource($process)) {
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);
}

$rawOutput = trim($stdout . "\n" . $stderr);
if ($rawOutput === '') {
    $rawOutput = "Команда выполнена с кодом {$exitCode}, вывод пуст.\nКоманда: {$command}";
}

if (function_exists('logActivity')) {
    logActivity('Запуск Selenium тестов', "Результат: код {$exitCode}");
}

echo json_encode([
    'success'   => ($exitCode === 0),
    'exit_code' => $exitCode,
    'output'    => $rawOutput
], JSON_UNESCAPED_UNICODE);
exit;