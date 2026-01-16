<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuResource;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $restaurants = Restaurant::query()->orderBy('name')->get();

        return response()->json([
            'data' => RestaurantResource::collection($restaurants)->resolve(),
        ]);
    }

    public function menus(Restaurant $restaurant): JsonResponse
    {
        $menus = $restaurant->menus()->where('is_available', true)->orderBy('name')->get();

        return response()->json([
            'data' => MenuResource::collection($menus)->resolve(),
        ]);
    }
}
