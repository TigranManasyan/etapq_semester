<?php $__env->startSection('title', $assignment->subject->name); ?>

<?php $__env->startSection('content'); ?>
<a href="<?php echo e(route('teacher.dashboard')); ?>" class="text-decoration-none">&larr; Հետ գնալ</a>

<h3 class="mt-2">
    <?php echo e($assignment->subject->name); ?>

    <small class="text-muted">— <?php echo e($assignment->group->name); ?> · <?php echo e($assignment->academicYear->label); ?> <?php echo e(ucfirst($assignment->semester->name)); ?></small>
</h3>

<?php if($assignment->is_locked): ?>
    <div class="alert alert-warning">
        <strong>Արդեն գնահատված է.</strong> Կապ հաստատեք ադմինի հետ խմբագրելու համար.
        Locked at: <?php echo e($assignment->locked_at?->toDateTimeString()); ?>

    </div>
<?php endif; ?>

<table class="table table-bordered">
    <thead class="table-light">
        <tr><th style="width:40px;">#</th><th>Ուսանող</th><th style="width: 160px;">Գնահատական (0–10)</th></tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php 
                $row = $grades->get($student->id); 
                $value = $row?->grade; 
                ?>
            <tr>
                <td><?php echo e($loop->iteration); ?></td>
                <td><?php echo e($student->fullName()); ?></td>
                <td>
                    <input <?php if($value !== null): ?> disabled <?php endif; ?> type="number"  min="0" max="10"
                               class="form-control form-control-sm js-grade"
                               value="<?php echo e($value !== null ? $value : ''); ?>"
                               data-student="<?php echo e($student->id); ?>">
                    
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<?php if (! ($assignment->is_locked)): ?>
    <button id="lock-btn" class="btn btn-success">Պահպանել</button>
    <span class="text-muted small ms-2">Պահպանելուց հետո միայն ադմինիստրատորը կարող է փոխել գնահատականները.</span>
<?php endif; ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const upsertUrl = "<?php echo e(route('teacher.assignments.grades', $assignment)); ?>";
const lockUrl = "<?php echo e(route('teacher.assignments.lock', $assignment)); ?>";
const csrf = $('meta[name="csrf-token"]').attr('content');

document.querySelectorAll('.js-grade').forEach(function (input) {
    input.addEventListener('blur', function () {
        const value = input.value === '' ? null : input.value;
        $.ajax({
            url: upsertUrl,
            method: 'POST',
            data: { _token: csrf, student_id: input.dataset.student, grade: value }
        })
            .done(function () { window.toast('Պահպանված է', 'success'); })
            .fail(function (xhr) { window.toast(xhr.responseJSON?.message || 'Ձախողում', 'error'); });
    });
});

const lockBtn = document.getElementById('lock-btn');
if (lockBtn) {
    lockBtn.addEventListener('click', function () {
        Swal.fire({
            title: 'Lock this sheet?',
            text: 'After locking, you will not be able to change grades. Only admin can edit.',
            icon: 'warning', showCancelButton: true, confirmButtonText: 'Lock'
        }).then(function (res) {
            if (! res.isConfirmed) return;
            $.ajax({ url: lockUrl, method: 'POST', data: { _token: csrf } })
                .done(function () { window.location.reload(); })
                .fail(function (xhr) { window.toast(xhr.responseJSON?.message || 'Could not lock', 'error'); });
        });
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/teacher/assignment.blade.php ENDPATH**/ ?>