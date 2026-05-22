@extends('layouts.app')

@section('title', 'Account | Donut Delight')

@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="fw-bold">Customer Account</h3>
                    <p class="text-muted mb-1">Signed in as</p>
                    <p class="mb-0 fw-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-muted mb-0">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Recent Orders</h4>
                    @forelse($orders as $order)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="fw-semibold">Order #{{ $order->id }}</div>
                                <div class="text-muted small">{{ $order->customer_name }} - {{ $order->payment_method }}</div>
                            </div>
                            <div class="text-end">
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
    </div>
</div>
@endsection
