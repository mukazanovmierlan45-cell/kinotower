<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class FilmIndexRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'size' => ['sometimes', 'integer', 'min:1', 'max:1000'],
            'sortBy' => ['sometimes', Rule::in(['name', 'year', 'rating'])],
            'sortDir' => ['sometimes', Rule::in(['asc', 'desc'])],
            'category' => ['sometimes', 'integer', 'min:0'],
            'country' => ['sometimes', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:150'],
        ];
    }

    /** Параметры с подставленными значениями по умолчанию из спецификации. */
    public function filters(): array
    {
        $data = $this->validated();

        return [
            'page' => (int) ($data['page'] ?? 1),
            'size' => (int) ($data['size'] ?? 10),
            'sortBy' => $data['sortBy'] ?? 'name',
            'sortDir' => $data['sortDir'] ?? 'asc',
            'category' => (int) ($data['category'] ?? 0),
            'country' => (int) ($data['country'] ?? 0),
            'search' => isset($data['search']) && trim($data['search']) !== '' ? trim($data['search']) : null,
        ];
    }
}
