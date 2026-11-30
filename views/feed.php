<?php
// views/feed.php
require_once __DIR__ . '/../core/bootstrap.php';
require_once __DIR__ . '/../modules/news/games.php';

$currentUserId = isLoggedIn() ? (int)currentUser()['id'] : 0;

$stmt = $pdo->prepare('
    SELECT fp.id, fp.user_id, fp.content, fp.image_url, fp.likes_count, fp.created_at,
           u.login, u.first_name, u.last_name, u.role, u.avatar,
           UNIX_TIMESTAMP(fp.created_at) AS ts,
           (SELECT COUNT(*) FROM feed_comments fc WHERE fc.post_id = fp.id) AS comments_count,
           (SELECT COUNT(*) FROM feed_likes fl WHERE fl.post_id = fp.id AND fl.user_id = :uid) AS is_liked
    FROM feed_posts fp 
    JOIN users u ON fp.user_id = u.id 
    ORDER BY fp.id DESC 
    LIMIT 30
');
$stmt->execute([':uid' => $currentUserId]);
$dbPosts = $stmt->fetchAll();

$postIds = array_column($dbPosts, 'id');
$commentsByPost = [];

if (!empty($postIds)) {
    $inClause = implode(',', array_map('intval', $postIds));
    $cStmt = $pdo->query("
        SELECT fc.*, u.login, u.first_name, u.last_name, u.role, u.avatar 
        FROM feed_comments fc
        JOIN users u ON fc.user_id = u.id
        WHERE fc.post_id IN ($inClause)
        ORDER BY fc.id ASC
    ");
    while ($c = $cStmt->fetch()) {
        $commentsByPost[$c['post_id']][] = $c;
    }
}

$gameNews = function_exists('getGameNews') ? getGameNews() : [];
$feedTimeline = [];

foreach ($dbPosts as $p) {
    $feedTimeline[] = [
        'type'           => 'user_post',
        'post_id'        => (int)$p['id'],
        'author_id'      => (int)$p['user_id'],
        'author_avatar'  => $p['avatar'] ?? null,
        'timestamp'      => (int)$p['ts'],
        'date_str'       => date('d.m.Y H:i', (int)$p['ts']),
        'author'         => $p['first_name'] ? ($p['first_name'] . ' ' . $p['last_name']) : $p['login'],
        'role'           => $p['role'],
        'content'        => $p['content'],
        'likes_count'    => (int)$p['likes_count'],
        'is_liked'       => (bool)$p['is_liked'],
        'comments_count' => (int)$p['comments_count'],
        'comments'       => $commentsByPost[$p['id']] ?? []
    ];
}

foreach ($gameNews as $n) {
    $feedTimeline[] = [
        'type'       => 'news_item',
        'timestamp'  => (int)$n['timestamp'],
        'date_str'   => $n['pub_date'],
        'author'     => $n['source'],
        'role'       => 'games',
        'title'      => $n['title'],
        'content'    => $n['description'],
        'link'       => $n['link'],
        'image'      => $n['image'] ?? null
    ];
}

usort($feedTimeline, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);
?>

<div class="module-header" style="margin-bottom: 24px;">
    <h2 class="page-title">📡 Живая лента</h2>
    <p class="page-sub" style="margin-bottom: 0;">Публикации участников с реакциями, обсуждениями и игровыми событиями</p>
</div>

<div style="display: flex; flex-direction: column; gap: 18px;">
    <?php if (isLoggedIn()): ?>
        <div class="form-card" style="max-width: 100%; margin: 0; padding: 20px;">
            <form action="modules/feed/post_create.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
                <div class="field" style="margin-bottom: 12px;">
                    <label for="postContent">Написать в ленту:</label>
                    <textarea id="postContent" name="content" rows="3" placeholder="Что интересного произошло?..." required></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end;">
                    <button type="submit" class="btn btn-primary">Опубликовать</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <?php foreach ($feedTimeline as $item): ?>
        <?php if ($item['type'] === 'user_post'): 
            $pId = $item['post_id'];
            $authorId = $item['author_id'];
            $avatarFile = !empty($item['author_avatar']) && file_exists(__DIR__ . '/../' . ltrim($item['author_avatar'], '/'))
                ? htmlspecialchars($item['author_avatar'])
                : null;
        ?>
            <article class="tile" id="post-<?= $pId ?>" style="padding: 18px 22px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <a href="index.php?page=profile&id=<?= $authorId ?>" style="display: flex; align-items: center; text-decoration: none;">
                            <?php if ($avatarFile): ?>
                                <img src="<?= $avatarFile ?>?v=<?= time() ?>" alt="" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid var(--accent);">
                            <?php else: ?>
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--bg-hover-2); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-size: 20px;">👤</div>
                            <?php endif; ?>
                        </a>

                        <div>
                            <a href="index.php?page=profile&id=<?= $authorId ?>" style="color: var(--text-strong); font-size: 15px; font-weight: 700; text-decoration: none;">
                                <?= htmlspecialchars($item['author']) ?>
                            </a>
                            <span class="badge badge-role" style="font-size: 9px; margin-left: 4px;"><?= htmlspecialchars($item['role']) ?></span>
                        </div>
                    </div>
                    <small style="color: var(--text-dim); font-size: 12px;"><?= htmlspecialchars($item['date_str']) ?></small>
                </div>

                <p style="color: var(--text); line-height: 1.6; font-size: 14px; white-space: pre-wrap; margin-bottom: 16px;"><?= htmlspecialchars($item['content']) ?></p>

                <div style="display: flex; align-items: center; gap: 14px; border-top: 1px solid var(--border-soft); padding-top: 12px;">
                    <button type="button" onclick="toggleLike(<?= $pId ?>)" id="like-btn-<?= $pId ?>" style="background: transparent; border: 1px solid var(--border); border-radius: 6px; padding: 5px 12px; color: <?= $item['is_liked'] ? '#ef4444' : 'var(--text-muted)' ?>; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
                        <span id="like-icon-<?= $pId ?>"><?= $item['is_liked'] ? '❤️' : '🤍' ?></span>
                        <span id="like-count-<?= $pId ?>" style="font-weight: 600;"><?= $item['likes_count'] ?></span>
                    </button>

                    <button type="button" onclick="toggleCommentsSection(<?= $pId ?>)" style="background: transparent; border: 1px solid var(--border); border-radius: 6px; padding: 5px 12px; color: var(--text-muted); cursor: pointer; display: inline-flex; align-items: center; gap: 6px; font-size: 13px;">
                        💬 <span id="comment-count-label-<?= $pId ?>"><?= $item['comments_count'] ?></span>
                    </button>
                </div>

                <div id="comments-section-<?= $pId ?>" style="display: none; margin-top: 16px; border-top: 1px dashed var(--border-soft); padding-top: 14px;">
                    <div id="comments-list-<?= $pId ?>" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 12px;">
                        <?php foreach ($item['comments'] as $com): 
                            $cAuthor = $com['first_name'] ? ($com['first_name'] . ' ' . $com['last_name']) : $com['login'];
                            $cAuthorId = (int)$com['user_id'];
                        ?>
                            <div style="background: var(--bg-hover-2); border: 1px solid var(--border-soft); border-radius: 8px; padding: 10px 12px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
                                    <a href="index.php?page=profile&id=<?= $cAuthorId ?>" style="font-size: 12px; font-weight: 700; color: var(--text-strong); text-decoration: none;"><?= htmlspecialchars($cAuthor) ?></a>
                                    <small style="color: var(--text-dim); font-size: 10px;"><?= date('d.m.Y H:i', strtotime($com['created_at'])) ?></small>
                                </div>
                                <p style="margin: 0; font-size: 13px; color: var(--text);"><?= nl2br(htmlspecialchars($com['comment_text'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (isLoggedIn()): ?>
                        <form onsubmit="submitComment(event, <?= $pId ?>)" style="display: flex; gap: 8px;">
                            <input type="text" id="comment-input-<?= $pId ?>" placeholder="Написать комментарий..." required style="flex: 1; font-size: 13px; padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-input); color: var(--text);">
                            <button type="submit" class="btn btn-sm btn-primary">Отправить</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php else: ?>
            <article class="tile" style="padding: 18px 22px; background: var(--bg-elevated); border: 1px solid #14532d; border-left: 4px solid var(--accent); border-radius: 12px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                    <span style="font-size: 12px; color: var(--accent-link); font-weight: 700;">🎮 ИГРОВАЯ НОВОСТЬ • <?= htmlspecialchars($item['author']) ?></span>
                    <small style="color: var(--text-dim); font-size: 12px;"><?= htmlspecialchars($item['date_str']) ?></small>
                </div>
                <h3 style="font-size: 16px; margin: 4px 0 8px; color: var(--text-strong);"><?= htmlspecialchars($item['title']) ?></h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 10px;"><?= htmlspecialchars($item['content']) ?></p>
                <a href="<?= htmlspecialchars($item['link']) ?>" target="_blank" rel="noopener" class="btn btn-sm">Читать подробнее →</a>
            </article>
        <?php endif; ?>
    <?php endforeach; ?>
</div>

<input type="hidden" id="globalCsrfToken" value="<?= csrfToken() ?>">

<script>
function toggleCommentsSection(postId) {
    const sec = document.getElementById('comments-section-' + postId);
    if (sec) sec.style.display = (sec.style.display === 'none' || sec.style.display === '') ? 'block' : 'none';
}

async function toggleLike(postId) {
    const token = document.getElementById('globalCsrfToken').value;
    const fd = new FormData();
    fd.append('post_id', postId);
    fd.append('csrf_token', token);
    const res = await fetch('modules/feed/toggle_like.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
        document.getElementById('like-count-' + postId).textContent = data.likes_count;
        document.getElementById('like-icon-' + postId).textContent = data.liked ? '❤️' : '🤍';
        document.getElementById('like-btn-' + postId).style.color = data.liked ? '#ef4444' : 'var(--text-muted)';
    }
}

async function submitComment(e, postId) {
    e.preventDefault();
    const token = document.getElementById('globalCsrfToken').value;
    const input = document.getElementById('comment-input-' + postId);
    const content = input.value.trim();
    if (!content) return;
    const fd = new FormData();
    fd.append('post_id', postId);
    fd.append('content', content);
    fd.append('csrf_token', token);
    const res = await fetch('modules/feed/add_comment.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
        input.value = '';
        const list = document.getElementById('comments-list-' + postId);
        const el = document.createElement('div');
        el.style.cssText = 'background: var(--bg-hover-2); border: 1px solid var(--border-soft); border-radius: 8px; padding: 10px 12px;';
        el.innerHTML = `<div style="display:flex;justify-content:space-between;margin-bottom:4px;"><strong style="font-size:12px;">${data.comment.author}</strong><small style="font-size:10px;">${data.comment.date}</small></div><p style="margin:0;font-size:13px;">${data.comment.text}</p>`;
        list.appendChild(el);
        const lbl = document.getElementById('comment-count-label-' + postId);
        if (lbl) lbl.textContent = parseInt(lbl.textContent || '0', 10) + 1;
    }
}
</script>
