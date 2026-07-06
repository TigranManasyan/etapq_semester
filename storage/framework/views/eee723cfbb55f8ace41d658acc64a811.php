<?php $__env->startSection('title', 'Դասախոսներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Դասախոսներ</h3>
    <a href="<?php echo e(route('admin.teachers.create')); ?>" class="btn btn-primary">+ Նոր դասախոս</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Որոնել դասախոսներ…">
</form>

<table class="table table-striped">
    <thead><tr><th>Անուն</th><th>Email</th><th>Հեռախոս</th><th>Աշխատակից է</th><th></th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($teacher->fullName()); ?></td>
                <td><?php echo e($teacher->user->email); ?></td>
                <td><?php echo e($teacher->phone); ?></td>
                <td><?php echo e(optional($teacher->hired_at)->toDateString()); ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.teachers.edit', $teacher)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.teachers.destroy', $teacher)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">Դասախոսներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($teachers->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/teachers/index.blade.php ENDPATH**/ ?>