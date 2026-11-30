<?php
// modules/news/games.php
declare(strict_types=1);

function getGameNews(): array {
    $cacheFile = sys_get_temp_dir() . '/games_news_cache.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile) < 1800)) {
        $cached = json_decode((string)file_get_contents($cacheFile), true);
        if (!empty($cached)) return $cached;
    }

    // RSS StopGame / Игромания
    $rssUrls = [
        'https://stopgame.ru/rss/rss_news.xml',
        'https://www.igromania.ru/rss/news.xml'
    ];

    $items = [];

    foreach ($rssUrls as $url) {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 4,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) SosninApp/1.0'
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ]);

        $xmlStr = @file_get_contents($url, false, $ctx);
        if (!$xmlStr) continue;

        $xml = @simplexml_load_string($xmlStr, 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml || !isset($xml->channel->item)) continue;

        foreach ($xml->channel->item as $entry) {
            $title = trim((string)$entry->title);
            $link  = trim((string)$entry->link);
            $desc  = strip_tags((string)$entry->description);
            $desc  = html_entity_decode($desc, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $date  = strtotime((string)$entry->pubDate) ?: time();

            // Попытка вытянуть изображение из enclosure или media:content
            $img = null;
            if (isset($entry->enclosure) && str_starts_with((string)$entry->enclosure['type'], 'image/')) {
                $img = (string)$entry->enclosure['url'];
            }

            $items[] = [
                'title'       => $title,
                'link'        => $link,
                'description' => mb_strimwidth($desc, 0, 180, '...'),
                'pub_date'    => date('d.m.Y H:i', $date),
                'timestamp'   => $date,
                'image'       => $img,
                'source'      => 'Игровые новости'
            ];

            if (count($items) >= 20) break 2;
        }
    }

    if (!empty($items)) {
        @file_put_contents($cacheFile, json_encode($items, JSON_UNESCAPED_UNICODE));
    }

    return $items;
}