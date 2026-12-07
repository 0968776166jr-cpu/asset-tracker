<?php $__env->startSection('title', 'لوحة المعلومات'); ?>
<?php $__env->startSection('content'); ?>
<h4 class="mb-4">لوحة المعلومات</h4>

<div class="row g-3">
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">عدد الأصول</div><div class="stat-number"><?php echo e(number_format($stats['assets'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">عدد الفروع</div><div class="stat-number"><?php echo e(number_format($stats['branches'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">تحت الصيانة</div><div class="stat-number"><?php echo e(number_format($stats['under_maintenance'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">أصول تالفة</div><div class="stat-number"><?php echo e(number_format($stats['damaged'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">طلبات صيانة مفتوحة</div><div class="stat-number"><?php echo e(number_format($stats['open_maintenance'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">جرد غير معتمد</div><div class="stat-number"><?php echo e(number_format($stats['open_inventory'])); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">القيمة الإجمالية</div><div class="stat-number" style="font-size:1.3rem"><?php echo e(number_format($stats['total_cost'], 2)); ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">القيمة الدفترية</div><div class="stat-number" style="font-size:1.3rem"><?php echo e(number_format($stats['total_book_value'], 2)); ?></div></div></div>
</div>

<div class="row" style="margin-top:8px">
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">الأصول حسب الفئة</h4>
            <?php $__currentLoopData = $byCategory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:14px">
                        <span><?php echo e($c['label']); ?></span><strong><?php echo e($c['count']); ?></strong>
                    </div>
                    <div style="background:#e8edf3;border-radius:6px;height:12px;margin-top:4px">
                        <div style="background:#1f4e79;height:12px;border-radius:6px;width:<?php echo e($maxCategory ? round($c['count'] / $maxCategory * 100) : 0); ?>%"></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">آخر طلبات الصيانة</h4>
            <table class="table">
                <thead><tr><th>الأصل</th><th>نوع العطل</th><th>الحالة</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentMaintenance; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($m->asset->name); ?></td>
                        <td><?php echo e($m->fault_type); ?></td>
                        <td><span class="badge"><?php echo e(\App\Models\Maintenance::STATUSES[$m->status] ?? $m->status); ?></span></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="3" class="text-center text-muted">لا توجد طلبات</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/dashboard.blade.php ENDPATH**/ ?>