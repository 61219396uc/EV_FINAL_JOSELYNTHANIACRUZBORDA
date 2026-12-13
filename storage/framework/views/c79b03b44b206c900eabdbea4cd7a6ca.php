<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <title><?php echo $__env->yieldContent('title', 'FoodBridge'); ?> · FoodBridge</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">🌉 FoodBridge</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('dashboard')); ?>">Panel</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('donations.index')); ?>">Donaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('organizations.index')); ?>">Organizaciones</a></li>
                    <?php if(auth()->user()->hasRole('organization')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('pickup-points.index')); ?>">Puntos de recojo</a></li>
                    <?php endif; ?>
                    <?php if(auth()->user()->hasRole('admin')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('categories.index')); ?>">Categorías</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item"><span class="navbar-text me-3"><?php echo e(auth()->user()->name); ?> · <?php echo e(auth()->user()->role); ?></span></li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                            <button class="btn btn-outline-light btn-sm">Salir</button>
                        </form>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('login')); ?>">Ingresar</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('register')); ?>">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if(session('ok')): ?><div class="alert alert-success"><?php echo e(session('ok')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
    <?php endif; ?>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="text-center text-muted small py-3">FoodBridge · Rescate y donación de alimentos · Huancayo, Junín</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH /var/www/resources/views/layouts/app.blade.php ENDPATH**/ ?>