<?php $__env->startSection('title', $group->exists ? 'Խմբագրել խումբ' : 'Նոր խումբ'); ?>

<?php $__env->startSection('content'); ?>
<h3><?php echo e($group->exists ? 'Խմբագրել խումբ' : 'Նոր խումբ'); ?></h3>

<form method="POST" action="<?php echo e($group->exists ? route('admin.groups.update', $group) : route('admin.groups.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($group->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">Անվանում <sup class="text-danger">*</sup></label>
        <input name="name" value="<?php echo e(old('name', $group->name)); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Մասնագիտություն <sup class="text-danger">*</sup></label>
        <select name="major_id" class="form-select" required>
            <option value="">--</option>
            <?php $__currentLoopData = $majors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($m->id); ?>" <?php if(old('major_id', $group->major_id) == $m->id): echo 'selected'; endif; ?>><?php echo e($m->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div> 
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.groups.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/groups/form.blade.php ENDPATH**/ ?>