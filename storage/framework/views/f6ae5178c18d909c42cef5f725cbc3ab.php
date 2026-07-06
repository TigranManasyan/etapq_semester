<?php $__env->startSection('title', $assignment->exists ? 'Խմբագրել դասաբաշխում' : 'Նոր դասաբաշխում'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($assignment->exists ? 'Խմբագրել դասաբաշխում' : 'Նոր դասաբաշխում'); ?></h3>

<form method="POST" action="<?php echo e($assignment->exists ? route('admin.course-assignments.update', $assignment) : route('admin.course-assignments.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($assignment->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Դասախոս <sup class="text-danger">*</sup></label>
            <select name="teacher_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t->id); ?>" <?php if(old('teacher_id', $assignment->teacher_id) == $t->id): echo 'selected'; endif; ?>><?php echo e($t->fullName()); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Առարկա <sup class="text-danger">*</sup></label>
            <select name="subject_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                <?php $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php if(old('subject_id', $assignment->subject_id) == $s->id): echo 'selected'; endif; ?>><?php echo e($s->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
            <select name="group_id" class="form-select" required>
                <option value="">--</option>
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g->id); ?>" <?php if(old('group_id', $assignment->group_id) == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?> (<?php echo e($g->major->code); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
            <select name="academic_year_id" class="form-select" required>
                <option value="">--</option>
                <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($y->id); ?>" <?php if(old('academic_year_id', $assignment->academic_year_id) == $y->id): echo 'selected'; endif; ?>><?php echo e($y->label); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
            <select name="semester_id" class="form-select" required>
                <option value="">-ընտրել-</option>
                <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($s->id); ?>" <?php if(old('semester_id', $assignment->semester_id) == $s->id): echo 'selected'; endif; ?>><?php echo e($s->academicYear->label); ?> — <?php echo e(ucfirst($s->name)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.course-assignments.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/course-assignments/form.blade.php ENDPATH**/ ?>