WEATHER APP - ПОГОДНИЙ ЗАСТОСУНОК

Веб-застосунок для відображення погоди з динамічним оформленням. 
ООП, інтерфейси, патерн Strategy.

ФУНКЦІЇ
-------
- Відображення температури (C та F)
- Тип погоди: Sunny, Cloudy, Snowy, Stormy
- Динамічний фон та ікони залежно від погоди
- Конвертація з Кельвінів
- Різні джерела даних (API, Random, Test)

СТРУКТУРА
---------
program/
  index.php             - Головний файл
  inc/autoload.inc.php  - Автозавантаження класів
  src/Weather/
    WeatherProviderInterface.php - Інтерфейс провайдерів
    ApiWeatherProvider.php       - Реальні дані
    RandomWeatherProvider.php    - Випадкові дані
    TestWeatherProvider.php      - Тестові дані
    WeatherData.php              - Модель даних
    TemperatureConverter.php     - Конвертер температур
  images/               - SVG фони та ікони (sunny, cloudy, snowy, stormy)
  views/                - Шаблони
  styles/               - CSS

ТИПИ ПОГОДИ
-----------
Sunny  - Сонячно (жовто-помаранчевий фон)
Cloudy - Хмарно (сірий фон)
Snowy  - Сніжно (блакитно-білий фон)
Stormy - Шторм (темний фон)

КОНВЕРТАЦІЯ ТЕМПЕРАТУР
----------------------
Кельвін в Цельсій: C = K - 273.15
Цельсій в Фаренгейт: F = C * 9/5 + 32

