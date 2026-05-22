@extends('layouts.app')

@section('title', $product->name . ' | Donut Delight')

@section('content')
<div class="container">
    <div class="row g-4 align-items-start mb-5">
        <div class="col-lg-6">
            <div class="soft-panel rounded-3 overflow-hidden h-100">
                <div class="product-media" style="min-height: 420px;">
                    @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}">
                    @else
                        <div class="donut-visual" style="width: min(54%, 15rem);" aria-hidden="true"></div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge donut-badge rounded-pill mb-2">{{ $product->category->name ?? 'Donut' }}</span>
            <h1 class="fw-bold">{{ $product->name }}</h1>
            <p class="lead text-muted">{{ $product->description }}</p>
            <h3 class="fw-bold mb-4">PHP {{ number_format($product->price, 2) }}</h3>
            <form action="{{ route('cart.add', $product) }}" method="POST" class="row g-2 align-items-end">
                @csrf
                <div class="col-sm-4">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" class="form-control">
                </div>
                <div class="col-sm-8 d-grid">
                    <button class="btn btn-dark btn-lg">Add to Cart</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="fw-bold mb-3">Related Products</h3>
    <div class="row g-4">
        @foreach($relatedProducts as $related)
            <div class="col-md-6 col-lg-3">
                @include('partials.product-card', ['product' => $related])
            </div>
        @endforeach
    </div>
</div>
@endsection
