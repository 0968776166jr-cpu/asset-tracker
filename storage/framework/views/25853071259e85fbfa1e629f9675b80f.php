<?php $__env->startSection('title', 'الصيانة'); ?>
<?php $__env->startSection('content'); ?>
<?php $role = auth()->user()->role; $isEmployee = $role === 'employee'; ?>
<div class="page-header">
    <h4><?php echo e($isEmployee ? 'طلباتي للصيانة' : 'طلبات الصيانة'); ?></h4>
    <?php if($isEmployee): ?>
        <a class="btn btn-primary" href="<?php echo e(route('maintenance.create')); ?>">+ طلب صيانة</a>
    <?php endif; ?>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الأصل</th><th>نوع العطل</th>
                <?php if (! ($isEmployee)): ?><th>طلب من</th><?php endif; ?>
                <th>التاريخ</th><th>التكلفة</th><th>رقم الفاتورة</th><th>الحالة</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td>
                    <?php echo e($item->asset->name); ?>

                    <div class="small text-muted"><?php echo e($item->asset->qr_code); ?></div>
                </td>
                <td><?php echo e($item->fault_type); ?></td>
                <?php if (! ($isEmployee)): ?><td><?php echo e($item->requester->name ?? '—'); ?></td><?php endif; ?>
                <td><?php echo e($item->created_at->format('Y-m-d')); ?></td>
                <td><?php echo e(number_format($item->cost, 2)); ?></td>
                <td><?php echo e($item->invoice_number ?? '—'); ?></td>
                <td><span class="badge"><?php echo e(\App\Models\Maintenance::STATUSES[$item->status] ?? $item->status); ?></span></td>
                <td class="actions">
                    <?php if($item->status === 'requested' && $role === 'admin'): ?>
                        <form method="POST" action="<?php echo e(route('maintenance.approve', $item)); ?>" onsubmit="return confirm('اعتماد الطلب؟ الأصل سيتحول لتحت الصيانة')"><?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-primary">اعتماد</button></form>
                    <?php endif; ?>
                    <?php if($item->status === 'approved' && $item->requested_by === auth()->id()): ?>
                        <form method="POST" action="<?php echo e(route('maintenance.receive', $item)); ?>"><?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-primary">تأكيد الاستلام</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="8" class="text-center text-muted">لا توجد طلبات صيانة</td></tr>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/maintenance/index.blade.php ENDPATH**/ ?>