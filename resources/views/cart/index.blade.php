@extends('layouts.app')

@section('title', 'Cart | Donut Delight')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Your Cart</h1>
            <p class="text-muted mb-0">Update quantity, remove items, or continue to checkout.</p>
        </div>
        @if($cartItems)
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                <button class="btn btn-outline-danger">Clear Cart</button>
            </form>
        @endif
    </div>

    @if(!$cartItems)
        <div class="alert alert-info">Your cart is empty. <a href="{{ route('products.index') }}">Browse products</a>.</div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach($cartItems as $item)
                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-center g-3">
                                <div class="col-md-5">
                                    <h5 class="fw-bold mb-1">{{ $item['name'] }}</h5>
                                    <p class="text-muted mb-0">₱{{ number_format($item['price'], 2) }} each</p>
                                </div>
                                <div class="col-md-4">
                                    <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="form-control">
                                        <button class="btn btn-outline-dark">Save</button>
                                    </form>
                                </div>
                                <div class="col-md-3 d-flex justify-content-md-end gap-2">
                                    <span class="fw-bold align-self-center">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-outline-danger">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">Order Summary</h4>
                        <div class="d-flex justify-content-between my-3">
                            <span>Total</span>
                            <span class="fw-bold">₱{{ number_format($cartTotal, 2) }}</span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('cart.checkout') }}" class="btn btn-dark btn-lg">Proceed to Checkout</a>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
