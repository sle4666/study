    </div>
</div>

<footer class="site-footer" style="text-align: center; padding: 20px; color: var(--text-dim); font-size: 12px; border-top: 1px solid var(--border-soft); margin-top: auto;">
    <strong><?= htmlspecialchars($currentSiteName ?? 'Sosnin_log') ?></strong> • Учебный проект 2026<br>
    <div style="margin-top: 6px;">
        <a href="index.php?page=home" style="color: var(--accent);">Главная</a> • 
        <a href="index.php?page=feed" style="color: var(--accent);">Лента</a> • 
        <a href="index.php?page=games" style="color: var(--accent);">Игры</a>
    </div>
</footer>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
</body>
</html>
