<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\UpdateProfileRequest;
use App\Http\Resources\Api\V1\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class UserController extends ApiController
{
    /** GET /api/v1/users/{id} */
    public function show(Request $request, string $id): UserResource
    {
        $user = $this->owner($request, $id);
        $user->load('gender')->loadCount(['reviews', 'ratings']);

        return new UserResource($user);
    }

    /** PUT /api/v1/users */
    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    /** DELETE /api/v1/users — мягкое удаление аккаунта и отзыв всех его токенов. */
    public function destroy(Request $request): Response
    {
        $user = $request->user();

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->delete();
        });

        return response()->noContent();
    }
}
