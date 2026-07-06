<?php $__env->startSection('title', 'Ամփոփագիր'); ?>

<?php $__env->startSection('content'); ?>
<h3>Կիսամյակաին գնահատման թերթիկ</h3>

<form method="GET" action="<?php echo e(route('admin.term-sheets.show')); ?>" id="sheet-form" class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
        <select name="group_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($g->id); ?>"><?php echo e($g->name); ?> (<?php echo e($g->major->code); ?>)</option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y->id); ?>"><?php echo e($y->label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="semester_id" class="form-select" required>
            <option value="">-ընտրել-</option>
            <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s->id); ?>"><?php echo e($s->academicYear->label); ?> — <?php echo e(ucfirst($s->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Տեսնել</button>
        <button class="btn btn-outline-danger" type="button" id="export-pdf">Բեռնել PDF</button>
        <button class="btn btn-outline-success" type="button" id="export-excel">Բեռնել Excel</button>
    </div>
</form>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('export-pdf').addEventListener('click', function () {
    const form = document.getElementById('sheet-form');
    form.action = "<?php echo e(route('admin.term-sheets.pdf')); ?>";
    form.submit();
    form.action = "<?php echo e(route('admin.term-sheets.show')); ?>";
});
document.getElementById('export-excel').addEventListener('click', function () {
    const form = document.getElementById('sheet-form');
    form.action = "<?php echo e(route('admin.term-sheets.excel')); ?>";
    form.submit();
    form.action = "<?php echo e(route('admin.term-sheets.show')); ?>";
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/term-sheets/form.blade.php ENDPATH**/ ?>