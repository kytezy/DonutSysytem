<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function entry(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'dashboard');
    }

    public function user(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.user', [
            'user' => $user,
            'orders' => $orders,
            'orderCount' => Order::query()->where('user_id', $user->id)->count(),
            'cartCount' => collect(session('cart', []))->sum('quantity'),
            'cartTotal' => collect(session('cart', []))->sum(fn ($item) => $item['price'] * $item['quantity']),
        ]);
    }

    public function admin(): View
    {
        return view('dashboard.admin', [
            'productCount' => Product::query()->count(),
            'orderCount' => Order::query()->count(),
            'pendingOrderCount' => Order::query()->where('status', 'Pending')->count(),
            'customerCount' => User::query()->count(),
            'recentOrders' => Order::query()->with('items.product')->latest()->take(5)->get(),
            'featuredProducts' => Product::query()->with('category')->where('is_featured', true)->latest()->take(5)->get(),
        ]);
    }
}
