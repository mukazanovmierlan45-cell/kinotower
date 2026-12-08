<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Список жанров.
     */
    public function index()
    {
        $categories = Category::with('parent')->withCount('films')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Форма добавления жанра.
     */
    public function create()
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Сохранение нового жанра.
     */
    public function store(Request $request)
    {
        Category::create($this->validateData($request));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен');
    }

    /**
     * Форма изменения жанра.
     */
    public function edit(Category $category)
    {
        // сам жанр нельзя выбрать своим родителем
        $parents = Category::where('id', '!=', $category->id)->orderBy('name')->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    /**
     * Сохранение изменений жанра.
     */
    public function update(Request $request, Category $category)
    {
        $category->update($this->validateData($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр изменён');
    }

    /**
     * Удаление жанра (мягкое, SoftDeletes).
     */
    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Сначала удалите или перенесите дочерние жанры');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён');
    }

    private function validateData(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($category ? [$category->id] : []),
            ],
        ], [
            'name.required' => 'Введите название жанра',
            'name.max' => 'Название не длиннее 150 символов',
            'parent_id.exists' => 'Родительский жанр не найден',
            'parent_id.not_in' => 'Жанр не может быть родителем сам себе',
        ]);
    }
}
