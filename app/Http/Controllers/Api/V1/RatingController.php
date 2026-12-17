<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreRatingRequest;
use App\Http\Resources\Api\V1\RatingResource;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RatingController extends ApiController
{
    /** GET /api/v1/users/{user-id}/ratings */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->owner($request, $userId);

        $ratings = $user->ratings()
            ->with('film')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json(['ratings' => RatingResource::collection($ratings)->resolve()]);
    }

    /** POST /api/v1/users/{user-id}/ratings — одна оценка на фильм. */
    public function store(StoreRatingRequest $request, string $userId): JsonResponse
    {
        $user = $this->owner($request, $userId);
        $data = $request->validated();

        if ($user->ratings()->where('film_id', $data['film_id'])->exists()) {
            return $this->scoreExists();
        }

        try {
            $rating = $user->ratings()->create($data);
        } catch (UniqueConstraintViolationException) {
            // Параллельный запрос успел сохранить оценку раньше.
            return $this->scoreExists();
        }

        return (new RatingResource($rating->fresh('film')))->response()->setStatusCode(201);
    }

    /** DELETE /api/v1/users/{user-id}/ratings/{id} */
    public function destroy(Request $request, string $userId, string $id): Response
    {
        $user = $this->owner($request, $userId);

        $rating = ctype_digit($id) ? $user->ratings()->find((int) $id) : null;
        abort_unless($rating, 404, 'Rating not found');

        $rating->delete();

        return response()->noContent();
    }

    private function scoreExists(): JsonResponse
    {
        return response()->json([
            'status' => 'invalid',
            'message' => 'Score exist',
        ], 401);
    }
}
