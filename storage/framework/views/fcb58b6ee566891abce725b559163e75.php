<?php $__env->startSection('title', $year->exists ? 'Խմբագրել ուսումնական տարի' : 'Նոր ուսումնական տարի'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($year->exists ? 'Խմբագրել ուսումնական տարի' : 'Նոր ուսումնական տարի'); ?></h3>

<form method="POST" action="<?php echo e($year->exists ? route('admin.academic-years.update', $year) : route('admin.academic-years.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($year->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Վերնագիր (օրինակ. 2025-2026) <sup class="text-danger">*</sup></label>
        <input name="label" value="<?php echo e(old('label', $year->label)); ?>" class="form-control" required>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Սկսվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="starts_on" value="<?php echo e(old('starts_on', optional($year->starts_on)->toDateString())); ?>" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ավարտվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="ends_on" value="<?php echo e(old('ends_on', optional($year->ends_on)->toDateString())); ?>" class="form-control" required>
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" <?php if(old('is_active', $year->is_active)): echo 'checked'; endif; ?>>
        <label class="form-check-label" for="active">Նշել որպես ակտիվ</label>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.academic-years.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/academic-years/form.blade.php ENDPATH**/ ?>