<?php
// views/about.php
?>
<div class="form-card form-card--wide">
    <h2 class="page-title">О проекте Sosnin_log</h2>
    <p class="page-sub">Архитектура, стек технологий и принципы работы системы</p>

    <div style="line-height: 1.8; color: var(--text);">
        <p>Система <strong>Sosnin_log</strong> построена по модульному принципу на классическом стеке <strong>PHP 8 + MariaDB (PDO)</strong> без тяжеловесных сторонних фреймворков.</p>
        
        <h3 style="margin: 20px 0 10px; color: var(--text-strong);">Ключевые архитектурные решения:</h3>
        <ul style="padding-left: 20px; color: var(--text-muted);">
            <li><strong>Единая точка входа (Front Controller):</strong> централизованная маршрутизация через <code>index.php</code> с проверкой сессий и прав доступа.</li>
            <li><strong>Триггеры уровня БД:</strong> запрет на сохранение паролей короче 60 символов, автоматическая проверка длины и структуры данных перед вставкой.</li>
            <li><strong>Механизм разблокировки:</strong> отдельный контур для подачи и модерации запросов на восстановление доступа.</li>
        </ul>
    </div>
</div>