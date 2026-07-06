<?php $__env->startSection('title', 'Groups'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Խմբեր</h3>
    <a href="<?php echo e(route('admin.groups.create')); ?>" class="btn btn-primary">+ Նոր խումբ</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Որոնել…">
</form>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Անվանում</th>
            <th>Մասնագիտություն</th>
            <th>Ուսանողներ</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($group->name); ?></td>
                <td><?php echo e($group->major->name); ?></td> 
                <td><?php echo e($group->students()->count()); ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.groups.edit', $group)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.groups.destroy', $group)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">Խմբեր չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($groups->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/groups/index.blade.php ENDPATH**/ ?>