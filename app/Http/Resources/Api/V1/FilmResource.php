<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

/** @mixin \App\Models\Film */
class FilmResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => (int) $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => (int) $this->age,
            'link_img' => $this->link_img ?: null,
            'link_kinopoisk' => $this->link_kinopoisk ?: null,
            'link_video' => $this->link_video,
            'created_at' => self::iso($this->created_at),
            'country' => [
                'id' => $this->country->id,
                'name' => $this->country->name,
            ],
            'categories' => $this->categories
                ->map(fn ($category) => ['id' => $category->id, 'name' => $category->name])
                ->values()
                ->all(),
            'ratingAvg' => round((float) ($this->ratings_avg_ball ?? 0), 1),
            'reviewCount' => (int) ($this->reviews_count ?? 0),
        ];
    }
}
