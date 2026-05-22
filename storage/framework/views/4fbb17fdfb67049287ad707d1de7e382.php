<?php $__env->startSection('title', 'Register | Donut Delight'); ?>

<?php $__env->startSection('content'); ?>
<div class="container auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-xl-10">
            <div class="auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="auth-side p-5 h-100">
                            <div class="auth-mark mb-4">
                                <div class="donut-visual" style="width: 3rem;" aria-hidden="true"></div>
                            </div>
                            <h1 class="h3 fw-bold mb-3">Create Access</h1>
                            <p class="text-muted mb-4">Choose customer access for shopping or admin access for store management.</p>
                            <div class="border-top pt-4">
                                <p class="small text-muted mb-1">After registration</p>
                                <p class="mb-0 fw-semibold">You will be sent to the correct dashboard.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="p-4 p-md-5">
                            <span class="badge donut-badge rounded-pill mb-3">New account</span>
                            <h2 class="fw-bold mb-1">Register</h2>
                            <p class="text-muted mb-4">Fill in your details and select your role.</p>

                            <form method="POST" action="<?php echo e(route('register.store')); ?>" class="auth-form">
                                <?php echo csrf_field(); ?>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="name">Name</label>
                                        <input
                                            class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            id="name"
                                            type="text"
                                            name="name"
                                            value="<?php echo e(old('name')); ?>"
                                            autocomplete="name"
                                            required
                                            autofocus
                                        >
                                        <?php $__errorArgs = ['name'];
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

                                    <div class="col-md-6">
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

                                    <div class="col-12">
                                        <label class="form-label">Register as</label>
                                        <div class="role-options">
                                            <label class="role-option">
                                                <input type="radio" name="role" value="customer" <?php if(old('role', 'customer') === 'customer'): echo 'checked'; endif; ?>>
                                                <span class="fw-semibold">Customer</span>
                                                <div class="small text-muted mt-1">Shop and track orders.</div>
                                            </label>
                                            <label class="role-option">
                                                <input type="radio" name="role" value="admin" <?php if(old('role') === 'admin'): echo 'checked'; endif; ?>>
                                                <span class="fw-semibold">Admin</span>
                                                <div class="small text-muted mt-1">Manage products and orders.</div>
                                            </label>
                                        </div>
                                        <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                            <div class="text-danger small mt-2"><?php echo e($message); ?></div>
                                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    </div>

                                    <div class="col-md-6">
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
                                            autocomplete="new-password"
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

                                    <div class="col-md-6">
                                        <label class="form-label" for="password_confirmation">Confirm password</label>
                                        <input
                                            class="form-control"
                                            id="password_confirmation"
                                            type="password"
                                            name="password_confirmation"
                                            autocomplete="new-password"
                                            required
                                        >
                                    </div>
                                </div>

                                <button class="btn btn-dark w-100 py-2 mt-4" type="submit">Register</button>
                            </form>

                            <p class="text-center text-muted mt-4 mb-0">
                                Already have an account?
                                <a class="fw-semibold" href="<?php echo e(route('login')); ?>">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\donutsystem\resources\views/auth/register.blade.php ENDPATH**/ ?>