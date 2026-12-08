# Kinotower — админ-панель на Laravel 12

Админка онлайн-кинотеатра Kinotower. Ниже описано, что сделано в каждом задании и какими командами.

**Вход в админку:** http://127.0.0.1:8000/admin
**Логин:** `admin@kinotower.ru` **Пароль:** `admin123`

---

## Быстрый запуск

```bash
composer install              # если нет папки vendor
cp .env.example .env          # если нет файла .env
php artisan key:generate      # если в .env пустой APP_KEY
# создать БД kinotower в MySQL (phpMyAdmin или CREATE DATABASE kinotower;)
php artisan migrate:fresh --seed
php artisan serve
```

---

## Задание 1. Установка Laravel

1. Установка (уже сделана): `composer create-project laravel/laravel kinotower`
2. Создать базу данных `kinotower` (в MySQL: `CREATE DATABASE kinotower;`).
3. Указать подключение в `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=mysql-8.4
   DB_PORT=3306
   DB_DATABASE=kinotower
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Выполнить миграции по умолчанию: `php artisan migrate`
5. Запустить сервер: `php artisan serve` → http://127.0.0.1:8000

## Задание 2. Миграции

Команда для создания миграции: `php artisan make:migration create_<таблица>_table`

| Файл | Таблица |
|---|---|
| `0000_00_00_000001_create_genders_table.php` | genders |
| `0000_00_00_000002_create_countries_table.php` | countries |
| `0001_01_01_000000_create_users_table.php` (изменена стандартная) | users |
| `2025_04_01_000001_create_categories_table.php` | categories |
| `2025_04_01_000002_create_films_table.php` | films |
| `2025_04_01_000003_create_category_films_table.php` | category_films |
| `2025_04_01_000004_create_reviews_table.php` | reviews |
| `2025_04_01_000005_create_ratings_table.php` | ratings |

> **Важно:** `users` ссылается на `genders`, поэтому миграция `genders` названа с датой `0000_00_00`: так она выполняется раньше `users`.

Соответствие типов из ТЗ методам Laravel:
- `bigint PK autoincrement` → `$table->id()`
- `bigint Foreign key` → `$table->foreignId('x_id')->constrained('table')`; если поле NULL, добавляется `->nullable()`
- `varchar 150` → `$table->string('name', 150)`
- `smallint UNSIGNED` → `unsignedSmallInteger`, `tinyint UNSIGNED` → `unsignedTinyInteger`
- `year` → `$table->year()`, `text` → `$table->text()`
- `created_at/updated_at` → `$table->timestamps()`, `deleted_at` → `$table->softDeletes()`

Запуск: `php artisan migrate:fresh`

## Задание 3. Сиды и фабрики

```bash
php artisan make:factory GenderFactory
php artisan make:factory CountryFactory
php artisan make:factory CategoryFactory
php artisan make:seeder GenderSeeder
php artisan make:seeder CountrySeeder
php artisan make:seeder CategorySeeder
```

- `GenderSeeder` добавляет «Мужской» и «Женский».
- `CountrySeeder` добавляет 5 стран вручную и 5 через фабрику.
- `CategorySeeder` создаёт корневые «Фильмы» и «Сериалы» с подкатегориями (`parent_id`) и ещё 3 категории через фабрику.
- Все сиды вызываются из `DatabaseSeeder`.

Запуск: `php artisan db:seed`

## Задание 4. Модели и отношения

Команда: `php artisan make:model Film` и так далее для каждой таблицы.

| Модель | SoftDeletes | Отношения |
|---|---|---|
| Gender | — | `users()` hasMany |
| Country | — | `films()` hasMany |
| Category | ✔ | `parent()` belongsTo, `children()` hasMany, `films()` belongsToMany |
| User | ✔ | `gender()` belongsTo, `reviews()`, `ratings()` hasMany |
| Film | ✔ | `country()` belongsTo, `categories()` belongsToMany, `reviews()`, `ratings()` hasMany |
| Review | ✔ | `film()`, `user()` belongsTo |
| Rating | — | `film()`, `user()` belongsTo |
| CategoryFilm | — | модель промежуточной таблицы |

- Таблицы без `created_at/updated_at` (genders, countries, categories, category_films) помечены `public $timestamps = false;`.
- У каждой модели заполнен `$fillable`.
- `UserFactory` переделана под поле `fio` вместо `name`.

## Задание 5. Шаблон AdminLTE

1. Файлы AdminLTE 3.2 (css, js, иконки Font Awesome, jQuery, Bootstrap 4) лежат в `public/adminlte/`.
2. Blade-шаблоны:
   - `resources/views/admin/layouts/app.blade.php` — общий layout админки
   - `resources/views/admin/partials/navbar.blade.php` — верхняя панель с кнопкой «Выход»
   - `resources/views/admin/partials/sidebar.blade.php` — боковое меню
   - `resources/views/admin/index.blade.php` — главная страница со статистикой
   - `resources/views/admin/auth/login.blade.php` — страница входа
3. Стили и скрипты подключены через `{{ asset('adminlte/...') }}`.

## Задание 6. Аутентификация

1. **Таблица admins:** `php artisan make:model Admin -mf` создаёт модель, миграцию и фабрику. Поля: name, email, password, remember_token, timestamps.
2. **Модель Admin** наследует `Illuminate\Foundation\Auth\User as Authenticatable`. Пароль хешируется через cast `'password' => 'hashed'`.
3. **Админ по умолчанию** создаётся в `AdminSeeder` (`php artisan make:seeder AdminSeeder`) и подключён в `DatabaseSeeder`.
4. **config/auth.php:** добавлены гард `admin` (driver session, provider admins) и провайдер `admins` (eloquent, `App\Models\Admin`).
5. **RouteServiceProvider** создан в `app/Providers` и зарегистрирован в `bootstrap/providers.php`.
6. **Группа посредников `admin`** добавлена в `bootstrap/app.php`. Там же настроены:
   - `redirectGuestsTo`: гостя отправляет на `/admin/login`
   - `redirectUsersTo`: вошедшего админа со страницы входа отправляет на `/admin`
7. **Контроллеры:**
   - `php artisan make:controller Admin/AuthController`, методы `index` (форма), `login` (вход), `logout` (выход)
   - `Admin/DashboardController` — главная страница
8. **Маршруты** в `routes/admin.php` (префикс `/admin` задаёт RouteServiceProvider):

   | Метод | URL | Имя | Посредник |
   |---|---|---|---|
   | GET | /admin/login | admin.login.form | guest:admin |
   | POST | /admin/login | admin.login | guest:admin |
   | GET | /admin | admin.home | auth:admin |
   | POST | /admin/logout | admin.logout | auth:admin |

9. **Логика входа:** валидация, затем `Auth::guard('admin')->attempt($credentials, $remember)` и `session()->regenerate()`. При ошибке форма показывает «Неверный email или пароль».
   **Выход:** `Auth::guard('admin')->logout()`, затем `invalidate()` и `regenerateToken()`.

Проверка: `php artisan migrate:fresh --seed && php artisan serve`, затем открыть http://127.0.0.1:8000/admin.

---

# CRUD-интерфейсы админки

Все маршруты ниже лежат в `routes/admin.php` внутри группы `auth:admin` и `Route::name('admin.')`, поэтому их адреса начинаются с `/admin`, а имена — с `admin.`. Контроллеры находятся в `app/Http/Controllers/Admin`, шаблоны — в `resources/views/admin`.

Общее:
- Сообщения об успехе и ошибке (`session('success')`, `session('error')`) выводит layout.
- Пагинация в стиле Bootstrap 4: `Paginator::useBootstrapFour()` в `AppServiceProvider`.
- Пункты бокового меню ведут на новые страницы и подсвечиваются через `request()->routeIs(...)`.
- Демо-данные (25 фильмов, 8 пользователей, отзывы и оценки, 2 удалённых пользователя):
  `php artisan db:seed --class=DemoSeeder`

## Задание 1. Страны

`php artisan make:controller Admin/CountryController --resource --model=Country`

```php
Route::resource('countries', CountryController::class)->except(['show']);
```

| Экшен | Что делает | Шаблон |
|---|---|---|
| index | список стран с числом фильмов | `countries/index.blade.php` |
| create / edit | одна форма для добавления и изменения | `countries/form.blade.php` |
| store / update | валидация (обязательно, до 50 символов, уникально) и сохранение | — |
| destroy | удаление; страну с фильмами удалить нельзя, потому что `country_id` у фильма обязателен | — |

## Задание 2. Жанры

`php artisan make:controller Admin/CategoryController --resource --model=Category`

```php
Route::resource('categories', CategoryController::class)->except(['show']);
```

- В списке видно родительский жанр и число фильмов.
- В форме есть выбор родительского жанра (`parent_id`). Жанр нельзя сделать родителем самому себе.
- Удаление мягкое (`SoftDeletes`). Жанр с дочерними жанрами удалить нельзя.

## Задание 3. Фильмы

`php artisan make:controller Admin/FilmController --resource --model=Film`

```php
Route::resource('films', FilmController::class);
```

| Экшен | Что делает | Шаблон |
|---|---|---|
| index | список с фильтрами `?country_id=` и `?category_id=` (через `whereHas`), по 10 на страницу; `withQueryString()` сохраняет фильтр при переходе по страницам | `films/index.blade.php` |
| show | детали фильма: страна, жанры, средний балл, число отзывов и оценок, ссылки | `films/show.blade.php` |
| create / edit | общая форма | `films/form.blade.php` |
| store / update | валидация всех полей (ссылки через правило `url`) | — |
| destroy | мягкое удаление | — |

## Задание 4. Жанры фильма

`php artisan make:controller Admin/CategoryFilmController --resource`

```php
Route::resource('films.categories', CategoryFilmController::class)
    ->only(['index', 'create', 'store', 'destroy']);
