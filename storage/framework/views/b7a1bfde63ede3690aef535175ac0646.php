<?php $__env->startSection('title', 'My transcript'); ?>

<?php $__env->startSection('content'); ?>
<h3>Բարի գալուստ, <?php echo e($student->first_name); ?></h3>
<p class="text-muted">Խումբ: <?php echo e($student->group->name); ?> (<?php echo e($student->group->major->name); ?>)</p>

<form method="GET" action="<?php echo e(route('student.transcript')); ?>" class="row g-3 mb-4">
    <div class="col-md-5">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">--</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y->id); ?>" <?php if($y->is_active): echo 'selected'; endif; ?>><?php echo e($y->label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="semester_id" class="form-select" required>
            <option value="">--</option>
            <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s->id); ?>" <?php if($s->is_active): echo 'selected'; endif; ?>><?php echo e($s->academicYear->label); ?> — <?php echo e(ucfirst($s->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">Տեսնել</button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/student/dashboard.blade.php ENDPATH**/ ?>