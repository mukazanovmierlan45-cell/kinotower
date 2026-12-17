<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\SigninRequest;
use App\Http\Requests\Api\V1\SignupRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends ApiController
{
    /** POST /api/v1/auth/signup */
    public function signup(SignupRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        return $this->tokenResponse($user, 201);
    }

    /** POST /api/v1/auth/signin */
    public function signin(SigninRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        return $this->tokenResponse($user, 200);
    }

    /** POST /api/v1/auth/signout — удаляет только текущий токен. */
    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['status' => 'success']);
    }

    private function tokenResponse(User $user, int $status): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ], $status);
    }
}
