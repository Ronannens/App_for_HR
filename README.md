Веб-приложение для HR.
Стек: PHP 8.1+ (без фреймворков и Composer), SQLite, html + css.


Для запуска нужен PHP 8.1+ с расширением "pdo_sqlite" и "mbstring".

Запуск:
1. Создать БД и загрузить тестовые данные(делается один раз перед первым запуском или после пересоздания БД)
php database/migrate.php --seed

2. Запустить встроенный сервер
php -S localhost:8080 -t public

Открыть: http://localhost:8000

Пересоздать БД с нуля: php database/migrate.php --fresh --seed
