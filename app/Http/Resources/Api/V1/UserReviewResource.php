<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

/** Отзыв в личном списке пользователя. @mixin \App\Models\Review */
class UserReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => [
                'id' => $this->film->id,
                'name' => $this->film->name,
            ],
            'message' => $this->message,
            'is_approved' => (int) $this->is_approved,
            'created_at' => self::iso($this->created_at),
        ];
    }
}
