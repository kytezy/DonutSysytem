@extends('layouts.app')

@section('title', 'Order Success | Donut Delight')

@section('content')
<div class="container">
    <div class="card border-0 shadow-sm rounded-5 mx-auto" style="max-width: 760px;">
        <div class="card-body p-4 p-lg-5 text-center">
            <div class="display-2 mb-3">✅</div>
            <h1 class="fw-bold">Order placed successfully</h1>
            <p class="text-muted">Thank you, {{ $order->customer_name }}. Your order reference is <strong>#{{ $order->id }}</strong>.</p>
            <div class="text-start bg-light rounded-4 p-4 my-4">
                <h5 class="fw-bold">Order Details</h5>
                <p class="mb-1"><strong>Status:</strong> {{ $order->status }}</p>
                <p class="mb-1"><strong>Payment:</strong> {{ $order->payment_method }}</p>
                <p class="mb-3"><strong>Total:</strong> ₱{{ number_format($order->total, 2) }}</p>
                @foreach($order->items as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $item->product->name ?? 'Deleted Product' }} × {{ $item->quantity }}</span>
                        <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('products.index') }}" class="btn btn-dark">Order More</a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark">View Orders in Admin</a>
            </div>
        </div>
    </div>
</div>
@endsection
