<?php $__env->startSection('title', 'طلبات تغيير الحالة'); ?>
<?php $__env->startSection('content'); ?>
<?php $isAdmin = auth()->user()->isAdmin(); ?>
<div class="page-header">
    <h4><?php echo e($isAdmin ? 'طلبات تغيير الحالة' : 'طلباتي لتغيير الحالة'); ?></h4>
    <?php if(! $isAdmin): ?>
        <a class="btn btn-primary" href="<?php echo e(route('asset-status.create')); ?>">+ طلب تغيير حالة</a>
    <?php endif; ?>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الأصل</th><th>الحالة المطلوبة</th><th>السبب</th>
                <?php if($isAdmin): ?><th>طلب من</th><?php endif; ?>
                <th>التاريخ</th><th>القرار</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($item->asset->name); ?> <div class="small text-muted"><?php echo e($item->asset->qr_code); ?></div></td>
                <td><?php echo e(\App\Models\AssetStatusRequest::TARGETS[$item->target_status] ?? $item->target_status); ?></td>
                <td><?php echo e($item->reason); ?></td>
                <?php if($isAdmin): ?><td><?php echo e($item->requester->name ?? '—'); ?></td><?php endif; ?>
                <td><?php echo e($item->created_at->format('Y-m-d')); ?></td>
                <td><span class="badge"><?php echo e(\App\Models\AssetStatusRequest::STATUSES[$item->status] ?? $item->status); ?></span></td>
                <td class="actions">
                    <?php if($isAdmin && $item->status === 'pending'): ?>
                        <form method="POST" action="<?php echo e(route('asset-status.approve', $item)); ?>" onsubmit="return confirm('الموافقة وتغيير حالة الأصل؟')"><?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-primary">موافقة</button></form>
                        <form method="POST" action="<?php echo e(route('asset-status.reject', $item)); ?>"><?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-danger">رفض</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="text-center text-muted">لا توجد طلبات</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="actions" style="justify-content:space-between;margin-top:14px">
        <?php if($items->previousPageUrl()): ?>
            <a class="btn btn-secondary btn-sm" href="<?php echo e($items->previousPageUrl()); ?>">السابق</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <span class="text-muted small">صفحة <?php echo e($items->currentPage()); ?> من <?php echo e($items->lastPage()); ?></span>
        <?php if($items->nextPageUrl()): ?>
            <a class="btn btn-secondary btn-sm" href="<?php echo e($items->nextPageUrl()); ?>">التالي</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/asset-status/index.blade.php ENDPATH**/ ?>