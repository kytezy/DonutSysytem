<?php $__env->startSection('title', 'About | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-5 h-100">
                <div class="card-body p-4 p-lg-5">
                    <h1 class="fw-bold">About the System</h1>
                    <p>This donut ordering website was built with Laravel, Bootstrap, HTML, CSS, and simple interactivity. It follows the PDF guide by providing a responsive layout, working features, clear navigation, organized code, and documentation.</p>
                    <h4 class="fw-bold mt-4">Main Features</h4>
                    <ul>
                        <li>Responsive customer pages</li>
                        <li>Product listing with search and category filter</li>
                        <li>Shopping cart using session</li>
                        <li>Checkout and order summary</li>
                        <li>Admin product CRUD and order status update</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-5 h-100">
                <div class="card-body p-4 p-lg-5">
                    <h4 class="fw-bold">Tools Used</h4>
                    <ul class="mb-0">
                        <li>Laravel Framework</li>
                        <li>Blade Templating</li>
                        <li>Bootstrap 5</li>
                        <li>SQLite or MySQL</li>
                        <li>Session-based cart</li>
                        <li>Git / Bitbucket for repository submission</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/about.blade.php ENDPATH**/ ?>