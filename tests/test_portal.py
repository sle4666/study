# tests/test_portal.py
import time
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

BASE_URL = "http://localhost/sosnin/index.php"
LOGOUT_URL = "http://localhost/sosnin/logout.php"

# Список всех пользователей из таблицы users для проверки входа
USERS_TO_TEST = [
    {"login": "user1",      "password": "user123",      "expected_role": "user"},
    {"login": "moderator1", "password": "moderator123", "expected_role": "moderator"},
    {"login": "admin1",     "password": "admin123",     "expected_role": "admin"},
    {"login": "blocked1",   "password": "user123",      "expected_role": "user"},
    {"login": "user2",      "password": "user123",      "expected_role": "user"},
    {"login": "admin2",     "password": "admin123",     "expected_role": "admin"},
    {"login": "anal123",    "password": "user123",      "expected_role": "user"},
]


def run_auth_audit():
    options = webdriver.ChromeOptions()
    options.add_argument("--window-size=1366,768")
    # options.add_argument("--headless=new")  # Раскомментируйте, если не нужно открывать окно браузера
    driver = webdriver.Chrome(options=options)
    driver.implicitly_wait(3)

    results = []

    try:
        for u in USERS_TO_TEST:
            login = u["login"]
            password = u["password"]

            # Сбрасываем предыдущую сессию перед каждой проверкой
            driver.get(LOGOUT_URL)
            driver.get(f"{BASE_URL}?page=login")

            WebDriverWait(driver, 5).until(
                EC.presence_of_element_located((By.ID, "loginForm"))
            )

            login_input = driver.find_element(By.NAME, "login")
            pass_input = driver.find_element(By.NAME, "password")
            puzzle_input = driver.find_element(By.ID, "puzzleOrderInput")

            login_input.clear()
            login_input.send_keys(login)
            pass_input.clear()
            pass_input.send_keys(password)

            # Передаем тестовый токен капчи
            driver.execute_script("arguments[0].value = 'SELENIUM_BYPASS';", puzzle_input)

            driver.find_element(By.CSS_SELECTOR, "#loginForm button[type='submit']").click()
            time.sleep(0.6)

            # Анализируем результат входа
            logout_btns = driver.find_elements(By.CSS_SELECTOR, "a[href*='logout.php']")
            if logout_btns:
                # Успешный вход — определяем выданную роль из шапки
                role_badges = driver.find_elements(By.CLASS_NAME, "badge-role")
                actual_role = role_badges[0].text.strip() if role_badges else "-"
                results.append({
                    "login": login,
                    "role": actual_role,
                    "status": "OK",
                    "comment": "Пользователь зашел, все нормально"
                })
            else:
                # Вход не выполнен — читаем причину из блока ошибки
                err_boxes = driver.find_elements(By.CLASS_NAME, "alert-error")
                err_text = err_boxes[0].text.lower() if err_boxes else ""

                if "заблокирован" in err_text or driver.find_elements(By.CSS_SELECTOR, "a[href*='unblock_request']"):
                    results.append({
                        "login": login,
                        "role": u["expected_role"],
                        "status": "BLOCKED",
                        "comment": "Пользователь в блокировке"
                    })
                elif "неверный пароль" in err_text:
                    results.append({
                        "login": login,
                        "role": u["expected_role"],
                        "status": "WARN",
                        "comment": "Неверный пароль (проверьте пароль в списке)"
                    })
                elif "не существует" in err_text:
                    results.append({
                        "login": login,
                        "role": u["expected_role"],
                        "status": "NOT_FOUND",
                        "comment": "Аккаунт не найден в БД"
                    })
                else:
                    results.append({
                        "login": login,
                        "role": u["expected_role"],
                        "status": "FAIL",
                        "comment": "Не удалось войти (ошибка формы или капчи)"
                    })
    finally:
        driver.quit()

    # Вывод итоговой таблицы в консоль
    print("\n" + "=" * 82)
    print(f"{'№':<3} | {'Логин':<14} | {'Роль':<10} | {'Статус':<9} | {'Результат проверки'}")
    print("-" * 82)
    for idx, r in enumerate(results, start=1):
        print(f"{idx:<3} | {r['login']:<14} | {r['role']:<10} | {r['status']:<9} | {r['comment']}")
    print("=" * 82 + "\n")


# Поддержка запуска как через pytest -s, так и напрямую через python tests/test_portal.py
def test_all_users_login_audit():
    run_auth_audit()


if __name__ == "__main__":
    run_auth_audit()