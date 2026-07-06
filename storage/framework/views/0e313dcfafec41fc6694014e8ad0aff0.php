<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Term sheet — <?php echo e($sheet['group']->name); ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222; }
        h1 { font-size: 14px; margin: 0 0 4px; }
        .meta { font-size: 10px; color: #555; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 4px 6px; text-align: center; }
        th { background: #eee; }
        td.name { text-align: left; }
    </style>
</head>
<body>
    <h1><?php echo e($sheet['group']->name); ?> — <?php echo e($sheet['group']->major->name); ?></h1>
    <div class="meta"><?php echo e($sheet['year']->label); ?> · <?php echo e(ucfirst($sheet['semester']->name)); ?> semester</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Ուսանող</th>
                <?php $__currentLoopData = $sheet['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($subject->code ?: $subject->name); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $sheet['students']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td class="name"><?php echo e($student->fullName()); ?></td>
                    <?php $__currentLoopData = $sheet['subjects']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $grade = $sheet['grades'][$student->id][$subject->id] ?? null; ?>
                        <td><?php echo e($grade === null ? '—' : number_format($grade, 2)); ?></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_semester\resources\views/pdf/term-sheet.blade.php ENDPATH**/ ?>