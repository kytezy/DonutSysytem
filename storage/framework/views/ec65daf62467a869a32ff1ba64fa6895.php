<?php $__env->startSection('title', 'User Dashboard | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="soft-panel rounded-3 p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge donut-badge rounded-pill mb-2">Customer Dashboard</span>
                <h1 class="fw-bold mb-1">Welcome, <?php echo e($user->name); ?></h1>
                <p class="text-muted mb-0"><?php echo e($user->email); ?></p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-dark">Shop Donuts</a>
                <a href="<?php echo e(route('cart.index')); ?>" class="btn btn-outline-dark">View Cart</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Orders</p>
                    <h2 class="fw-bold mb-0"><?php echo e($orderCount); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Cart Items</p>
                    <h2 class="fw-bold mb-0"><?php echo e($cartCount); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Cart Total</p>
                    <h2 class="fw-bold mb-0">PHP <?php echo e(number_format($cartTotal, 2)); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card rounded-3">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">Recent Orders</h3>
                <a href="<?php echo e(route('cart.checkout')); ?>" class="btn btn-outline-dark btn-sm">Checkout</a>
            </div>

            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex flex-column flex-md-row justify-content-between gap-2 border-bottom py-3">
                    <div>
                        <div class="fw-semibold">Order #<?php echo e($order->id); ?></div>
                        <div class="text-muted small"><?php echo e($order->payment_method); ?> - <?php echo e($order->shipping_method); ?></div>
                    </div>
                    <div class="text-md-end">
                        <div class="fw-bold">PHP <?php echo e(number_format($order->total, 2)); ?></div>
                        <div class="small text-muted"><?php echo e($order->status); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-muted mb-0">No orders yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/dashboard/user.blade.php ENDPATH**/ ?>