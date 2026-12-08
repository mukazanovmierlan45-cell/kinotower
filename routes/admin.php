<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CategoryFilmController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FilmController;
use App\Http\Controllers\Admin\RatingFilmController;
use App\Http\Controllers\Admin\ReviewFilmController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Доступно только гостям (не вошедшим админам)
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login');
});

// Доступно только вошедшим админам
Route::middleware('auth:admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // все имена маршрутов ниже начинаются с "admin."
    Route::name('admin.')->group(function () {
        // Задание 1. Страны (show не нужен)
        Route::resource('countries', CountryController::class)->except(['show']);

        // Задание 2. Жанры (show не нужен)
        Route::resource('categories', CategoryController::class)->except(['show']);

        // Задание 3. Фильмы (все 7 экшенов)
        Route::resource('films', FilmController::class);

        // Задание 4. Жанры фильма: /admin/films/{film}/categories
        Route::resource('films.categories', CategoryFilmController::class)
            ->only(['index', 'create', 'store', 'destroy']);

        // Задание 5. Пользователи
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::patch('users/{user}/restore', [UserController::class, 'restore'])
            ->withTrashed()
            ->name('users.restore');

        // Задание 6. Отзывы
        Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
        Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
        Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

        // Задание 7. Оценки
        Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
        Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
    });
});
