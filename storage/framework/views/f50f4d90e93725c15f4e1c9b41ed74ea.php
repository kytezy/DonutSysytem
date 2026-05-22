<?php $__env->startSection('title', 'Admin Dashboard | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="soft-panel rounded-3 p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <span class="badge donut-badge rounded-pill mb-2">Admin Dashboard</span>
                <h1 class="fw-bold mb-1">Store Overview</h1>
                <p class="text-muted mb-0">Monitor products, orders, and customer activity.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-dark">Products</a>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-dark">Orders</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-outline-danger" type="submit">Logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Products</p>
                    <h2 class="fw-bold mb-0"><?php echo e($productCount); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Orders</p>
                    <h2 class="fw-bold mb-0"><?php echo e($orderCount); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Pending</p>
                    <h2 class="fw-bold mb-0"><?php echo e($pendingOrderCount); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <p class="text-muted mb-1">Users</p>
                    <h2 class="fw-bold mb-0"><?php echo e($customerCount); ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Recent Orders</h3>
                    <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <div class="fw-semibold">Order #<?php echo e($order->id); ?> - <?php echo e($order->customer_name); ?></div>
                                <div class="text-muted small"><?php echo e($order->status); ?> - <?php echo e($order->payment_method); ?></div>
                            </div>
                            <div class="fw-bold text-end">PHP <?php echo e(number_format($order->total, 2)); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted mb-0">No orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card rounded-3 h-100">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Featured Products</h3>
                    <?php $__empty_1 = true; $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between gap-3 border-bottom py-3">
                            <div>
                                <div class="fw-semibold"><?php echo e($product->name); ?></div>
                                <div class="text-muted small"><?php echo e($product->category->name ?? 'Uncategorized'); ?></div>
                            </div>
                            <div class="fw-bold text-end">PHP <?php echo e(number_format($product->price, 2)); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-muted mb-0">No featured products yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/dashboard/admin.blade.php ENDPATH**/ ?>