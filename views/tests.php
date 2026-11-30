<?php
// views/tests.php
require_once __DIR__ . '/../core/bootstrap.php';
requireStaff();
?>
<div class="module-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
    <div>
        <h2 class="page-title">🧪 Автоматическое тестирование (Selenium)</h2>
        <p class="page-sub" style="margin-bottom: 0;">Автотесты интерфейса, капчи, ролей и профиля пользователя</p>
    </div>
    <button id="btnRunTests" type="button" class="btn btn-primary" style="font-size: 15px; padding: 10px 22px;">
        ▶ Запустить все тесты
    </button>
</div>

<div style="display: grid; grid-template-columns: 320px 1fr; gap: 20px;">
    <!-- Список сценариев -->
    <div class="form-card" style="margin: 0; max-width: 100%;">
       <h3 style="font-size: 15px; margin-bottom: 14px; color: var(--text-strong);">Сценарии проверки:</h3>
        <ul style="list-style: none; padding: 0; display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
            <li style="padding: 10px 12px; background: var(--bg-hover-2); border: 1px solid var(--border); border-radius: 8px;">
                🌐 <strong>Главная:</strong> рендер и меню
            </li>
            <li style="padding: 10px 12px; background: var(--bg-hover-2); border: 1px solid var(--border); border-radius: 8px;">
                🧩 <strong>Капча:</strong> 4 фрагмента пазла
            </li>
            <li style="padding: 10px 12px; background: var(--bg-hover-2); border: 1px solid var(--border); border-radius: 8px;">
                ⚠️ <strong>Ошибки:</strong> валидация при неверном пароле
            </li>
            <li style="padding: 10px 12px; background: var(--bg-hover-2); border: 1px solid var(--border); border-radius: 8px;">
                👥 <strong>Все пользователи:</strong> сквозная аутентификация и роли (admin1, admin2, moderator1, user1, user2)
            </li>
        </ul>
        
        <div id="testStatusBox" style="margin-top: 20px; padding: 14px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-input); font-size: 13px; text-align: center;">
            Статус: <strong>Ожидание запуска</strong>
        </div>
    </div>

    <!-- Терминал -->
    <div style="display: flex; flex-direction: column;">
        <div style="background: #020604; border: 1px solid var(--border); border-radius: 10px; overflow: hidden; display: flex; flex-direction: column; height: 500px; box-shadow: 0 4px 20px rgba(0,0,0,0.6);">
            <div style="background: var(--bg-hover-2); padding: 10px 16px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-family: monospace; font-size: 12px; color: var(--accent-link);">runner@selenium:~$ pytest tests/test_portal.py -v</span>
                <span id="loaderSpinner" style="display: none; font-size: 12px; color: #f59e0b;">⏳ Выполняются тесты браузера...</span>
            </div>
            <pre id="terminalOutput" style="flex: 1; margin: 0; padding: 16px; color: #a7f3d0; font-family: 'Consolas', 'Courier New', monospace; font-size: 12px; line-height: 1.5; overflow-y: auto; white-space: pre-wrap; background: transparent;">Нажмите кнопку «▶ Запустить все тесты» в правом верхнем углу для запуска автотестов.</pre>
        </div>
    </div>
</div>

<input type="hidden" id="pageCsrfToken" value="<?= csrfToken() ?>">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btnRunTests');
    if (btn) {
        btn.addEventListener('click', runSeleniumTests);
    }
});

async function runSeleniumTests() {
    const btn = document.getElementById('btnRunTests');
    const terminal = document.getElementById('terminalOutput');
    const spinner = document.getElementById('loaderSpinner');
    const statusBox = document.getElementById('testStatusBox');
    const token = document.getElementById('pageCsrfToken').value;

    btn.disabled = true;
    btn.textContent = '⏳ Тестирование...';
    spinner.style.display = 'inline';
    statusBox.innerHTML = 'Статус: <span style="color: #f59e0b;">⏳ Запущен Chrome WebDriver...</span>';
    terminal.textContent = '[1/3] Инициализация Chrome WebDriver в headless-режиме...\n[2/3] Запуск pytest tests/test_portal.py -v\n[3/3] Выполнение сценариев (главная, капча, профиль, таблицы)...\n\n';

    try {
        const formData = new FormData();
        formData.append('csrf_token', token);

        const response = await fetch('modules/tests/run.php', {
            method: 'POST',
            body: formData
        });

        const rawText = await response.text();
        let data;
        try {
            data = JSON.parse(rawText);
        } catch (e) {
            terminal.textContent += '\n[СЕРВЕР ВЕРНУЛ НЕ-JSON]:\n' + rawText;
            statusBox.innerHTML = 'Статус: <strong style="color: #ef4444;">Ошибка ответа сервера</strong>';
            return;
        }

        terminal.textContent = data.output || 'Тесты завершены.';

        if (data.success) {
            statusBox.innerHTML = 'Статус: <strong style="color: #4ade80;">✅ Все тесты успешно пройдены!</strong>';
        } else {
            statusBox.innerHTML = 'Статус: <strong style="color: #ef4444;">❌ Есть ошибки (код ' + data.exit_code + ')</strong>';
        }
    } catch (err) {
        terminal.textContent += '\n\n[ОШИБКА FETCH]: ' + err.message;
        statusBox.innerHTML = 'Статус: <strong style="color: #ef4444;">Ошибка соединения</strong>';
    } finally {
        btn.disabled = false;
        btn.textContent = '▶ Запустить все тесты';
        spinner.style.display = 'none';
    }
}
</script>