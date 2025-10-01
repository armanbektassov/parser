# Parser

CSV парсер для импорта данных тикеров.  Зависимости у парсера только через интерфейсы, которые лежат в папке Infrastructure. Логика обновление eod перенесена в Event, Listener унесен в Stubs, чтобы не было зависимостей от существующих классов.

## Установка

```bash
composer install
```

## Запуск

```bash
# Импорт данных за вчера
php src/Infrastructure/Console/ImportCommand.php

# Импорт за конкретную дату
php src/Infrastructure/Console/ImportCommand.php 2024-01-15
```

## Тесты

```bash
composer test
```
