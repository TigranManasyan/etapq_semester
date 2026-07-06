<?php $__env->startSection('title', $subject->exists ? 'Խմբագրել առարկան' : 'Նոր առարկա'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($subject->exists ? 'Խմբագրել առարկան' : 'Նոր առարկա'); ?></h3>

<form method="POST" action="<?php echo e($subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($subject->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Անվանում <sup class="text-danger">*</sup></label>
        <input name="name" value="<?php echo e(old('name', $subject->name)); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Կոդ <sup class="text-danger">*</sup></label>
        <input name="code" value="<?php echo e(old('code', $subject->code)); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label" >Տևողություն <sup class="text-danger">*</sup></label>
        <input type="number" min="0"   name="duration" value="<?php echo e(old('duration', $subject->duration)); ?>" class="form-control">
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.subjects.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/subjects/form.blade.php ENDPATH**/ ?>