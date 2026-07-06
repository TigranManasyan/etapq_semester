<?php $__env->startSection('title', 'Դասաբաշխումներ'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Դասաբաշխումներ</h3>
    <a href="<?php echo e(route('admin.course-assignments.create')); ?>" class="btn btn-primary">+ Նոր դասաբաշխում</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <select name="year_id" class="form-select">
            <option value="">Բոլոր տարիներ</option>
            <?php $__currentLoopData = $years; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y->id); ?>" <?php if(request('year_id') == $y->id): echo 'selected'; endif; ?>><?php echo e($y->label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="semester_id" class="form-select">
            <option value="">Բոլոր կիսամյալներ</option>
            <?php $__currentLoopData = $semesters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s->id); ?>" <?php if(request('semester_id') == $s->id): echo 'selected'; endif; ?>><?php echo e($s->academicYear->label); ?> — <?php echo e(ucfirst($s->name)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="group_id" class="form-select">
            <option value="">Բոլոր խմբերը</option>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($g->id); ?>" <?php if(request('group_id') == $g->id): echo 'selected'; endif; ?>><?php echo e($g->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="col-md-3">
        <button class="btn btn-outline-secondary w-100">Ֆիլտրել</button>
    </div>
</form>

<table class="table table-striped">
    <thead>
        <tr><th>Տարի</th><th>Կիսամյակ</th><th>Խումբ</th><th>Առարկա</th><th>Դասարան</th><th>Արգելված?</th><th></th></tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($a->academicYear->label); ?></td>
                <td><?php echo e(ucfirst($a->semester->name)); ?></td>
                <td><?php echo e($a->group->name); ?> <small class="text-muted">(<?php echo e($a->group->major->code); ?>)</small></td>
                <td><?php echo e($a->subject->name); ?></td>
                <td><?php echo e($a->teacher->fullName()); ?></td>
                <td><?php if($a->is_locked): ?><span class="badge bg-secondary">Locked</span><?php endif; ?></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" href="<?php echo e(route('admin.course-assignments.edit', $a)); ?>">Խմբագրել</a>
                    <form method="POST" action="<?php echo e(route('admin.course-assignments.destroy', $a)); ?>" class="d-inline js-delete">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit">Ջնջել</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">Դասաբաշխումներ չկան.</td></tr>
        <?php endif; ?>
    </tbody>
</table>
<?php echo e($assignments->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/course-assignments/index.blade.php ENDPATH**/ ?>