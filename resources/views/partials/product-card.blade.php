<div class="card h-100 rounded-3 card-hover overflow-hidden">
    <div class="product-media">
        @if($product->image)
            <img src="{{ $product->image }}" alt="{{ $product->name }}">
        @else
            <div class="donut-visual" aria-hidden="true"></div>
        @endif
    </div>
    <div class="card-body d-flex flex-column p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="badge donut-badge rounded-pill">{{ $product->category->name ?? 'Donut' }}</span>
            @if($product->is_featured)
                <span class="badge donut-badge rounded-pill">Featured</span>
            @endif
        </div>
        <h5 class="fw-bold mb-2">{{ $product->name }}</h5>
        <p class="text-muted flex-grow-1 mb-4">{{ $product->description }}</p>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-auto">
            <span class="badge rounded-pill price-pill px-3 py-2 align-self-start">PHP {{ number_format($product->price, 2) }}</span>
            <div class="d-flex gap-2 align-self-stretch align-self-sm-auto">
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-dark btn-sm flex-fill">View</a>
                <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-fill">
                    @csrf
                    <button class="btn btn-dark btn-sm w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
