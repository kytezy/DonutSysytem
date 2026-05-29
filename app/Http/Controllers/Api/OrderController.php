<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private const STATUSES = ['Pending', 'Preparing', 'Out for Delivery', 'Completed', 'Cancelled'];

    public function index(Request $request): JsonResponse
    {
        return response()->json(
            $this->visibleOrders($request)
                ->with('items.product')
                ->latest()
                ->paginate($request->integer('per_page', 20))
                ->withQueryString()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'shipping_method' => ['required', 'in:Standard Delivery,Express Delivery,Store Pickup'],
            'payment_method' => ['required', 'in:Cash on Delivery,Gcash,Card'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $products = Product::query()
            ->whereIn('id', collect($data['items'])->pluck('product_id'))
            ->get()
            ->keyBy('id');

        $order = DB::transaction(function () use ($data, $products, $request) {
            $total = collect($data['items'])->sum(function (array $item) use ($products) {
                return (float) $products[$item['product_id']]->price * $item['quantity'];
            });

            $order = Order::create([
                'user_id' => $request->user()->id,
                'customer_name' => $data['customer_name'] ?? $request->user()->name,
                'email' => $data['email'] ?? $request->user()->email,
                'phone' => $data['phone'],
                'address' => $data['address'],
                'city' => $data['city'],
                'shipping_method' => $data['shipping_method'],
                'payment_method' => $data['payment_method'],
                'notes' => $data['notes'] ?? null,
                'total' => $total,
                'status' => 'Pending',
            ]);

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
            }

            return $order;
        });

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order->load('items.product'),
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrderAccess($request, $order);

        return response()->json([
            'data' => $order->load('items.product'),
        ]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrderAccess($request, $order);

        $data = $request->validate([
            'customer_name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'email', 'max:255'],
            'phone' => ['sometimes', 'string', 'max:50'],
            'address' => ['sometimes', 'string', 'max:255'],
            'city' => ['sometimes', 'string', 'max:100'],
            'shipping_method' => ['sometimes', 'in:Standard Delivery,Express Delivery,Store Pickup'],
            'payment_method' => ['sometimes', 'in:Cash on Delivery,Gcash,Card'],
            'notes' => ['nullable', 'string', 'max:500'],
            'status' => ['sometimes', 'in:'.implode(',', self::STATUSES)],
        ]);

        if (array_key_exists('status', $data) && ! $request->user()->isAdmin()) {
            abort(403, 'Admin access is required to update order status.');
        }

        $order->update($data);

        return response()->json([
            'message' => 'Order updated successfully.',
            'data' => $order->load('items.product'),
        ]);
    }

    public function destroy(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrderAccess($request, $order);

        if (! $request->user()->isAdmin() && $order->status !== 'Pending') {
            abort(403, 'Only pending orders can be cancelled by customers.');
        }

        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully.',
        ]);
    }

    private function visibleOrders(Request $request): Builder
    {
        return Order::query()
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->where('user_id', $request->user()->id));
    }

    private function authorizeOrderAccess(Request $request, Order $order): void
    {
        abort_unless(
            $request->user()->isAdmin() || $order->user_id === $request->user()->id,
            403,
            'You are not allowed to access this order.'
        );
    }
}
