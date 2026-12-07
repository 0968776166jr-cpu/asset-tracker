<?php $__env->startSection('title', 'الجرد'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4>الجرد</h4>
    <?php if(auth()->user()->isAdmin()): ?>
        <a class="btn btn-primary" href="<?php echo e(route('inventory.create')); ?>">+ فتح جرد جديد</a>
    <?php endif; ?>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الفرع</th><th>التاريخ</th><th>فتحه</th><th>الموجود / الإجمالي</th><th>الحالة</th><th></th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $counts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($c->branch->name); ?></td>
                <td><?php echo e($c->count_date->format('Y-m-d')); ?></td>
                <td><?php echo e($c->creator->name ?? '—'); ?></td>
                <td>
                    <?php if(auth()->user()->isAdmin() || $c->status === 'approved'): ?>
                        <?php echo e($c->found_count); ?> / <?php echo e($c->items_count); ?>

                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
                <td><span class="badge"><?php echo e(\App\Models\InventoryCount::STATUSES[$c->status] ?? $c->status); ?></span></td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="<?php echo e(route('inventory.show', $c)); ?>">عرض</a>
                    <?php if($c->status === 'approved'): ?>
                        <form method="POST" action="<?php echo e(route('inventory.hide', $c)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-sm btn-secondary" title="يخفى من شاشتك فقط">إخفاء</button>
                        </form>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <form method="POST" action="<?php echo e(route('inventory.destroy', $c)); ?>"
                                  onsubmit="return confirm('حذف الجرد نهائياً؟ لا يمكن التراجع')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center text-muted">لا توجد عمليات جرد</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="actions" style="justify-content:space-between;margin-top:14px">
        <?php if($counts->previousPageUrl()): ?>
            <a class="btn btn-secondary btn-sm" href="<?php echo e($counts->previousPageUrl()); ?>">السابق</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <span class="text-muted small">صفحة <?php echo e($counts->currentPage()); ?> من <?php echo e($counts->lastPage()); ?></span>
        <?php if($counts->nextPageUrl()): ?>
            <a class="btn btn-sm btn-secondary" href="<?php echo e($counts->nextPageUrl()); ?>">التالي</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/inventory/index.blade.php ENDPATH**/ ?>