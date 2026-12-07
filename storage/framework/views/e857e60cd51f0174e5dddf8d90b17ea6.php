<?php $__env->startSection('title', 'الرئيسية'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">أهلاً <?php echo e(auth()->user()->name); ?></h4>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">ماذا تريد أن تفعل؟</h4>
            <p class="text-muted">من القائمة الجانبية تقدر:</p>
            <ul>
                <li><strong>الأصول:</strong> تبحث عن أصل برمزه وتشوف بياناته.</li>
                <li><strong>الصيانة:</strong> ترسل طلب صيانة لأي جهاز فيه عطل.</li>
                <li><strong>الجرد:</strong> تمسح رموز الأصول الموجودة أثناء الجرد المفتوح.</li>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/dashboard-employee.blade.php ENDPATH**/ ?>