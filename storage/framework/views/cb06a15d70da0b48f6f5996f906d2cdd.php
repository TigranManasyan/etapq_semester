<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php if(auth()->guard()->check()): ?><meta name="user-id" content="<?php echo e(auth()->id()); ?>"><?php endif; ?>
    <title><?php echo $__env->yieldContent('title', 'Academic Records'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>
<?php if(auth()->guard()->check()): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>"><?php echo e(config('app.name')); ?></a>

            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <?php if(auth()->user()->isAdmin()): ?>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.majors.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.majors.index')); ?>">Մասնագիտություն</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.academic-years.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.academic-years.index')); ?>">Տարիներ</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.semesters.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.semesters.index')); ?>">Կիսամյակներ</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.subjects.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.subjects.index')); ?>">Առարկա</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.teachers.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.teachers.index')); ?>">Դասախոս</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.groups.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.groups.index')); ?>">Խումբ</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.students.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.students.index')); ?>">Ուսանող</a></li>
                        <li class="nav-item "><a class="nav-link <?php if(Route::is('admin.course-assignments.index')): ?> active <?php endif; ?>" href="<?php echo e(route('admin.course-assignments.index')); ?>">Դասաբաշխում</a></li>
                        <li class="nav-item <?php if(Route::is('admin.term-sheets.form')): ?> active <?php endif; ?>"><a class="nav-link" href="<?php echo e(route('admin.term-sheets.form')); ?>">Ամփոփագիր</a></li>
                        
                        
                    <?php endif; ?>

                    <?php if(auth()->user()->isTeacher()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('teacher.dashboard')); ?>">Իմ խմբերը</a></li>
                    <?php endif; ?>

                    <?php if(auth()->user()->isStudent()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo e(route('student.dashboard')); ?>">Իմ ամփոփագիրը</a></li>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item">
                        <span class="nav-link disabled"><?php echo e(auth()->user()->name); ?> (<?php echo e(auth()->user()->role); ?>)</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-link nav-link" type="submit">Դուրս գալ</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
<?php endif; ?>

<main class="container-fluid">
    <?php if(session('status')): ?>
        <div class="alert alert-success"><?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($err); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\new_semester\resources\views/layouts/app.blade.php ENDPATH**/ ?>