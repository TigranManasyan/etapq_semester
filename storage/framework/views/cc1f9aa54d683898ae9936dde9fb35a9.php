<?php $__env->startSection('title', 'Առարկաներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Առարկաներ</h3>
    <a href="<?php echo e(route('admin.subjects.create')); ?>" class="btn btn-primary">+ Նոր առարկա</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Որոնել անունով կամ կոդով…">
</form>

<table class="table table-striped">
    <thead><tr><th>Կոդ</th><th>Անուն</th><th>Կրեդիտ</th><th></th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><code><?php echo e($subject->code); ?></code></td>
                <td><?php echo e($subject->name); ?></td>
                <td><?php echo e($subject->duration ?? '—'); ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.subjects.edit', $subject)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.subjects.destroy', $subject)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-center text-muted">Առարկաներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($subjects->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/subjects/index.blade.php ENDPATH**/ ?>