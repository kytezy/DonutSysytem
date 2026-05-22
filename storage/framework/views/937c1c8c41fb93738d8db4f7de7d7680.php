<?php $__env->startSection('title', 'Account | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h3 class="fw-bold">Customer Account</h3>
                    <p class="text-muted mb-1">Signed in as</p>
                    <p class="mb-0 fw-semibold"><?php echo e(auth()->user()->name); ?></p>
                    <p class="text-muted mb-0"><?php echo e(auth()->user()->email); ?></p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Recent Orders</h4>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <div>
                                <div class="fw-semibold">Order #<?php echo e($order->id); ?></div>
                                <div class="text-muted small"><?php echo e($order->customer_name); ?> - <?php echo e($order->payment_method); ?></div>
                            </div>
                            <div class="text-end">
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
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/account/index.blade.php ENDPATH**/ ?>