<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class UpdateProfileRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required', 'string', 'email', 'min:4', 'max:50',
                Rule::unique('users', 'email')->withoutTrashed()->ignore($this->user()?->id),
            ],
            'birthday' => ['required', 'date_format:Y-m-d', 'before:today'],
            'gender_id' => ['required', 'integer', Rule::exists('genders', 'id')],
        ];
    }
}
