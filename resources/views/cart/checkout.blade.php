@extends('layouts.app')

@section('title', 'Checkout | Donut Delight')

@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <h1 class="fw-bold mb-4">Checkout</h1>
                    <form action="{{ route('cart.process') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shipping Method</label>
                            <select name="shipping_method" class="form-select" required>
                                <option>Standard Delivery</option>
                                <option>Express Delivery</option>
                                <option>Store Pickup</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option>Cash on Delivery</option>
                                <option>Gcash</option>
                                <option>Card</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="4">{{ old('notes') }}</textarea>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-dark btn-lg">Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Order Summary</h4>
                    @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between pt-3 fs-5">
                        <strong>Total</strong>
                        <strong>₱{{ number_format($cartTotal, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
