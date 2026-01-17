<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuResource;
use App\Http\Resources\ReviewResource;
use App\Http\Resources\RestaurantResource;
use App\Models\Restaurant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $restaurantsQuery = Restaurant::query()->orderBy('name');

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $like = '%' . $term . '%';

            $restaurantsQuery->where(function ($query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('cuisine_type', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('address', 'like', $like);
            });
        }

        $restaurants = $restaurantsQuery->get();

        return response()->json([
            'data' => RestaurantResource::collection($restaurants)->resolve(),
        ]);
    }

    public function menus(Request $request, Restaurant $restaurant): JsonResponse
    {
        $menusQuery = $restaurant->menus()->where('is_available', true)->orderBy('name');

        if ($request->filled('q')) {
            $term = trim((string) $request->query('q'));
            $like = '%' . $term . '%';

            $menusQuery->where(function ($query) use ($like): void {
                $query->where('name', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        $menus = $menusQuery->get();

        return response()->json([
            'data' => MenuResource::collection($menus)->resolve(),
        ]);
    }

    public function reviews(Restaurant $restaurant): JsonResponse
    {
        $reviews = $restaurant->reviews()
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'data' => ReviewResource::collection($reviews)->resolve(),
        ]);
    }
}
