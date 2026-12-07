<?php $__env->startSection('title', 'التقارير'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4>التقارير</h4>
</div>

<div class="row">
    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-6">
            <a href="<?php echo e(route('reports.show', $key)); ?>" style="text-decoration:none;color:inherit">
                <div class="card" style="cursor:pointer">
                    <h4 style="margin-bottom:4px"><?php echo e($label); ?></h4>
                    <div class="small text-muted">اضغط لعرض التقرير وطباعته أو حفظه كملف PDF</div>
                </div>
            </a>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/reports/index.blade.php ENDPATH**/ ?>