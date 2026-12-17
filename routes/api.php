<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DirectoryController;
use App\Http\Controllers\Api\V1\FilmController;
use App\Http\Controllers\Api\V1\RatingController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function () {
    // Открытые эндпоинты
    Route::get('films', [FilmController::class, 'index'])->name('films.index');
    Route::get('films/{id}', [FilmController::class, 'show'])->name('films.show');
    Route::get('films/{id}/reviews', [FilmController::class, 'reviews'])->name('films.reviews');

    Route::get('categories', [DirectoryController::class, 'categories'])->name('categories');
    Route::get('countries', [DirectoryController::class, 'countries'])->name('countries');
    Route::get('genders', [DirectoryController::class, 'genders'])->name('genders');

    Route::middleware('throttle:api-auth')->group(function () {
        Route::post('auth/signup', [AuthController::class, 'signup'])->name('auth.signup');
        Route::post('auth/signin', [AuthController::class, 'signin'])->name('auth.signin');
    });

    // Закрытые эндпоинты: Authorization: Bearer <token>
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/signout', [AuthController::class, 'signout'])->name('auth.signout');

        Route::get('users/{id}', [UserController::class, 'show'])->name('users.show');
        Route::put('users', [UserController::class, 'update'])->name('users.update');
        Route::delete('users', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('users/{userId}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::post('users/{userId}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::delete('users/{userId}/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

        Route::get('users/{userId}/ratings', [RatingController::class, 'index'])->name('ratings.index');
        Route::post('users/{userId}/ratings', [RatingController::class, 'store'])->name('ratings.store');
        Route::delete('users/{userId}/ratings/{id}', [RatingController::class, 'destroy'])->name('ratings.destroy');
    });

    Route::fallback(fn () => response()->json(['message' => 'Not found'], 404));
});
