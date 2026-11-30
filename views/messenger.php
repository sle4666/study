<?php
// views/messenger.php
require_once __DIR__ . '/../core/bootstrap.php';
requireLogin();

$myId = (int)currentUser()['id'];
$chatWithId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

// Загружаем ТОЛЬКО тех пользователей, с кем уже есть хотя бы 1 сообщение
$dialogsStmt = $pdo->prepare('
    SELECT DISTINCT u.id, u.login, u.first_name, u.last_name, u.role
    FROM users u
    JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) OR (m.receiver_id = u.id AND m.sender_id = ?)
    WHERE u.id != ?
');
$dialogsStmt->execute([$myId, $myId, $myId]);
$activeDialogs = $dialogsStmt->fetchAll(PDO::FETCH_ASSOC);

// Если user_id не передан в URL, но есть активные диалоги — открываем первый автоматически
if ($chatWithId === 0 && !empty($activeDialogs)) {
    $chatWithId = (int)$activeDialogs[0]['id'];
}

// Все остальные пользователи для выбора нового собеседника
$allUsersStmt = $pdo->prepare('SELECT id, login, first_name, last_name FROM users WHERE id != ? ORDER BY login ASC');
$allUsersStmt->execute([$myId]);
$allUsers = $allUsersStmt->fetchAll(PDO::FETCH_ASSOC);

