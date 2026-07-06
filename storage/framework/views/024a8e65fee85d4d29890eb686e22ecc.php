<?php $__env->startSection('title', 'Մասնագիտություններ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Մասնագիտություններ</h3>
    <a href="<?php echo e(route('admin.majors.create')); ?>" class="btn btn-primary">+ Նոր մասնագիտություն</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Որոնել անվանումով կամ կոդով…">
</form>

<table class="table table-striped table-hover">
    <thead>
        <tr><th>Կոդ</th><th>Անվանում</th><th>Նկարագրություն</th><th class="text-end">Գործողություններ</th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $majors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $major): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><code><?php echo e($major->code); ?></code></td>
                <td><?php echo e($major->name); ?></td>
                <td class="text-muted small"><?php echo e($major->description); ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.majors.edit', $major)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.majors.destroy', $major)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-center text-muted">Մասնագիտություններ չեն գտնվել</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php echo e($majors->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/majors/index.blade.php ENDPATH**/ ?>