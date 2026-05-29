@extends('layouts.app')

@section('title', 'Edit Product | Donut Delight')

@section('content')
    <div class="container" style="max-width: 900px;">
        <div class="card border-0 shadow-sm rounded-5">
            <div class="card-body p-4 p-lg-5">
                <h1 class="fw-bold mb-4">Edit Product</h1>
                <form action="{{ route('admin.products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.products._form')
                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-dark">Update Product</button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
