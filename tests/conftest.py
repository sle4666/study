# tests/conftest.py
import pytest
from selenium import webdriver
from selenium.webdriver.chrome.options import Options

BASE_URL = "http://localhost/sosnin"

@pytest.fixture(scope="session")
def base_url():
    return BASE_URL

@pytest.fixture(scope="function")
def driver():
    chrome_options = Options()
    # Фоновый запуск без окна
    chrome_options.add_argument("--headless=new")
    chrome_options.add_argument("--disable-gpu")
    chrome_options.add_argument("--no-sandbox")
    chrome_options.add_argument("--disable-dev-shm-usage")
    chrome_options.add_argument("--window-size=1920,1080")
    # Отключаем логирование Chrome в консоль, чтобы не ломать вывод
    chrome_options.add_argument("--log-level=3")

    # Selenium 4+ сам автоматически найдет и применит нужный драйвер:
    driver = webdriver.Chrome(options=chrome_options)
    driver.implicitly_wait(5)

    yield driver
    driver.quit()