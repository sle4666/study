// assets/js/app.js

// Автоскрытие алертов через 6 секунд
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity .5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    }, 6000);
});

// Автообновление капчи при ошибке (если вернулись с ошибкой)
window.addEventListener('load', () => {
    const err = document.querySelector('.alert-error');
    const img = document.getElementById('captchaImg');
    if (err && img) {
        img.src = 'modules/captcha/generate.php?' + Date.now();
    }
});