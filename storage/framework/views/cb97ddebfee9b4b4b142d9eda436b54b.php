<?php $__env->startSection('content'); ?>
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold text-success">Ningún alimento bueno debe perderse</h1>
    <p class="lead">FoodBridge conecta comercios y donantes con organizaciones sociales y voluntarios para rescatar alimentos próximos a vencer en Huancayo.</p>
    <?php if(auth()->guard()->guest()): ?>
        <a href="<?php echo e(route('register')); ?>" class="btn btn-success btn-lg">Quiero participar</a>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-success btn-lg">Ya tengo cuenta</a>
    <?php else: ?>
        <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-success btn-lg">Ir a mi panel</a>
    <?php endif; ?>
</div>
<div class="row text-center g-3">
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="display-6"><?php echo e($deliveredCount); ?></div>donaciones entregadas</div></div></div>
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="display-6"><?php echo e(rtrim(rtrim(number_format($kg, 2), '0'), '.')); ?></div>kg rescatados</div></div></div>
    <div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="display-6"><?php echo e($orgs); ?></div>organizaciones verificadas</div></div></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/home.blade.php ENDPATH**/ ?>