<?php $__env->startSection('title', 'الفروع'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4>الفروع</h4>
    <a class="btn btn-primary" href="<?php echo e(route('branches.create')); ?>">+ إضافة فرع</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الفرع</th><th>المدينة</th><th>المسؤول</th><th>الهاتف</th><th>المستخدمون</th><th>الأصول</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($branch->name); ?></td>
                <td><?php echo e($branch->city); ?></td>
                <td><?php echo e($branch->manager_name); ?></td>
                <td><?php echo e($branch->phone); ?></td>
                <td><span class="badge"><?php echo e($branch->users_count); ?></span></td>
                <td><span class="badge"><?php echo e($branch->assets_count); ?></span></td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="<?php echo e(route('branches.edit', $branch)); ?>">تعديل</a>
                    <form method="POST" action="<?php echo e(route('branches.destroy', $branch)); ?>"
                          onsubmit="return confirm('هل تريد حذف الفرع؟')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">لا توجد فروع بعد</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/branches/index.blade.php ENDPATH**/ ?>