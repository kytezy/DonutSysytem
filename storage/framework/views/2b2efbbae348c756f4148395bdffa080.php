<?php $__env->startSection('title', 'Cart | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Your Cart</h1>
            <p class="text-muted mb-0">Update quantity, remove items, or continue to checkout.</p>
        </div>
        <?php if($cartItems): ?>
            <form action="<?php echo e(route('cart.clear')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="btn btn-outline-danger">Clear Cart</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if(!$cartItems): ?>
        <div class="alert alert-info">Your cart is empty. <a href="<?php echo e(route('products.index')); ?>">Browse products</a>.</div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body p-4">
                            <div class="row align-items-center g-3">
                                <div class="col-md-5">
                                    <h5 class="fw-bold mb-1"><?php echo e($item['name']); ?></h5>
                                    <p class="text-muted mb-0">₱<?php echo e(number_format($item['price'], 2)); ?> each</p>
                                </div>
                                <div class="col-md-4">
                                    <form action="<?php echo e(route('cart.update', $item['id'])); ?>" method="POST" class="d-flex gap-2">
                                        <?php echo csrf_field(); ?>
                                        <input type="number" name="quantity" value="<?php echo e($item['quantity']); ?>" min="1" class="form-control">
                                        <button class="btn btn-outline-dark">Save</button>
                                    </form>
                                </div>
                                <div class="col-md-3 d-flex justify-content-md-end gap-2">
                                    <span class="fw-bold align-self-center">₱<?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?></span>
                                    <form action="<?php echo e(route('cart.remove', $item['id'])); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button class="btn btn-outline-danger">Remove</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold">Order Summary</h4>
                        <div class="d-flex justify-content-between my-3">
                            <span>Total</span>
                            <span class="fw-bold">₱<?php echo e(number_format($cartTotal, 2)); ?></span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?php echo e(route('cart.checkout')); ?>" class="btn btn-dark btn-lg">Proceed to Checkout</a>
                            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-dark">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/cart/index.blade.php ENDPATH**/ ?>