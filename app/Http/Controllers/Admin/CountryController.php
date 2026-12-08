<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Список стран.
     */
    public function index()
    {
        $countries = Country::withCount('films')->orderBy('name')->get();

        return view('admin.countries.index', compact('countries'));
    }

    /**
     * Форма добавления страны.
     */
    public function create()
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    /**
     * Сохранение новой страны.
     */
    public function store(Request $request)
    {
        Country::create($this->validateData($request));

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена');
    }

    /**
     * Форма изменения страны.
     */
    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    /**
     * Сохранение изменений страны.
     */
    public function update(Request $request, Country $country)
    {
        $country->update($this->validateData($request, $country));

        return redirect()->route('admin.countries.index')->with('success', 'Страна изменена');
    }

    /**
     * Удаление страны.
     */
    public function destroy(Country $country)
    {
        // у фильма страна обязательна, поэтому страну с фильмами удалить нельзя
        if ($country->films()->withTrashed()->exists()) {
            return back()->with('error', 'Нельзя удалить страну, к которой привязаны фильмы');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена');
    }

    private function validateData(Request $request, ?Country $country = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name' . ($country ? ',' . $country->id : '')],
        ], [
            'name.required' => 'Введите название страны',
            'name.max' => 'Название не длиннее 50 символов',
            'name.unique' => 'Такая страна уже есть',
        ]);
    }
}
