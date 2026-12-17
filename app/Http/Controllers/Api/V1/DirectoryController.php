<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\Api\V1\CategoryResource;
use App\Http\Resources\Api\V1\CountryResource;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

class DirectoryController extends ApiController
{
    /** GET /api/v1/categories */
    public function categories(): JsonResponse
    {
        $categories = Category::query()
            ->with('parent')
            ->withCount('films')
            ->orderBy('id')
            ->get();

        return response()->json(['categories' => CategoryResource::collection($categories)->resolve()]);
    }

    /** GET /api/v1/countries */
    public function countries(): JsonResponse
    {
        $countries = Country::query()->withCount('films')->orderBy('id')->get();

        return response()->json(['countries' => CountryResource::collection($countries)->resolve()]);
    }

    /** GET /api/v1/genders */
    public function genders(): JsonResponse
    {
        $genders = Gender::query()->orderBy('id')->get(['id', 'name']);

        return response()->json([
            'genders' => $genders->map(fn (Gender $g) => ['id' => $g->id, 'name' => $g->name])->all(),
        ]);
    }
}
