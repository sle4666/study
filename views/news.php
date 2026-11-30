<?php
// views/news.php
require_once __DIR__ . '/../core/bootstrap.php';
require_once __DIR__ . '/../modules/news/games.php';
require_once __DIR__ . '/../modules/news/rbc.php';

$cat = $_GET['cat'] ?? 'all'; // 'all' | 'games' | 'rbc'

$games = function_exists('getGameNews') ? getGameNews() : [];
$rbc = function_exists('getRbcNews') ? getRbcNews() : [];

$newsList = [];

if ($cat === 'games') {
    $newsList = $games;
} elseif ($cat === 'rbc') {
    $newsList = $rbc;
} else {
    // Приводим поля к единому формату
    $normalizedGames = array_map(function($item) {
        return [
            'title'       => $item['title'] ?? '',
            'link'        => $item['link'] ?? '#',
            'description' => $item['description'] ?? '',
            'pub_date'    => $item['pub_date'] ?? ($item['date'] ?? date('d.m.Y H:i')),
            'timestamp'   => (int)($item['timestamp'] ?? (isset($item['pub_date']) ? strtotime($item['pub_date']) : time())),
            'image'       => $item['image'] ?? null,
            'source'      => 'games'
        ];
    }, $games);

    $normalizedRbc = array_map(function($item) {
        return [
            'title'       => $item['title'] ?? '',
            'link'        => $item['link'] ?? '#',
            'description' => $item['description'] ?? '',
            'pub_date'    => $item['pub_date'] ?? ($item['date'] ?? date('d.m.Y H:i')),
            'timestamp'   => (int)($item['timestamp'] ?? (isset($item['date']) ? strtotime($item['date']) : time())),
            'image'       => $item['image'] ?? null,
            'source'      => 'rbc'
        ];
    }, $rbc);

    $newsList = array_merge($normalizedGames, $normalizedRbc);
    usort($newsList, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);
}
?>

<div class="module-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
    <div>
        <h2 class="page-title">📰 Информационный портал новостей</h2>
        <p class="page-sub" style="margin-bottom: 0;">Новости игровой индустрии и мировые события в реальном времени</p>
    </div>

    <!-- Фильтр категорий -->
    <div style="display: flex; gap: 8px;">
        <a href="index.php?page=news&cat=all" class="btn btn-sm <?= $cat === 'all' ? 'btn-primary' : '' ?>">Все темы</a>
        <a href="index.php?page=news&cat=games" class="btn btn-sm <?= $cat === 'games' ? 'btn-primary' : '' ?>">🎮 Игры</a>
        <a href="index.php?page=news&cat=rbc" class="btn btn-sm <?= $cat === 'rbc' ? 'btn-primary' : '' ?>">🌍 РБК</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
    <?php if (empty($newsList)): ?>
        <div class="tile" style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-dim);">
            Новости временно недоступны.
        </div>
    <?php endif; ?>

    <?php foreach ($newsList as $item): 
        $isGame = ($item['source'] ?? '') === 'games';
        $itemDate = $item['pub_date'] ?? ($item['date'] ?? date('d.m.Y H:i'));
    ?>
        <article class="tile news-card" style="display: flex; flex-direction: column; justify-content: space-between; padding: 20px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px;">
            <div>
                <?php if (!empty($item['image'])): ?>
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="" style="width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 12px; border: 1px solid var(--border-soft);">
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 11px; font-weight: 700; color: <?= $isGame ? 'var(--accent-link)' : 'var(--text-muted)' ?>; text-transform: uppercase;">
                        <?= $isGame ? '🎮 ИГРЫ' : '🌍 РБК' ?>
                    </span>
                    <small style="color: var(--text-dim); font-size: 11px;"><?= htmlspecialchars($itemDate) ?></small>
                </div>

                <h3 style="font-size: 16px; margin-bottom: 10px; color: var(--text-strong); line-height: 1.4;">
                    <?= htmlspecialchars($item['title'] ?? '') ?>
                </h3>

                <p style="font-size: 13px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                    <?= htmlspecialchars($item['description'] ?? '') ?>
                </p>
            </div>

            <div style="border-top: 1px solid var(--border-soft); padding-top: 12px;">
                <a href="<?= htmlspecialchars($item['link'] ?? '#') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-block" style="border-color: var(--accent);">
                    Читать источник →
                </a>
            </div>
        </article>
    <?php endforeach; ?>
</div>