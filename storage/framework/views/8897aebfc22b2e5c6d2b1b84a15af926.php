<?php $__env->startSection('title', 'Order Success | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="card border-0 shadow-sm rounded-5 mx-auto" style="max-width: 760px;">
        <div class="card-body p-4 p-lg-5 text-center">
            <div class="display-2 mb-3">✅</div>
            <h1 class="fw-bold">Order placed successfully</h1>
            <p class="text-muted">Thank you, <?php echo e($order->customer_name); ?>. Your order reference is <strong>#<?php echo e($order->id); ?></strong>.</p>
            <div class="text-start bg-light rounded-4 p-4 my-4">
                <h5 class="fw-bold">Order Details</h5>
                <p class="mb-1"><strong>Status:</strong> <?php echo e($order->status); ?></p>
                <p class="mb-1"><strong>Payment:</strong> <?php echo e($order->payment_method); ?></p>
                <p class="mb-3"><strong>Total:</strong> ₱<?php echo e(number_format($order->total, 2)); ?></p>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span><?php echo e($item->product->name ?? 'Deleted Product'); ?> × <?php echo e($item->quantity); ?></span>
                        <span>₱<?php echo e(number_format($item->price * $item->quantity, 2)); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-dark">Order More</a>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-dark">View Orders in Admin</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/cart/success.blade.php ENDPATH**/ ?>