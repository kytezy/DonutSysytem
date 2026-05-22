<?php $__env->startSection('title', 'Login | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-xl-9">
            <div class="auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="auth-side p-5 h-100">
                            <div class="auth-mark mb-4">
                                <div class="donut-visual" style="width: 3rem;" aria-hidden="true"></div>
                            </div>
                            <h1 class="h3 fw-bold mb-3">Donut Delight</h1>
                            <p class="text-muted mb-4">Sign in to continue to your customer or admin dashboard.</p>
                            <div class="border-top pt-4">
                                <p class="small text-muted mb-1">Demo admin</p>
                                <p class="mb-0 fw-semibold">admin@example.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-4 p-md-5">
                            <span class="badge donut-badge rounded-pill mb-3">Welcome back</span>
                            <h2 class="fw-bold mb-1">Login</h2>
                            <p class="text-muted mb-4">Enter your account details.</p>

                            <form method="POST" action="<?php echo e(route('login.store')); ?>" class="auth-form">
                                <?php echo csrf_field(); ?>

                                <div class="mb-3">
                                    <label class="form-label" for="email">Email address</label>
                                    <input
                                        class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="<?php echo e(old('email')); ?>"
                                        autocomplete="email"
                                        required
                                        autofocus
                                    >
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="password">Password</label>
                                    <input
                                        class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        id="password"
                                        type="password"
                                        name="password"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" id="remember" type="checkbox" name="remember" value="1">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                </div>

                                <button class="btn btn-dark w-100 py-2" type="submit">Login</button>
                            </form>

                            <p class="text-center text-muted mt-4 mb-0">
                                No account yet?
                                <a class="fw-semibold" href="<?php echo e(route('register')); ?>">Create one</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/auth/login.blade.php ENDPATH**/ ?>