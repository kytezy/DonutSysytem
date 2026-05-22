<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Donut Delight'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f7f5f2;
            --surface: #ffffff;
            --surface-soft: #fbfaf8;
            --text: #201f1d;
            --muted: #77716b;
            --line: #e8e2dc;
            --accent: #8b5e3c;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-size: 15px;
        }

        a { color: inherit; }
        .navbar { background: rgba(255, 255, 255, .92) !important; }
        .navbar-brand { letter-spacing: .01em; }
        .nav-link { color: var(--muted); }
        .nav-link:hover { color: var(--text); }

        .btn { border-radius: .5rem; }
        .btn-dark { background: var(--text); border-color: var(--text); }
        .btn-outline-dark { border-color: var(--line); color: var(--text); }
        .btn-outline-dark:hover { background: var(--text); border-color: var(--text); }

        .card,
        .soft-panel,
        .toolbar-panel {
            background: var(--surface);
            border: 1px solid var(--line) !important;
            box-shadow: none !important;
        }

        .card-hover { transition: border-color .18s ease, transform .18s ease; }
        .card-hover:hover {
            border-color: #cfc6bd !important;
            transform: translateY(-2px);
        }

        .hero-gradient {
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--text) !important;
        }

        .donut-badge {
            background: var(--surface-soft);
            border: 1px solid var(--line);
            color: var(--muted);
            font-weight: 500;
        }

        .price-pill {
            background: var(--surface-soft);
            border: 1px solid var(--line);
            color: var(--text);
            font-weight: 600;
        }

        .product-media {
            align-items: center;
            background: #f1ede8;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: center;
            min-height: 150px;
            overflow: hidden;
        }

        .product-media img {
            height: 100%;
            object-fit: cover;
            width: 100%;
        }

        .donut-visual {
            aspect-ratio: 1;
            background:
                radial-gradient(circle, var(--bg) 0 26%, transparent 27%),
                conic-gradient(from 18deg, #d7bfa9, #8b5e3c, #cfa889, #eee1d4, #d7bfa9);
            border-radius: 50%;
            box-shadow: inset 0 -.45rem .9rem rgba(32, 31, 29, .1);
            width: min(38%, 7rem);
        }

        .toolbar-panel {
            border-radius: .75rem;
            padding: .75rem;
        }

        .auth-shell {
            min-height: calc(100vh - 120px);
            align-items: center;
            display: flex;
        }

        .auth-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 1rem;
            overflow: hidden;
        }

        .auth-side {
            background: var(--surface-soft);
            border-right: 1px solid var(--line);
            min-height: 100%;
        }

        .auth-mark {
            align-items: center;
            background: var(--bg);
            border: 1px solid var(--line);
            border-radius: 1rem;
            display: flex;
            height: 4.5rem;
            justify-content: center;
            width: 4.5rem;
        }

        .auth-form .form-control,
        .auth-form .form-select {
            background-color: var(--surface-soft);
            border-color: var(--line);
            border-radius: .65rem;
            padding: .72rem .9rem;
        }

        .auth-form .form-control:focus,
        .auth-form .form-select:focus {
            background-color: var(--surface);
            border-color: #b9ada2;
            box-shadow: 0 0 0 .2rem rgba(139, 94, 60, .08);
        }

        .role-options {
            display: grid;
            gap: .75rem;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .role-option {
            border: 1px solid var(--line);
            border-radius: .75rem;
            cursor: pointer;
            padding: .85rem;
        }

        .role-option input { margin-right: .45rem; }

        .role-option:has(input:checked) {
            background: var(--surface-soft);
            border-color: #b9ada2;
        }

        .text-muted { color: var(--muted) !important; }
        .rounded-3 { border-radius: .75rem !important; }
        .rounded-4,
        .rounded-5 { border-radius: .75rem !important; }
        .shadow-sm { box-shadow: none !important; }
        .border-0 { border: 1px solid var(--line) !important; }
        .table-light th {
            background: var(--surface-soft) !important;
            color: var(--muted);
            font-weight: 600;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="py-4">
        <div class="container">
            <?php if(session('success')): ?>
                <div class="alert alert-success border-0"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger border-0"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger border-0">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\donutsystem\resources\views/layouts/app.blade.php ENDPATH**/ ?>