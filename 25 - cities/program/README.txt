WORLD CITIES - СВІТОВІ МІСТА

Веб-додаток для перегляду та редагування бази даних світових міст. 
Repository Pattern, ООП підхід, CRUD операції.

ФУНКЦІЇ
-------
- Список міст з пагінацією (15 на сторінку)
- Назва, країна, емодзі прапор
- Детальна інформація: координати, населення, ISO коди
- Редагування даних міст

СТРУКТУРА
---------
program/
  index.php              - Список міст
  city.php               - Детальна інформація
  edit.php               - Редагування
  src/WorldCityModel.php - Модель (клас міста)
  src/WorldCityRepository.php - Repository (робота з БД)
  inc/                   - Підключення модулів
  views/layouts/         - Layout
  views/pages/           - В'ю файли
  styles/                - CSS

БАЗА ДАНИХ
----------
Таблиця: world_cities
Поля:
  id          INT PRIMARY KEY AUTO_INCREMENT
  city        VARCHAR(255) NOT NULL
  city_ascii  VARCHAR(255) NOT NULL
  lat         DECIMAL(10,7)
  lng         DECIMAL(10,7)
  country     VARCHAR(255) NOT NULL
  iso2        CHAR(2)
  iso3        CHAR(3)
  admin_name  VARCHAR(255)
  capital     VARCHAR(50)
  population  BIGINT

Індекси: idx_city, idx_country, idx_population
База: cities
Користувач: cities або root
Кодування: utf8mb4

МІСТА
-----
Україна: Київ, Харків, Одеса, Дніпро, Львів, Запоріжжя
Європа: Лондон, Париж, Берлін, Рим, Мадрид, Варшава, Прага
Америка: Нью-Йорк, Лос-Анджелес, Торонто, Мехіко
Азія: Токіо, Сеул, Пекін, Мумбаї
Інші: Сідней

ЕМОДЗІ ПРАПОРИ
--------------
Автоматична генерація на основі ISO-2 коду через Unicode Regional Indicator Symbols
