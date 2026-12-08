<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Список фильмов с фильтрами по стране и жанру и пагинацией.
     */
    public function index(Request $request)
    {
        $films = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->when($request->filled('country_id'), function ($query) use ($request) {
                $query->where('country_id', $request->integer('country_id'));
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->whereHas('categories', function ($q) use ($request) {
                    $q->where('categories.id', $request->integer('category_id'));
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString(); // фильтры сохраняются при переходе по страницам

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Просмотр одного фильма.
     */
    public function show(Film $film)
    {
        $film->load(['country', 'categories'])
            ->loadCount(['reviews', 'ratings'])
            ->loadAvg('ratings', 'ball');

        return view('admin.films.show', compact('film'));
    }

    /**
     * Форма добавления фильма.
     */
    public function create()
    {
        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    /**
     * Сохранение нового фильма.
     */
    public function store(Request $request)
    {
        $film = Film::create($this->validateData($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм добавлен');
    }

    /**
     * Форма изменения фильма.
     */
    public function edit(Film $film)
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    /**
     * Сохранение изменений фильма.
     */
    public function update(Request $request, Film $film)
    {
        $film->update($this->validateData($request));

        return redirect()->route('admin.films.show', $film)->with('success', 'Фильм изменён');
    }

    /**
     * Удаление фильма (мягкое, SoftDeletes).
     */
    public function destroy(Film $film)
    {
        $film->delete();

        return redirect()->route('admin.films.index')->with('success', 'Фильм удалён');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:' . (date('Y') + 5)],
            'age' => ['required', 'integer', 'min:0', 'max:21'],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ], [
            'required' => 'Поле обязательно для заполнения',
            'integer' => 'Нужно целое число',
            'url' => 'Нужна корректная ссылка (https://...)',
            'country_id.exists' => 'Страна не найдена',
            'duration.min' => 'Длительность должна быть больше 0',
            'year_of_issue.min' => 'Год не раньше 1901',
            'year_of_issue.max' => 'Слишком большой год',
            'age.max' => 'Возраст не больше 21',
        ]);
    }
}
