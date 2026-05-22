<?php $__env->startSection('title', 'Checkout | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-lg-5">
                    <h1 class="fw-bold mb-4">Checkout</h1>
                    <form action="<?php echo e(route('cart.process')); ?>" method="POST" class="row g-3">
                        <?php echo csrf_field(); ?>
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="customer_name" class="form-control" value="<?php echo e(old('customer_name')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo e(old('email')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo e(old('phone')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="<?php echo e(old('city')); ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" value="<?php echo e(old('address')); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Shipping Method</label>
                            <select name="shipping_method" class="form-select" required>
                                <option>Standard Delivery</option>
                                <option>Express Delivery</option>
                                <option>Store Pickup</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option>Cash on Delivery</option>
                                <option>Gcash</option>
                                <option>Card</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="4"><?php echo e(old('notes')); ?></textarea>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-dark btn-lg">Place Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Order Summary</h4>
                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span><?php echo e($item['name']); ?> × <?php echo e($item['quantity']); ?></span>
                            <span>₱<?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <div class="d-flex justify-content-between pt-3 fs-5">
                        <strong>Total</strong>
                        <strong>₱<?php echo e(number_format($cartTotal, 2)); ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/cart/checkout.blade.php ENDPATH**/ ?>