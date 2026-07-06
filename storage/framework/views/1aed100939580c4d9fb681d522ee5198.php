<?php $__env->startSection('title', $student->exists ? 'Խմբագրել ուսանող' : 'Նոր ուսանող'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($student->exists ? 'Խմբագրել ուսանող' : 'Նոր ուսանող'); ?></h3>

<form method="POST" action="<?php echo e($student->exists ? route('admin.students.update', $student) : route('admin.students.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($student->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Անուն <sup class="text-danger">*</sup></label>
            <input name="first_name" value="<?php echo e(old('first_name', $student->first_name)); ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ազգանուն <sup class="text-danger">*</sup></label>
            <input name="last_name" value="<?php echo e(old('last_name', $student->last_name)); ?>" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Էլ․ հասցե <sup class="text-danger">*</sup></label>
        <input type="email" name="email" value="<?php echo e(old('email', $student->user?->email)); ?>" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Ուսանողի ID # <sup class="text-danger">*</sup></label>
            <input name="student_id_number" value="<?php echo e(old('student_id_number', $student->student_id_number)); ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Խումբ <sup class="text-danger">*</sup></label>
            <select name="group_id" class="form-select" required>
                <option value="">--</option>
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($g->id); ?>" <?php if(old('group_id', $student->group_id) == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?> (<?php echo e($g->major->code); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
    </div>
    <?php if($student->exists): ?>
        <div class="form-check mb-3">
            <input type="hidden" name="reset_password" value="0">
            <input class="form-check-input" type="checkbox" name="reset_password" value="1" id="reset">
            <label class="form-check-label" for="reset">Վերագործարկել գաղտնաբառը</label>
        </div>
    <?php endif; ?>
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.students.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/students/form.blade.php ENDPATH**/ ?>