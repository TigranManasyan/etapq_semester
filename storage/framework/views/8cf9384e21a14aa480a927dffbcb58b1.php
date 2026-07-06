<?php $__env->startSection('title', 'Նոր ծանուցում'); ?>

<?php $__env->startSection('content'); ?>
<h3>Նոր ծանուցում</h3>

<form method="POST" action="<?php echo e(route('admin.broadcasts.store')); ?>">
    <?php echo csrf_field(); ?>
    <div class="mb-3">
        <label class="form-label">Լսարան <sup class="text-danger">*</sup></label>
        <select name="audience" class="form-select" required>
            <option value="all">Բոլորին</option>
            <option value="students">Միայն ուսանողներին</option>
            <option value="teachers">Միայն ուսուցիչներին</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Վերնագիր <sup class="text-danger">*</sup></label>
        <input name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Բովանդակություն <sup class="text-danger">*</sup></label>
        <textarea name="body" rows="5" class="form-control" required></textarea>
    </div>
    <button class="btn btn-primary">Պահպանել</button>
    <a class="btn btn-link" href="<?php echo e(route('admin.broadcasts.index')); ?>">Չեղարկել</a>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/notifications/create.blade.php ENDPATH**/ ?>