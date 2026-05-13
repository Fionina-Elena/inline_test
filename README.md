# Тестовое задание INLINE

## Описание
Поиск записей блога по тексту комментариев.

## Структура проекта
- `database.sql` - схема БД (MySQL)
- `import.php` - скрипт загрузки данных в БД
- `index.php` - точка входа
- `handler.php` - логика поиска
- `view.php` - HTML шаблон
- `db.php` - подключение к БД
- `posts.json`, `comments.json` - исходные данные

## Запуск
1. Создать базу данных: `mysql -u root -p < database.sql`
2. Вывести в консоль надпись: `php import.php`
3. Открыть в браузере: `http://ваш-домен/index.php`

## Требования
- PHP >= 8.1
- MySQL