<?php $__env->startSection('title', $product->name . ' | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row g-4 align-items-start mb-5">
        <div class="col-lg-6">
            <div class="soft-panel rounded-3 overflow-hidden h-100">
                <div class="product-media" style="min-height: 420px;">
                    <?php if($product->image): ?>
                        <img src="<?php echo e($product->image); ?>" alt="<?php echo e($product->name); ?>">
                    <?php else: ?>
                        <div class="donut-visual" style="width: min(54%, 15rem);" aria-hidden="true"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <span class="badge donut-badge rounded-pill mb-2"><?php echo e($product->category->name ?? 'Donut'); ?></span>
            <h1 class="fw-bold"><?php echo e($product->name); ?></h1>
            <p class="lead text-muted"><?php echo e($product->description); ?></p>
            <h3 class="fw-bold mb-4">PHP <?php echo e(number_format($product->price, 2)); ?></h3>
            <form action="<?php echo e(route('cart.add', $product)); ?>" method="POST" class="row g-2 align-items-end">
                <?php echo csrf_field(); ?>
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
        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6 col-lg-3">
                <?php echo $__env->make('partials.product-card', ['product' => $related], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/products/show.blade.php ENDPATH**/ ?>