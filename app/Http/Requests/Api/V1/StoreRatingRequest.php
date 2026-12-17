<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class StoreRatingRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->withoutTrashed()],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }
}
