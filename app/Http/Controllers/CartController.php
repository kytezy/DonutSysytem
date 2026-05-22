<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        return view('cart.index', [
            'cartItems' => $this->cartItems(),
            'cartTotal' => $this->cartTotal(),
        ]);
    }

    public function add(Product $product, Request $request)
    {
        $cart = session()->get('cart', []);
        $quantity = max(1, (int) $request->input('quantity', 1));

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Product added to cart successfully.');
    }

    public function update(Product $product, Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] = max(1, (int) $request->input('quantity', 1));
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(Product $product)
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Product removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');

        return back()->with('success', 'Cart cleared successfully.');
    }

    public function showCheckout()
    {
        if (empty(session('cart', []))) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        return view('cart.checkout', [
            'cartItems' => $this->cartItems(),
            'cartTotal' => $this->cartTotal(),
        ]);
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:Cash on Delivery,Gcash,Card'],
            'shipping_method' => ['required', 'in:Standard Delivery,Express Delivery,Store Pickup'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $validated) {
            $order = Order::create([
                ...$validated,
                'user_id' => Auth::id(),
                'total' => $this->cartTotal(),
                'status' => 'Pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('cart.success', $order);
    }

    public function success(Order $order)
    {
        return view('cart.success', [
            'order' => $order->load('items.product'),
        ]);
    }

    private function cartItems(): array
    {
        return array_values(session('cart', []));
    }

    private function cartTotal(): float
    {
        return collect(session('cart', []))->sum(fn ($item) => $item['price'] * $item['quantity']);
    }
}
