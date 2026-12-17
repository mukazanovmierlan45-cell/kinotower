<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\FilmIndexRequest;
use App\Http\Resources\Api\V1\FilmResource;
use App\Http\Resources\Api\V1\FilmReviewResource;
use App\Models\Film;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;

class FilmController extends ApiController
{
    /** GET /api/v1/films */
    public function index(FilmIndexRequest $request): JsonResponse
    {
        $f = $request->filters();

        $query = $this->catalogue()
            ->when($f['category'] > 0, fn (Builder $q) => $q->whereHas(
                'categories', fn (Builder $c) => $c->where('categories.id', $f['category'])
            ))
            ->when($f['country'] > 0, fn (Builder $q) => $q->where('films.country_id', $f['country']))
            ->when($f['search'] !== null, function (Builder $q) use ($f) {
                // %, _ и ! в строке поиска ищутся буквально (одинаково в MySQL и SQLite).
                $needle = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $f['search']);
                $q->whereRaw("films.name LIKE ? ESCAPE '!'", ['%'.$needle.'%']);
            });

        $column = [
            'name' => 'films.name',
            'year' => 'films.year_of_issue',
            'rating' => 'ratings_avg_ball',
        ][$f['sortBy']];

        $films = $query
            ->orderBy($column, $f['sortDir'])
            ->orderBy('films.id')
            ->paginate($f['size'], ['*'], 'page', $f['page']);

        return response()->json([
            'page' => $films->currentPage(),
            'size' => $films->count(),
            'total' => $films->total(),
            'films' => FilmResource::collection($films->getCollection())->resolve($request),
        ]);
    }

    /** GET /api/v1/films/{id} */
    public function show(string $id): FilmResource
    {
        $film = $this->findFilm($id);

        return new FilmResource($this->catalogue()->findOrFail($film->id));
    }

    /** GET /api/v1/films/{film-id}/reviews — только одобренные отзывы. */
    public function reviews(string $id): JsonResponse
    {
        $film = $this->findFilm($id);

        $reviews = $film->reviews()
            ->where('is_approved', 1)
            ->whereHas('user')
            ->with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json(['reviews' => FilmReviewResource::collection($reviews)->resolve()]);
    }

    /** Базовый запрос каталога: страна, жанры, средний балл, число одобренных отзывов. */
    private function catalogue(): Builder
    {
        return Film::query()
            ->with([
                'country',
                'categories' => fn ($q) => $q->orderBy('categories.id'),
            ])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn (Builder $q) => $q->where('is_approved', 1)]);
    }
}
