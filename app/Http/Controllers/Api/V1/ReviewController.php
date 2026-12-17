<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreReviewRequest;
use App\Http\Resources\Api\V1\UserReviewResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReviewController extends ApiController
{
    /** GET /api/v1/users/{user-id}/reviews */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->owner($request, $userId);

        $reviews = $user->reviews()
            ->with('film')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json(['reviews' => UserReviewResource::collection($reviews)->resolve()]);
    }

    /** POST /api/v1/users/{user-id}/reviews — отзыв уходит на модерацию (is_approved = 0). */
    public function store(StoreReviewRequest $request, string $userId): JsonResponse
    {
        $user = $this->owner($request, $userId);

        $review = $user->reviews()->create([
            ...$request->validated(),
            'is_approved' => 0,
        ]);

        return (new UserReviewResource($review->fresh('film')))->response()->setStatusCode(201);
    }

    /** DELETE /api/v1/users/{user-id}/reviews/{id} */
    public function destroy(Request $request, string $userId, string $id): Response
    {
        $user = $this->owner($request, $userId);

        $review = ctype_digit($id) ? $user->reviews()->find((int) $id) : null;
        abort_unless($review, 404, 'Review not found');

        $review->delete();

        return response()->noContent();
    }
}
