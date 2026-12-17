<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;

/** @mixin \App\Models\Rating */
class RatingResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => [
                'id' => $this->film->id,
                'name' => $this->film->name,
            ],
            'score' => (int) $this->ball,
            'created_at' => self::iso($this->created_at),
        ];
    }
}
