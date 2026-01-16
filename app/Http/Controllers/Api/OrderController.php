<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Http\Resources\TrackingResource;
use App\Models\Delivery;
use App\Models\Driver;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Restaurant;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->with(['items.menu', 'restaurant', 'payment', 'delivery.driver', 'review'])
            ->get();

        return response()->json([
            'data' => OrderResource::collection($orders)->resolve(),
        ]);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        $restaurant = Restaurant::findOrFail($data['restaurant_id']);

        $menuIds = collect($data['items'])->pluck('menu_id')->unique()->values();
        $menus = Menu::query()
            ->whereIn('id', $menuIds)
            ->where('restaurant_id', $restaurant->id)
            ->get()
            ->keyBy('id');

        if ($menus->count() !== $menuIds->count()) {
            return response()->json([
                'message' => 'One or more items are invalid for this restaurant.',
                'errors' => [
                    'items' => ['Menu items must belong to the selected restaurant.'],
                ],
                'code' => 'MENU_RESTAURANT_MISMATCH',
            ], 422);
        }

        $result = DB::transaction(function () use ($data, $menus, $restaurant, $request): array {
            $driver = Driver::query()
                ->where('is_available', true)
                ->lockForUpdate()
                ->first();

            if (! $driver) {
                return [
                    'error' => response()->json([
                        'message' => 'No drivers available right now.',
                        'code' => 'NO_DRIVER_AVAILABLE',
                    ], 409),
                ];
            }

            $itemsPayload = [];
            $total = 0;
            $totalQuantity = 0;

            foreach ($data['items'] as $item) {
                $menu = $menus[$item['menu_id']];
                $unitPrice = (float) $menu->price;
                $quantity = (int) $item['quantity'];

                $total += $unitPrice * $quantity;
                $totalQuantity += $quantity;

                $itemsPayload[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'customization_selected' => $item['customization'] ?? null,
                ];
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'restaurant_id' => $restaurant->id,
                'address' => $data['address'],
                'status' => 'confirmed',
                'total_amount' => $total,
            ]);

            $order->items()->createMany($itemsPayload);

            $paymentStatus = $data['payment_method'] === 'cash' ? 'paid' : 'pending';

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'payment_status' => $paymentStatus,
                'transaction_id' => null,
                'amount' => $total,
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
            ]);

            $etaMinutes = 30 + (2 * $totalQuantity);
            $estimatedTime = now()->addMinutes($etaMinutes);

            Delivery::create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
                'delivery_status' => 'assigned',
                'eta_minutes' => $etaMinutes,
                'estimated_time' => $estimatedTime,
                'actual_time' => null,
                'driver_lat' => $driver->driver_lat,
                'driver_lng' => $driver->driver_lng,
            ]);

            $driver->update([
                'is_available' => false,
                'availability_status' => 'unavailable',
            ]);

            return [
                'order' => $order,
            ];
        });

        if (isset($result['error'])) {
            return $result['error'];
        }

        $order = $result['order']->load([
            'items.menu',
            'restaurant',
            'payment',
            'delivery.driver',
        ]);

        return response()->json([
            'data' => new OrderResource($order),
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            throw new AuthorizationException();
        }

        $order->load(['items.menu', 'restaurant', 'payment', 'delivery.driver', 'review']);

        return response()->json([
            'data' => new OrderResource($order),
        ]);
    }

    public function tracking(Request $request, Order $order): JsonResponse
    {
        if ($order->user_id !== $request->user()->id) {
            throw new AuthorizationException();
        }

        $order->load(['delivery.driver']);

        return response()->json([
            'data' => new TrackingResource($order),
        ]);
    }
}