$activePartner = null;
if ($chatWithId > 0) {
    $pStmt = $pdo->prepare('SELECT id, login, first_name, last_name, role FROM users WHERE id = ? LIMIT 1');
    $pStmt->execute([$chatWithId]);
    $activePartner = $pStmt->fetch(PDO::FETCH_ASSOC);
}
?>
<div class="module-header" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 class="page-title" style="margin: 0 0 4px;">💬 Мессенджер</h2>
        <p class="page-sub" style="margin: 0;">Личные сообщения</p>
    </div>

    <form method="GET" action="index.php" style="display: flex; gap: 8px; align-items: center;">
        <input type="hidden" name="page" value="messenger">
        <select name="user_id" required style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-input); color: var(--text);">
            <option value="">-- Написать новому человеку --</option>
            <?php foreach ($allUsers as $u): 
                $uName = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: $u['login'];
            ?>
                <option value="<?= (int)$u['id'] ?>" <?= ((int)$u['id'] === $chatWithId) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($uName) ?> (@<?= htmlspecialchars($u['login']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-primary">Открыть чат</button>
    </form>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 16px; height: 520px; background: var(--bg-elevated); border: 1px solid var(--border); border-radius: 12px; overflow: hidden;">
    <!-- ЛЕВАЯ КОЛОНКА: Активные диалоги -->
    <div id="dialogsListBox" style="border-right: 1px solid var(--border); overflow-y: auto; background: var(--bg-hover-2);">
        <div style="padding: 12px 14px; font-weight: 700; font-size: 13px; color: var(--text-dim); border-bottom: 1px solid var(--border-soft);">
            Активные чаты (<?= count($activeDialogs) ?>)
        </div>
        <?php if (empty($activeDialogs)): ?>
            <div id="emptyDialogsHint" style="padding: 20px 14px; font-size: 12px; color: var(--text-dim); text-align: center;">
                У вас пока нет переписок.<br>Выберите участника сверху, чтобы написать первым.
            </div>
        <?php else: ?>
            <?php foreach ($activeDialogs as $u): 
                $uid = (int)$u['id'];
                $uName = trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: $u['login'];
                $isActive = ($uid === $chatWithId);
            ?>
                <a href="index.php?page=messenger&user_id=<?= $uid ?>" data-partner-id="<?= $uid ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; text-decoration: none; border-bottom: 1px solid var(--border-soft); background: <?= $isActive ? 'rgba(16, 185, 129, 0.15)' : 'transparent' ?>;">
                    <span style="font-size: 18px;">👤</span>
                    <div>
                        <div style="font-size: 14px; font-weight: 600; color: var(--text-strong);"><?= htmlspecialchars($uName) ?></div>
                        <small style="font-size: 11px; color: var(--text-dim);">@<?= htmlspecialchars($u['login']) ?></small>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- ПРАВАЯ КОЛОНКА: Окно переписки -->
    <div style="display: flex; flex-direction: column; height: 100%; min-height: 0;">
        <?php if ($activePartner): 
            $pName = trim(($activePartner['first_name'] ?? '') . ' ' . ($activePartner['last_name'] ?? '')) ?: $activePartner['login'];
        ?>
            <div style="padding: 12px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-shrink: 0;">
                <a href="index.php?page=profile&id=<?= (int)$activePartner['id'] ?>" style="font-weight: 700; font-size: 15px; color: var(--text-strong); text-decoration: none;">
                    <?= htmlspecialchars($pName) ?>
                </a>
                <a href="index.php?page=profile&id=<?= (int)$activePartner['id'] ?>" class="btn btn-sm">Профиль</a>
            </div>

            <div id="chatMessagesBox" style="flex: 1; min-height: 0; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; background: #030805;"></div>

            <form onsubmit="sendChatMessage(event)" style="padding: 12px; border-top: 1px solid var(--border); display: flex; gap: 10px; flex-shrink: 0; background: var(--bg-elevated);">
                <input type="hidden" id="chatReceiverId" value="<?= (int)$activePartner['id'] ?>">
                <input type="hidden" id="chatCsrf" value="<?= csrfToken() ?>">
                <input type="text" id="chatMessageInput" placeholder="Напишите сообщение..." required autocomplete="off" style="flex: 1; padding: 10px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-input); color: var(--text);">
                <button type="submit" class="btn btn-primary">Отправить ➤</button>
            </form>
        <?php else: ?>
            <div style="margin: auto; text-align: center; color: var(--text-dim); padding: 20px;">
                <div style="font-size: 36px; margin-bottom: 8px;">💬</div>
                Выберите собеседника из списка слева или начните новый диалог в меню сверху.
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
const receiverId = document.getElementById('chatReceiverId')?.value;
const chatBox = document.getElementById('chatMessagesBox');

async function loadMessages() {
    if (!receiverId || !chatBox) return;
    try {
        const res = await fetch(`modules/chat/api_chat.php?action=fetch&partner_id=${receiverId}`);
        const data = await res.json();
        if (data.success) {
            const wasAtBottom = chatBox.scrollHeight - chatBox.scrollTop <= chatBox.clientHeight + 80;
            chatBox.innerHTML = '';
            if (data.messages.length === 0) {
                chatBox.innerHTML = '<div style="margin: auto; color: var(--text-dim); font-size: 13px;">Напишите первое сообщение, чтобы диалог сохранился в списке слева!</div>';
                return;
            }
            data.messages.forEach(m => {
                const div = document.createElement('div');
                div.style.cssText = m.is_mine 
                    ? 'align-self: flex-end; background: rgba(16,185,129,0.2); border: 1px solid var(--accent); padding: 10px 14px; border-radius: 12px; max-width: 70%; font-size: 14px; color: var(--text-strong);'
                    : 'align-self: flex-start; background: var(--bg-elevated); border: 1px solid var(--border); padding: 10px 14px; border-radius: 12px; max-width: 70%; font-size: 14px; color: var(--text);';
                div.innerHTML = `<div>${m.text}</div><div style="font-size:10px;color:var(--text-dim);text-align:right;margin-top:4px;">${m.time}</div>`;
                chatBox.appendChild(div);
            });
            if (wasAtBottom) {
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        }
    } catch (e) {}
}

async function sendChatMessage(e) {
    e.preventDefault();
    const input = document.getElementById('chatMessageInput');
    const text = input.value.trim();
    if (!text) return;

    input.value = '';
    const fd = new FormData();
    fd.append('action', 'send');
    fd.append('receiver_id', receiverId);
    fd.append('text', text);
    fd.append('csrf_token', document.getElementById('chatCsrf').value);

    const res = await fetch('modules/chat/api_chat.php', { method: 'POST', body: fd });
    const data = await res.json();
    if (data.success) {
        // Если это было первое сообщение новому человеку, перезагружаем страницу с user_id, чтобы он закрепился слева
        const existingLink = document.querySelector(`#dialogsListBox a[data-partner-id="${receiverId}"]`);
        if (!existingLink) {
            window.location.href = `index.php?page=messenger&user_id=${receiverId}`;
            return;
        }
        await loadMessages();
        chatBox.scrollTop = chatBox.scrollHeight;
    }
}

if (receiverId) {
    loadMessages();
    setInterval(loadMessages, 3000);
}
</script>