<?php $__env->startSection('title', 'Create Product | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width: 900px;">
    <div class="card border-0 shadow-sm rounded-5">
        <div class="card-body p-4 p-lg-5">
            <h1 class="fw-bold mb-4">Add New Product</h1>
            <form action="<?php echo e(route('admin.products.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo $__env->make('admin.products._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-dark">Save Product</button>
                    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-dark">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/admin/products/create.blade.php ENDPATH**/ ?>