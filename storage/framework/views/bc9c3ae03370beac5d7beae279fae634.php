<?php $__env->startSection('title', 'Bulk imports'); ?>

<?php $__env->startSection('content'); ?>
<h3>Bulk imports</h3>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Students</h5>
                <p class="text-muted small">CSV/XLSX columns: <code>first_name</code>, <code>last_name</code>, <code>email</code>, <code>student_id_number</code>, <code>major_code</code>, <code>group_name</code></p>
                <form method="POST" action="<?php echo e(route('admin.imports.students')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="file" name="file" required class="form-control mb-3" accept=".csv,.xlsx,.xls">
                    <button class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Teachers</h5>
                <p class="text-muted small">CSV/XLSX columns: <code>first_name</code>, <code>last_name</code>, <code>email</code>, <code>phone</code></p>
                <form method="POST" action="<?php echo e(route('admin.imports.teachers')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="file" name="file" required class="form-control mb-3" accept=".csv,.xlsx,.xls">
                    <button class="btn btn-primary">Upload</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_semester\resources\views/admin/imports/index.blade.php ENDPATH**/ ?>