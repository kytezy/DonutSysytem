@extends('layouts.app')

@section('title', 'Admin Dashboard | Donut Delight')

@section('content')
<div class="container">
    <div class="soft-panel rounded-3 p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge donut-badge rounded-pill mb-2">Admin Dashboard</span>
                <h1 class="fw-bold mb-1">Store Overview</h1>
                <p class="text-muted mb-0">Monitor products, orders, and customer activity.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.products.index') }}" class="btn btn-dark">Products</a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark">Orders</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Products</p>
                    <h2 class="fw-bold mb-0">{{ $productCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Orders</p>
                    <h2 class="fw-bold mb-0">{{ $orderCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Pending</p>
                    <h2 class="fw-bold mb-0">{{ $pendingOrderCount }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Users</p>
                    <h2 class="fw-bold mb-0">{{ $customerCount }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Recent Orders</h3>
                    @forelse($recentOrders as $order)
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <div class="fw-semibold">Order #{{ $order->id }} - {{ $order->customer_name }}</div>
                                <div class="text-muted small">{{ $order->status }} - {{ $order->payment_method }}</div>
                            </div>
                            <div class="fw-bold text-end">PHP {{ number_format($order->total, 2) }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No orders yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Featured Products</h3>
                    @forelse($featuredProducts as $product)
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <div class="fw-semibold">{{ $product->name }}</div>
                                <div class="text-muted small">{{ $product->category->name ?? 'Uncategorized' }}</div>
                            </div>
                            <div class="fw-bold text-end">PHP {{ number_format($product->price, 2) }}</div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">No featured products yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
