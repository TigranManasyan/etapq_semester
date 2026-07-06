<?php $__env->startSection('title', 'Ամփոփագիր — '.$sheet['group']->name); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">
        <?php echo e($sheet['group']->name); ?>

        <small class="text-muted">(<?php echo e($sheet['group']->major->name); ?>)</small>
        — <?php echo e($sheet['year']->label); ?> <?php echo e(ucfirst($sheet['semester']->name)); ?>

    </h3>
    <div>
        <a class="btn btn-outline-danger btn-sm"
           href="<?php echo e(route('admin.term-sheets.pdf', ['group_id' => $sheet['group']->id, 'academic_year_id' => $sheet['year']->id, 'semester_id' => $sheet['semester']->id])); ?>">PDF</a>
        <a class="btn btn-outline-success btn-sm"
           href="<?php echo e(route('admin.term-sheets.excel', ['group_id' => $sheet['group']->id, 'academic_year_id' => $sheet['year']->id, 'semester_id' => $sheet['semester']->id])); ?>">Excel</a>
    </div>
</div>

<p class="text-muted small">Ադմինները կարող են խմբագրել ցանկացած սյունը ուղղակի կլիկելով և պահպանել փոփոխությունները դուրս գալով</p>

<div class="table-responsive">
<table class="table table-bordered table-sm" id="term-sheet">
    <thead class="table-light">
        <tr>
            <th style="width: 40px;">#</th>
            <th style="width:300px">Ուսանող</th>
            <?php $__currentLoopData = $sheet['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <th style="width:40px" title="<?php echo e($subject->name); ?>">
                    <span style="text-align: center;"><?php echo e($subject->code ?: $subject->name); ?></span>
                </th>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $sheet['students']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($student->fullName()); ?></td>
                <?php $__currentLoopData = $sheet['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $assignment = $sheet['assignmentsBySubject'][$subject->id] ?? null;
                        $grade = $sheet['grades'][$student->id][$subject->id] ?? null;
                    ?>
                    <td>
                        <?php if($assignment): ?>
                            <input type="number"  min="2" max="10"
                                   value="<?php echo e($grade !== null ? $grade : ''); ?>"
                                   class="form-control form-control-sm grade-input"
                                   data-assignment="<?php echo e($assignment->id); ?>"
                                   data-student="<?php echo e($student->id); ?>">
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="<?php echo e(2 + $sheet['subjects']->count()); ?>" class="text-center text-muted">Այս խմբում ուսանողներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.querySelectorAll('.grade-input').forEach(function (input) {
    input.addEventListener('blur', function () {
        const value = input.value === '' ? null : parseFloat(input.value);
        $.ajax({
            url: "<?php echo e(route('admin.term-sheets.grade')); ?>",
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                course_assignment_id: input.dataset.assignment,
                student_id: input.dataset.student,
                grade: value
            }
        }).done(function () {
            window.toast('Saved', 'success');
        }).fail(function (xhr) {
            window.toast(xhr.responseJSON?.message || 'Save failed', 'error');
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/term-sheets/show.blade.php ENDPATH**/ ?>