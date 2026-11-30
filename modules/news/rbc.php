<?php
// modules/news/rbc.php
declare(strict_types=1);

function fetchRbcNews(int $limit = 10): array {
    $cacheFile = sys_get_temp_dir() . '/rbc_news_cache.json';
    $cacheLifetime = 600; // Кеш на 10 минут

    // Если свежий кеш есть, отдаем его
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < $cacheLifetime)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return array_slice($cached, 0, $limit);
        }
    }

    $rssUrl = 'https://rssexport.rbc.ru/rbcnews/news/30/full.rss';
    
    // Безопасный запрос с таймаутом
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 4,
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) SosninPortal/1.0'
        ]
    ]);

    $xmlRaw = @file_get_contents($rssUrl, false, $ctx);
    if (!$xmlRaw) {
        return [];
    }

    libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xmlRaw, 'SimpleXMLElement', LIBXML_NOCDATA);
    if (!$xml || !isset($xml->channel->item)) {
        return [];
    }

    $news = [];
    foreach ($xml->channel->item as $item) {
        $title = (string)$item->title;
        $link  = (string)$item->link;
        $desc  = strip_tags((string)$item->description);
        $date  = !empty($item->pubDate) ? date('d.m.Y H:i', strtotime((string)$item->pubDate)) : '';

        // Поиск картинки в enclosure или media
        $img = null;
        if (isset($item->enclosure) && str_starts_with((string)$item->enclosure['type'], 'image/')) {
            $img = (string)$item->enclosure['url'];
        }

        $news[] = [
            'title' => $title,
            'link'  => $link,
            'desc'  => $desc,
            'date'  => $date,
            'image' => $img
        ];
    }

    // Сохраняем кеш
    @file_put_contents($cacheFile, json_encode($news, JSON_UNESCAPED_UNICODE));

    return array_slice($news, 0, $limit);
}
// В конец файла modules/news/rbc.php:
if (!function_exists('getRbcNews')) {
    function getRbcNews(): array {
        if (function_exists('fetchRbcNews')) {
            return fetchRbcNews();
        }
        return [];
    }
}