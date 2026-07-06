<?php $__env->startSection('title', 'Ուսանողներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ուսանողներ</h3>
    <a href="<?php echo e(route('admin.students.create')); ?>" class="btn btn-primary">+ Նոր ուսանող</a>
</div>

<form method="GET" class="mb-3">
    <input type="search" name="q" value="<?php echo e($q); ?>" class="form-control" placeholder="Որոնել…">
</form>

<table class="table table-striped">
    <thead><tr><th>ID #</th><th>Անուն</th><th>Էլ․ հասցե</th><th>Խումբ</th><th></th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><code><?php echo e($student->student_id_number); ?></code></td>
                <td><?php echo e($student->fullName()); ?></td>
                <td><?php echo e($student->user->email); ?></td>
                <td><?php echo e($student->group->name); ?> <small class="text-muted">(<?php echo e($student->group->major->code); ?>)</small></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.students.edit', $student)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.students.destroy', $student)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="5" class="text-center text-muted">Ուսանողներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($students->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/students/index.blade.php ENDPATH**/ ?>