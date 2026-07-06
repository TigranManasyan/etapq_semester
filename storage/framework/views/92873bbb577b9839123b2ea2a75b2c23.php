<?php $__env->startSection('title', 'Կիսամյակներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Կիսամյակներ</h3>
    <a href="<?php echo e(route('admin.semesters.create')); ?>" class="btn btn-primary">+ Նոր կիսամյակ</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Տարի</th><th>Անուն</th><th>Սկսվում է</th><th>Ավարտվում է</th><th>Ակտիվ</th><th></th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $semester): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($semester->academicYear->label); ?></td>
                <td><?php echo e(ucfirst($semester->name)); ?></td>
                <td><?php echo e(optional($semester->starts_on)->toDateString()); ?></td>
                <td><?php echo e(optional($semester->ends_on)->toDateString()); ?></td>
                <td><?php if($semester->is_active): ?><span class="badge bg-success">Ակտիվ</span><?php endif; ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.semesters.edit', $semester)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.semesters.destroy', $semester)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">Կիսամյակներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($semesters->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/semesters/index.blade.php ENDPATH**/ ?>