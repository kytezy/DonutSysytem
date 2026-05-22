@extends('layouts.app')

@section('title', 'User Dashboard | Donut Delight')

@section('content')
<div class="container">
    <div class="soft-panel rounded-3 p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge donut-badge rounded-pill mb-2">Customer Dashboard</span>
                <h1 class="fw-bold mb-1">Welcome, {{ $user->name }}</h1>
                <p class="text-muted mb-0">{{ $user->email }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" class="btn btn-dark">Shop Donuts</a>
                <a href="{{ route('cart.index') }}" class="btn btn-outline-dark">View Cart</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Orders</p>
                    <h2 class="fw-bold mb-0">{{ $orderCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Cart Items</p>
                    <h2 class="fw-bold mb-0">{{ $cartCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Cart Total</p>
                    <h2 class="fw-bold mb-0">PHP {{ number_format($cartTotal, 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card rounded-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">Recent Orders</h3>
                <a href="{{ route('cart.checkout') }}" class="btn btn-outline-dark btn-sm">Checkout</a>
            </div>

            @forelse($orders as $order)
                <div class="d-flex flex-column flex-md-row justify-content-between gap-2 border-bottom py-3">
                    <div>
                        <div class="fw-semibold">Order #{{ $order->id }}</div>
                        <div class="text-muted small">{{ $order->payment_method }} - {{ $order->shipping_method }}</div>
                    </div>
                    <div class="text-md-end">
                        <div class="fw-bold">PHP {{ number_format($order->total, 2) }}</div>
                        <div class="small text-muted">{{ $order->status }}</div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">No orders yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