```

Это вложенный ресурс: `/admin/films/{film}/categories`.
- index показывает жанры фильма (`films/categories/index.blade.php`).
- create выводит форму со списком жанров, которых у фильма ещё нет (`films/categories/create.blade.php`).
- store добавляет связь через `$film->categories()->attach()`. Повторно добавить тот же жанр не даёт правило `unique` по `category_films`.
- destroy убирает связь через `detach()`. Сам жанр при этом не удаляется.

## Задание 5. Пользователи

`php artisan make:controller Admin/UserController`

| Метод | URL | Имя | Экшен |
|---|---|---|---|
| GET | /admin/users | admin.users.index | index |
| DELETE | /admin/users/{user} | admin.users.destroy | destroy |
| PATCH | /admin/users/{user}/restore | admin.users.restore | restore |

- Переключатель на странице: «Активные», «Удалённые» (`?status=deleted`, `onlyTrashed()`) и «Все» (`?status=all`, `withTrashed()`).
- Удаление мягкое. Маршрут восстановления помечен `->withTrashed()`, поэтому привязка модели находит и удалённого пользователя, после чего вызывается `$user->restore()`.

## Задание 6. Отзывы

`php artisan make:controller Admin/ReviewFilmController`

| Метод | URL | Имя | Экшен |
|---|---|---|---|
| GET | /admin/reviews | admin.reviews.index | index |
| PATCH | /admin/reviews/{review}/approved | admin.reviews.approved | approved |
| DELETE | /admin/reviews/{review} | admin.reviews.destroy | destroy |

- Без параметров страница показывает все отзывы. С `?film_id=` показывает отзывы выбранного фильма. Есть и фильтр по статусу `?approved=0|1`.
- `approved` ставит `is_approved = 1`. Кнопка видна только у неодобренных отзывов.
- Удаление мягкое.
- Со страницы фильма есть ссылка на его отзывы.

## Задание 7. Оценки

`php artisan make:controller Admin/RatingFilmController`

| Метод | URL | Имя | Экшен |
|---|---|---|---|
| GET | /admin/ratings | admin.ratings.index | index |
| DELETE | /admin/ratings/{rating} | admin.ratings.destroy | destroy |

- Без параметров страница показывает все оценки. С `?film_id=` показывает оценки выбранного фильма. Вверху выводятся количество оценок и средний балл.
- destroy удаляет оценку.

---

## Отправка на GitHub

1. На github.com создать **публичный** репозиторий `kinotower`, без README.
2. В папке проекта выполнить:
   ```bash
   git add .
   git commit -m "Kinotower admin"
   git branch -M main
   git remote add origin https://github.com/ВАШ_ЛОГИН/kinotower.git
   git push -u origin main
   ```
3. Ссылку на репозиторий прикрепить как ответ.
