<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use Illuminate\Http\Request;

abstract class ApiController extends Controller
{
    /** Фильм по id или 404 «Film not found». */
    protected function findFilm(string $id): Film
    {
        $film = ctype_digit($id) ? Film::find((int) $id) : null;
        abort_unless($film, 404, 'Film not found');

        return $film;
    }

    /**
     * Пользователь из URL должен существовать (иначе 404 «User not found»)
     * и совпадать с владельцем токена (иначе 403 — чужие данные недоступны).
     */
    protected function owner(Request $request, string $id): User
    {
        $user = ctype_digit($id) ? User::find((int) $id) : null;
        abort_unless($user, 404, 'User not found');
        abort_unless($request->user()->is($user), 403, 'Forbidden');

        return $user;
    }
}
