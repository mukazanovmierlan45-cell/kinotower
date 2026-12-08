<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewFilmController extends Controller
{
    /**
     * Список всех отзывов или отзывов выбранного фильма (?film_id=).
     */
    public function index(Request $request)
    {
        $film = $request->filled('film_id') ? Film::find($request->integer('film_id')) : null;

        $reviews = Review::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->when($request->query('approved') === '0', fn ($q) => $q->where('is_approved', 0))
            ->when($request->query('approved') === '1', fn ($q) => $q->where('is_approved', 1))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'film' => $film,
            'films' => Film::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Одобрение отзыва.
     */
    public function approved(Review $review)
    {
        $review->update(['is_approved' => 1]);

        return back()->with('success', 'Отзыв одобрен');
    }

    /**
     * Удаление отзыва (мягкое, SoftDeletes).
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}
