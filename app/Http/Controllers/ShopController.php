<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    public function home()
    {
        return view('home', [
            'featuredProducts' => Product::query()->latest()->take(6)->get(),
            'categories' => Category::query()->withCount('products')->get(),
        ]);
    }

    public function account()
    {
        $user = Auth::user();

        return view('account.index', [
            'orders' => Order::query()
                ->where('user_id', $user->id)
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}
