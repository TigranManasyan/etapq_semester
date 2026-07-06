<?php $__env->startSection('title', 'Ծանուցումներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Ծանուցումներ</h3>
    <a href="<?php echo e(route('admin.broadcasts.create')); ?>" class="btn btn-primary">+ Նոր ծանուցում</a>
</div>

<table class="table table-striped">
    <thead><tr><th>Ուղարկվել է</th><th>Լսարանը</th><th>Վերնագիր</th><th>Կարգավիճակ</th></tr></thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $broadcasts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($b->created_at->diffForHumans()); ?></td>
                <td><span class="badge bg-secondary"><?php echo e($b->audience); ?></span></td>
                <td><?php echo e($b->title); ?><div class="small text-muted"><?php echo e(Str::limit($b->body, 120)); ?></div></td>
                <td><?php echo e($b->author?->name); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="4" class="text-center text-muted">Ծանուցումներ չեն գտնվել:</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($broadcasts->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/notifications/index.blade.php ENDPATH**/ ?>