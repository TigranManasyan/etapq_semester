<?php $__env->startSection('title', 'My groups'); ?>

<?php $__env->startSection('content'); ?>
<h3>Իմ խմբերը</h3>

<?php if($grouped->isEmpty()): ?>
    <p class="text-muted">Դուք չունեք խումբ:</p>
<?php endif; ?>

<?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $majorName => $byGroup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <h5 class="mt-4"><?php echo e($majorName); ?></h5>
    <?php $__currentLoopData = $byGroup; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupName => $assignments): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card mb-3">
            <div class="card-header"><strong><?php echo e($groupName); ?></strong></div>
            <div class="list-group list-group-flush">
                <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('teacher.assignments.show', $a)); ?>"
                       class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>
                            <?php echo e($a->subject->name); ?>

                            <small class="text-muted">— <?php echo e($a->academicYear->label); ?> <?php echo e(ucfirst($a->semester->name)); ?></small>
                        </span>
                        <?php if($a->is_locked): ?>
                            <span class="badge bg-secondary">Locked</span>
                        <?php else: ?>
                            <span class="badge bg-success">Բացել</span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/teacher/dashboard.blade.php ENDPATH**/ ?>