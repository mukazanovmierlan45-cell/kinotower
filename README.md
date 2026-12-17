# Kinotower — REST API (2 этап)

REST API онлайн-кинотеатра на **Laravel 12**, **PHP 8.2+** и **MySQL**. Аутентификация — Bearer-токены (Laravel Sanctum).
Реализованы все таблицы и все эндпоинты из задания `Задание_kinotower_2_этап_REST_API.pdf`.

## Запуск

```bash
composer install
cp .env.example .env          # в PowerShell: Copy-Item .env.example .env
php artisan key:generate
```

Создайте базу и укажите доступ в `.env` (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
В OSPanel хост MySQL обычно называется `mysql-8.4` или `MySQL-8.0`.

```sql
CREATE DATABASE IF NOT EXISTS kinotower CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed
php artisan serve
```

API доступно по адресу `http://127.0.0.1:8000/api/v1`.
Сиды добавляют полы, страны, жанры (с родительскими), 12 демо-фильмов, оценки, отзывы и трёх пользователей:
`ivanov@ivan.kz`, `petrova@anna.kz`, `serikov@arman.kz`, у всех пароль `password123`.
Сиды можно запускать повторно — дублей не будет.

Тесты (SQLite в памяти, MySQL не нужен):

```bash
php artisan test
```

## Структура

| Что | Где |
| --- | --- |
| Миграции таблиц из PDF | `database/migrations/2026_01_01_*` |
| Модели и связи | `app/Models` (SoftDeletes у User, Category, Film, Review) |
| Маршруты | `routes/api.php` |
| Контроллеры | `app/Http/Controllers/Api/V1` |
| Валидация (Form Request) | `app/Http/Requests/Api/V1` |
| Форматы ответов (Resources) | `app/Http/Resources/Api/V1` |
| JSON-ошибки 401/403/404/422 | `bootstrap/app.php` |
| Сиды и фабрики | `database/seeders`, `database/factories` |
| Тесты | `tests/Feature/ApiTest.php` |
| Коллекция Postman | `docs/kinotower.postman_collection.json` |

## Эндпоинты

Открытые:

| Метод | URL | Ответ |
| --- | --- | --- |
| GET | `/api/v1/films?page&size&sortBy&sortDir&category&country&search` | 200 |
| GET | `/api/v1/films/{id}` | 200 / 404 `Film not found` |
| GET | `/api/v1/films/{film-id}/reviews` | 200 (только одобренные) / 404 |
| GET | `/api/v1/categories` | 200 |
| GET | `/api/v1/countries` | 200 |
| GET | `/api/v1/genders` | 200 |
| POST | `/api/v1/auth/signup` | 201 / 422 |
| POST | `/api/v1/auth/signin` | 200 / 401 `Wrong email or password` |

Закрытые (`Authorization: Bearer <token>`):

| Метод | URL | Ответ |
| --- | --- | --- |
| POST | `/api/v1/auth/signout` | 200 |
| GET | `/api/v1/users/{id}` | 200 / 404 `User not found` |
| PUT | `/api/v1/users` | 200 / 422 |
| DELETE | `/api/v1/users` | 204 |
| GET / POST | `/api/v1/users/{user-id}/reviews` | 200 / 201 / 404 |
| DELETE | `/api/v1/users/{user-id}/reviews/{id}` | 204 / 404 `Review not found` |
| GET / POST | `/api/v1/users/{user-id}/ratings` | 200 / 201 / 401 `Score exist` |
| DELETE | `/api/v1/users/{user-id}/ratings/{id}` | 204 / 404 `Rating not found` |

## Решения там, где PDF допускает трактовку

- **Время** отдаётся в ISO-8601 с миллисекундами в UTC: `2023-01-31T21:59:35.000Z`.
- **ratingAvg** — среднее по оценкам, округлено до 0,1; у фильма без оценок — `0`.
  **reviewCount** — число одобренных отзывов (тех же, что видны в `/films/{id}/reviews`).
- **Сортировка** всегда дополняется сортировкой по `id`, чтобы порядок страниц был стабильным.
  Поиск по названию — подстрока без учёта регистра; символы `%` и `_` ищутся буквально.
- **Фильтр category** отбирает фильмы, у которых есть именно этот жанр.
- **Чужие данные**: `/users/{id}` и вложенные маршруты доступны только владельцу токена.
  Несуществующий пользователь → 404 `User not found`, чужой → 403 `Forbidden`.
- **Без токена** или с неверным токеном → 401 `{"message": "Unauthenticated"}`.
- **Ошибки валидации** → 422 `{"status": "invalid", "message": "...", "errors": {...}}`.
- **Удаление аккаунта** — мягкое (`deleted_at`), все токены пользователя отзываются. Удалённый пользователь не может войти, а его email можно зарегистрировать заново.
- **Удаление отзыва** — мягкое; **удаление оценки** — физическое (в таблице `ratings` нет `deleted_at`).
- **Одна оценка на фильм** обеспечивается и проверкой, и уникальным индексом `(film_id, user_id)`.
- В `signin` правило `unique` из PDF не применяется: при входе email, наоборот, должен существовать.
- Ответ при неверных данных входа — 401, при повторной оценке — 401 (так в PDF).
- Вход и регистрация ограничены 20 запросами в минуту с одного IP.
