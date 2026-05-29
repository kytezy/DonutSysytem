<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        $orders = Order::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id));

        return response()->json([
            'data' => [
                'product_count' => Product::query()->count(),
                'category_count' => Category::query()->count(),
                'order_count' => (clone $orders)->count(),
                'pending_order_count' => (clone $orders)->where('status', 'Pending')->count(),
                'recent_orders' => (clone $orders)
                    ->with('items.product')
                    ->latest()
                    ->take(5)
                    ->get(),
            ],
        ]);
    }
}
