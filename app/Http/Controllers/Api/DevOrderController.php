<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrackingResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevOrderController extends Controller
{
    public function advance(Request $request, Order $order): JsonResponse
    {
        if (! $this->allowDevAccess($request)) {
            return response()->json([
                'message' => 'Dev access denied.',
                'code' => 'DEV_ACCESS_DENIED',
            ], 403);
        }

        $order->load(['delivery.driver', 'payment']);

        if (! $order->delivery) {
            return response()->json([
                'message' => 'Delivery not found for order.',
                'code' => 'DELIVERY_NOT_FOUND',
            ], 404);
        }

        $deliveryStatuses = ['assigned', 'on_the_way', 'delivered'];
        $currentIndex = array_search($order->delivery->delivery_status, $deliveryStatuses, true);
        $nextIndex = $currentIndex === false ? 0 : min($currentIndex + 1, count($deliveryStatuses) - 1);
        $nextStatus = $deliveryStatuses[$nextIndex];

        $result = DB::transaction(function () use ($order, $nextStatus): Order {
            $delivery = $order->delivery;
            $driver = $delivery->driver;

            $etaMinutes = max(0, (int) $delivery->eta_minutes - 5);
            $estimatedTime = now()->addMinutes($etaMinutes);
            $latDelta = mt_rand(-5, 5) / 10000;
            $lngDelta = mt_rand(-5, 5) / 10000;

            $newLat = ($delivery->driver_lat ?? 0) + $latDelta;
            $newLng = ($delivery->driver_lng ?? 0) + $lngDelta;

            $delivery->update([
                'delivery_status' => $nextStatus,
                'eta_minutes' => $etaMinutes,
                'estimated_time' => $estimatedTime,
                'actual_time' => $nextStatus === 'delivered' ? now() : $delivery->actual_time,
                'driver_lat' => $newLat,
                'driver_lng' => $newLng,
            ]);

            if ($driver) {
                $driver->update([
                    'driver_lat' => $newLat,
                    'driver_lng' => $newLng,
                    'is_available' => $nextStatus === 'delivered',
                    'availability_status' => $nextStatus === 'delivered' ? 'available' : 'unavailable',
                ]);
            }

            if ($nextStatus === 'delivered') {
                $order->update([
                    'status' => 'delivered',
                ]);

                $order->payment?->update([
                    'payment_status' => 'paid',
                    'paid_at' => $order->payment?->paid_at ?? now(),
                ]);
            }

            return $order->refresh()->load(['delivery.driver']);
        });

        return response()->json([
            'data' => new TrackingResource($result),
        ]);
    }

    private function allowDevAccess(Request $request): bool
    {
        if (app()->environment('local')) {
            return true;
        }

        $devKey = env('DEV_KEY');

        return $devKey && $request->header('X-DEV-KEY') === $devKey;
    }
}
