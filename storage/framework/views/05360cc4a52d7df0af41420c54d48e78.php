<?php $__env->startSection('title', 'Academic years'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ուսումնական տարի</h3>
    <a href="<?php echo e(route('admin.academic-years.create')); ?>" class="btn btn-primary">+ Նոր տարի</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Վերնագիր</th><th>Սկսվում է</th><th>Ավարտվում է</th><th>Ակտիվ</th><th></th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($year->label); ?></td>
                <td><?php echo e($year->starts_on?->toDateString()); ?></td>
                <td><?php echo e($year->ends_on?->toDateString()); ?></td>
                <td><?php if($year->is_active): ?><span class="badge bg-success">Ակտիվ</span><?php endif; ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.academic-years.edit', $year)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.academic-years.destroy', $year)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">No years yet.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($years->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/academic-years/index.blade.php ENDPATH**/ ?>