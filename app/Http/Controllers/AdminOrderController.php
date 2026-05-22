<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index', [
            'orders' => Order::query()->with('items.product')->latest()->paginate(10),
            'statuses' => ['Pending', 'Preparing', 'Out for Delivery', 'Completed', 'Cancelled'],
        ]);
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:Pending,Preparing,Out for Delivery,Completed,Cancelled'],
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated successfully.');
    }
}
