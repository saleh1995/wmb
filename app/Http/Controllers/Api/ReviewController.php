<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request): JsonResponse
    {
        $data = $request->validated();
        $order = Order::findOrFail($data['order_id']);

        if ($order->user_id !== $request->user()->id) {
            throw new AuthorizationException();
        }

        if ($order->status !== 'delivered') {
            return response()->json([
                'message' => 'Order must be delivered before reviewing.',
                'code' => 'ORDER_NOT_DELIVERED',
            ], 422);
        }

        if ((int) $order->restaurant_id !== (int) $data['restaurant_id']) {
            return response()->json([
                'message' => 'Restaurant does not match the order.',
                'code' => 'RESTAURANT_MISMATCH',
            ], 422);
        }

        if (Review::where('order_id', $order->id)->exists()) {
            return response()->json([
                'message' => 'Review already submitted for this order.',
                'code' => 'REVIEW_EXISTS',
            ], 409);
        }

        $cooldownCutoff = Carbon::now()->subMinutes(10);
        $recentReview = Review::where('user_id', $request->user()->id)
            ->where('created_at', '>=', $cooldownCutoff)
            ->latest('created_at')
            ->first();

        if ($recentReview) {
            return response()->json([
                'message' => 'Please wait 10 minutes before submitting another review.',
                'code' => 'REVIEW_COOLDOWN',
            ], 429);
        }

        $review = Review::create([
            'user_id' => $request->user()->id,
            'order_id' => $order->id,
            'restaurant_id' => $data['restaurant_id'],
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        $averageRating = Review::where('restaurant_id', $order->restaurant_id)->avg('rating');
        $order->restaurant()->update([
            'rating' => $averageRating ? round((float) $averageRating, 2) : 0,
        ]);

        return response()->json([
            'data' => new ReviewResource($review),
        ], 201);
    }
}
