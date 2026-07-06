<?php $__env->startSection('title', $semester->exists ? 'Կիսամյակ խմբագրել' : 'Նոր կիսամյակ'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($semester->exists ? 'Կիսամյակ խմբագրել' : 'Նոր կիսամյակ'); ?></h3>

<form method="POST" action="<?php echo e($semester->exists ? route('admin.semesters.update', $semester) : route('admin.semesters.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($semester->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Ուսումնական տարի <sup class="text-danger">*</sup></label>
        <select name="academic_year_id" class="form-select" required>
            <option value="">-- ընտրել --</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($year->id); ?>" <?php if(old('academic_year_id', $semester->academic_year_id) == $year->id): echo 'selected'; endif; ?>><?php echo e($year->label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Կիսամյակ <sup class="text-danger">*</sup></label>
        <select name="name" class="form-select" required>
            <option value="">--</option>
            <option value="1" <?php if(old('name', $semester->name) === '1'): echo 'selected'; endif; ?>>1</option>
            <option value="2" <?php if(old('name', $semester->name) === '2'): echo 'selected'; endif; ?>>2</option>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Սկսվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="starts_on" value="<?php echo e(old('starts_on', optional($semester->starts_on)->toDateString())); ?>" class="form-control">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Ավարտվում է <sup class="text-danger">*</sup></label>
            <input type="date" name="ends_on" value="<?php echo e(old('ends_on', optional($semester->ends_on)->toDateString())); ?>" class="form-control">
        </div>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="is_active" value="0">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" <?php if(old('is_active', $semester->is_active)): echo 'checked'; endif; ?>>
        <label class="form-check-label" for="active">Ակտիվ</label>
    </div>

    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.semesters.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/semesters/form.blade.php ENDPATH**/ ?>