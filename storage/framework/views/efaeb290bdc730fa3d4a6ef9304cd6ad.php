<div class="card h-100 rounded-3 card-hover overflow-hidden">
    <div class="product-media">
        <?php if($product->image): ?>
            <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>">
        <?php else: ?>
            <div class="donut-visual" aria-hidden="true"></div>
        <?php endif; ?>
    </div>
    <div class="card-body d-flex flex-column p-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="badge donut-badge rounded-pill"><?php echo e($product->category->name ?? 'Donut'); ?></span>
            <?php if($product->is_featured): ?>
                <span class="badge donut-badge rounded-pill">Featured</span>
            <?php endif; ?>
        </div>
        <h5 class="fw-bold mb-2"><?php echo e($product->name); ?></h5>
        <p class="text-muted flex-grow-1 mb-4"><?php echo e($product->description); ?></p>
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mt-auto">
            <span class="badge rounded-pill price-pill px-3 py-2 align-self-start">PHP <?php echo e(number_format($product->price, 2)); ?></span>
            <div class="d-flex gap-2 align-self-stretch align-self-sm-auto">
                <a href="<?php echo e(route('products.show', $product)); ?>" class="btn btn-outline-dark btn-sm flex-fill">View</a>
                <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="flex-fill">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-dark btn-sm w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\donutsystem\resources\views/partials/product-card.blade.php ENDPATH**/ ?>