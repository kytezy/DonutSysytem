<?php $__env->startSection('title', 'Admin Orders | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Admin Order Management</h1>
            <p class="text-muted mb-0">Track and update customer orders.</p>
        </div>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-dark">Manage Products</a>
    </div>

    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card rounded-3 mb-3">
            <div class="card-body p-4">
                <div class="row g-3 align-items-start">
                    <div class="col-lg-4">
                        <h5 class="fw-bold">Order #<?php echo e($order->id); ?></h5>
                        <p class="mb-1"><?php echo e($order->customer_name); ?></p>
                        <p class="mb-1 text-muted"><?php echo e($order->email); ?> - <?php echo e($order->phone); ?></p>
                        <p class="mb-0 text-muted"><?php echo e($order->address); ?>, <?php echo e($order->city); ?></p>
                    </div>
                    <div class="col-lg-4">
                        <p class="mb-1"><strong>Total:</strong> PHP <?php echo e(number_format($order->total, 2)); ?></p>
                        <p class="mb-1"><strong>Payment:</strong> <?php echo e($order->payment_method); ?></p>
                        <p class="mb-2"><strong>Shipping:</strong> <?php echo e($order->shipping_method); ?></p>
                        <ul class="small mb-0">
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($item->product->name ?? 'Deleted Product'); ?> x <?php echo e($item->quantity); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                    <div class="col-lg-4">
                        <form action="<?php echo e(route('admin.orders.update', $order)); ?>" method="POST" class="d-flex gap-2">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <select name="status" class="form-select">
                                <?php $__currentLoopData = $statuses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($status); ?>" <?php if($order->status === $status): echo 'selected'; endif; ?>><?php echo e($status); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <button class="btn btn-dark">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">No orders yet.</div>
    <?php endif; ?>

    <div class="mt-4"><?php echo e($orders->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>