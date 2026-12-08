<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryFilmController extends Controller
{
    /**
     * Список жанров выбранного фильма.
     */
    public function index(Film $film)
    {
        $categories = $film->categories()->orderBy('name')->get();

        return view('admin.films.categories.index', compact('film', 'categories'));
    }

    /**
     * Форма добавления жанра к фильму.
     */
    public function create(Film $film)
    {
        // показываем только жанры, которых у фильма ещё нет
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.films.categories.create', compact('film', 'categories'));
    }

    /**
     * Добавление жанра к фильму.
     */
    public function store(Request $request, Film $film)
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                // жанр не должен повторяться у одного фильма
                Rule::unique('category_films')->where('film_id', $film->id),
            ],
        ], [
            'category_id.required' => 'Выберите жанр',
            'category_id.exists' => 'Жанр не найден',
            'category_id.unique' => 'Этот жанр уже добавлен к фильму',
        ]);

        $film->categories()->attach($data['category_id']);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр добавлен к фильму');
    }

    /**
     * Удаление жанра у фильма (удаляется только связь, сам жанр остаётся).
     */
    public function destroy(Film $film, Category $category)
    {
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр удалён у фильма');
    }
}
