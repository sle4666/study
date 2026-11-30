<?php
// modules/weather/belovo.php
declare(strict_types=1);

function getBelovoWeather(): ?array {
    $cacheFile = sys_get_temp_dir() . '/weather_belovo_cache.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 1800)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if ($cached) return $cached;
    }

    $lat = 54.42;
    $lon = 86.30;
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true&windspeed_unit=ms";

    $raw = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 4,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) SosninApp/1.0',
        ]);
        $raw = curl_exec($ch);
        // curl_close убран для совместимости с PHP 8.5+
    }

    if (!$raw) {
        $ctx = stream_context_create([
            'http' => ['timeout' => 4, 'user_agent' => 'Mozilla/5.0'],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $raw = @file_get_contents($url, false, $ctx);
    }

    if (!$raw) return null;

    $data = json_decode((string)$raw, true);
    if (!isset($data['current_weather'])) return null;

    $cw   = $data['current_weather'];
    $code = $cw['weathercode'] ?? 0;

    $desc = 'Ясно';
    $icon = '☀️';
    if ($code >= 1 && $code <= 3) { $desc = 'Переменная облачность'; $icon = '⛅'; }
    elseif (in_array($code, [45, 48])) { $desc = 'Туман'; $icon = '🌫️'; }
    elseif ($code >= 51 && $code <= 67) { $desc = 'Дождь'; $icon = '🌧️'; }
    elseif ($code >= 71 && $code <= 77) { $desc = 'Снегопад'; $icon = '❄️'; }
    elseif ($code >= 80 && $code <= 82) { $desc = 'Ливень'; $icon = '🌦️'; }
    elseif ($code >= 95) { $desc = 'Гроза'; $icon = '⛈️'; }

    $result = [
        'city'      => 'Белово, Кузбасс',
        'temp'      => round((float)$cw['temperature']),
        'wind'      => round((float)$cw['windspeed'], 1),
        'condition' => $desc,
        'icon'      => $icon,
    ];

    @file_put_contents($cacheFile, json_encode($result, JSON_UNESCAPED_UNICODE));
    return $result;
}