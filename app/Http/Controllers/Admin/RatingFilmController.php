<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingFilmController extends Controller
{
    /**
     * Список всех оценок или оценок выбранного фильма (?film_id=).
     */
    public function index(Request $request)
    {
        $film = $request->filled('film_id') ? Film::find($request->integer('film_id')) : null;

        $query = Rating::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id));

        // средний балл считаем до пагинации, по всей выборке
        $average = (clone $query)->avg('ball');

        $ratings = $query->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ratings.index', [
            'ratings' => $ratings,
            'average' => $average,
            'film' => $film,
            'films' => Film::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Удаление оценки.
     */
    public function destroy(Rating $rating)
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}
