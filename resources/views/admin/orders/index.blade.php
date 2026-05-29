@extends('layouts.app')

@section('title', 'Admin Orders | Donut Delight')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="fw-bold mb-1">Admin Order Management</h1>
                <p class="text-muted mb-0">Track and update customer orders.</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark">Manage Products</a>
        </div>

        @forelse($orders as $order)
            <div class="card rounded-3 mb-3">
                <div class="card-body p-4">
                    <div class="row g-3 align-items-start">
                        <div class="col-lg-4">
                            <h5 class="fw-bold">Order #{{ $order->id }}</h5>
                            <p class="mb-1">{{ $order->customer_name }}</p>
                            <p class="mb-1 text-muted">{{ $order->email }} - {{ $order->phone }}</p>
                            <p class="mb-0 text-muted">{{ $order->address }}, {{ $order->city }}</p>
                        </div>
                        <div class="col-lg-4">
                            <p class="mb-1"><strong>Total:</strong> PHP {{ number_format($order->total, 2) }}</p>
                            <p class="mb-1"><strong>Payment:</strong> {{ $order->payment_method }}</p>
                            <p class="mb-2"><strong>Shipping:</strong> {{ $order->shipping_method }}</p>
                            <ul class="small mb-0">
                                @foreach ($order->items as $item)
                                    <li>{{ $item->product->name ?? 'Deleted Product' }} x {{ $item->quantity }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="col-lg-4">
                            <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select">
                                    @foreach ($statuses as $status)
                                        <option value="{{ $status }}" @selected($order->status === $status)>
                                            {{ $status }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-dark">Save</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info">No orders yet.</div>
        @endforelse

        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
@endsection
