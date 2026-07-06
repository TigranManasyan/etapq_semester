<?php $__env->startSection('title', $teacher->exists ? 'Խմբագրել դասախոս' : 'Նոր դասախոս'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($teacher->exists ? 'Խմբագրել դասախոս' : 'Նոր դասախոս'); ?></h3>

<form method="POST" action="<?php echo e($teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($teacher->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Անուն <sup class="text-danger">*</sup></label>
            <input name="first_name" value="<?php echo e(old('first_name', $teacher->first_name)); ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ազգանուն <sup class="text-danger">*</sup></label>
            <input name="last_name" value="<?php echo e(old('last_name', $teacher->last_name)); ?>" class="form-control" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">էլ․ հասցե <sup class="text-danger">*</sup></label>
        <input type="email" name="email" value="<?php echo e(old('email', $teacher->user?->email)); ?>" class="form-control" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Հեռախոս <sup class="text-danger">*</sup></label>
            <input name="phone" value="<?php echo e(old('phone', $teacher->phone)); ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Աշխատակից է <sup class="text-danger">*</sup></label>
            <input type="date" name="hired_at" value="<?php echo e(old('hired_at', optional($teacher->hired_at)->toDateString())); ?>" class="form-control" required>
        </div>
    </div>

    <?php if($teacher->exists): ?>
        <div class="form-check mb-3">
            <input type="hidden" name="reset_password" value="0">
            <input class="form-check-input" type="checkbox" name="reset_password" value="1" id="reset">
            <label class="form-check-label" for="reset">Վերականգնել գաղտնաբառը</label>
        </div>
    <?php endif; ?>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.teachers.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/teachers/form.blade.php ENDPATH**/ ?>