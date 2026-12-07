<?php $__env->startSection('title', 'المستخدمون'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4>المستخدمون</h4>
    <a class="btn btn-primary" href="<?php echo e(route('users.create')); ?>">+ إضافة مستخدم</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الاسم</th><th>الدور</th><th>الفرع</th><th>البريد</th><th>الهاتف</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($user->name); ?></td>
                <td><span class="badge"><?php echo e($user->roleLabel()); ?></span></td>
                <td><?php echo e($user->branch->name ?? '—'); ?></td>
                <td><?php echo e($user->email); ?></td>
                <td><?php echo e($user->phone); ?></td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="<?php echo e(route('users.edit', $user)); ?>">تعديل</a>
                    <?php if($user->id !== auth()->id()): ?>
                    <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>"
                          onsubmit="return confirm('هل تريد حذف المستخدم؟')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">لا يوجد مستخدمون</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/users/index.blade.php ENDPATH**/ ?>