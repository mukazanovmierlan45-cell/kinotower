<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

/** Одобренный отзыв в списке отзывов фильма. @mixin \App\Models\Review */
class FilmReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'fio' => $this->user->fio,
            ],
            'message' => $this->message,
            'created_at' => self::iso($this->created_at),
        ];
    }
}
