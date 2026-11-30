<?php
// views/contacts.php
?>
<div class="form-card">
    <h2>Контакты поддержки</h2>
    <p class="page-sub">Если возникли проблемы с авторизацией или учетной записью</p>

    <div style="display: flex; flex-direction: column; gap: 14px; margin-top: 15px;">
        <div style="background: var(--bg-input); padding: 14px; border-radius: 8px; border: 1px solid var(--border);">
            <strong style="color: var(--text-strong);">Техническая поддержка:</strong><br>
            <span style="color: var(--text-muted);">Email: support@sosnin-log.local</span>
        </div>
        <div style="background: var(--bg-input); padding: 14px; border-radius: 8px; border: 1px solid var(--border);">
            <strong style="color: var(--text-strong);">Администрация:</strong><br>
            <span style="color: var(--text-muted);">Telegram / Внутренний чат модерации</span>
        </div>
        <div style="text-align: center; margin-top: 10px;">
            <a href="index.php?page=login" class="btn btn-primary">Перейти ко входу</a>
        </div>
    </div>
</div>