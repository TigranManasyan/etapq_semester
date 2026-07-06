<?php $__env->startSection('title', 'Transcript'); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('student.dashboard')); ?>" class="text-decoration-none">&larr; Հետ գնալ</a>

<h3 class="mt-2">
    Ամփոփոագիր — <?php echo e($year->label); ?> <?php echo e(ucfirst($semester->name)); ?>

</h3>
<p class="text-muted"><?php echo e($student->fullName()); ?> · <?php echo e($student->group->name); ?> (<?php echo e($student->group->major->name); ?>)</p>

<table class="table table-striped">
    <thead><tr><th>Առարկա</th><th>Դասախոս</th><th style="width:120px;">Գնահատական</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($row['subject']->name); ?> <small class="text-muted">(<?php echo e($row['subject']->code); ?>)</small></td>
                <td><?php echo e($row['teacher']->fullName()); ?></td>
                <td><?php echo e($row['grade'] === null ? '—' : $row['grade']); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="3" class="text-center text-muted">Այս կիսամյակում ձեր խմբին չի դասավորվել առարկաներ:</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/student/transcript.blade.php ENDPATH**/ ?>