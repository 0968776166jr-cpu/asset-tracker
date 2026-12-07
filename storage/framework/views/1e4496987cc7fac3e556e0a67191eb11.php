<?php $__env->startSection('title', $asset->name); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4><?php echo e($asset->name); ?></h4>
    <div class="actions">
        <?php if(in_array(auth()->user()->role, ['admin', 'storekeeper'])): ?>
            <a class="btn btn-secondary" href="<?php echo e(route('assets.edit', $asset)); ?>">تعديل</a>
            <a class="btn btn-primary" href="<?php echo e(route('assets.card', $asset)); ?>">طباعة البطاقة</a>
        <?php endif; ?>
        <?php if(auth()->user()->isAdmin()): ?>
            <form method="POST" action="<?php echo e(route('assets.destroy', $asset)); ?>" onsubmit="return confirm('هل تريد حذف الأصل؟')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button class="btn btn-danger">حذف</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <table class="table">
                <tbody>
                    <tr><th>رمز QR</th><td><?php echo e($asset->qr_code); ?></td></tr>
                    <tr><th>الرقم التسلسلي</th><td><?php echo e($asset->serial_number); ?></td></tr>
                    <tr><th>الفئة</th><td><?php echo e(\App\Models\Asset::CATEGORIES[$asset->category] ?? $asset->category); ?></td></tr>
                    <tr><th>الحالة</th><td><?php echo e(\App\Models\Asset::STATUSES[$asset->status] ?? $asset->status); ?></td></tr>
                    <tr><th>الفرع</th><td><?php echo e($asset->branch->name ?? '—'); ?></td></tr>
                    <tr><th>المسؤول</th><td><?php echo e($asset->currentCustodian ? $asset->currentCustodian->name . ' — رقم وظيفي: ' . ($asset->currentCustodian->employee_number ?? '—') . ' — هاتف: ' . ($asset->currentCustodian->phone ?? '—') : '—'); ?></td></tr>
                    <tr><th>طريقة الاقتناء</th><td><?php echo e(\App\Models\Asset::ACQUISITION_TYPES[$asset->acquisition_type] ?? $asset->acquisition_type); ?></td></tr>
                    <tr><th>تاريخ الاقتناء</th><td><?php echo e($asset->acquisition_date->format('Y-m-d')); ?></td></tr>
                    <tr><th>التكلفة</th><td><?php echo e(number_format($asset->cost, 2)); ?></td></tr>
                    <tr><th>العمر الافتراضي</th><td><?php echo e($asset->useful_life_years); ?> سنة</td></tr>
                    <tr><th>القيمة التخريدية</th><td><?php echo e(number_format($asset->residual_value, 2)); ?></td></tr>
                    <tr><th>الإهلاك السنوي</th><td><?php echo e(number_format($asset->annualDepreciation(), 2)); ?></td></tr>
                    <tr><th>مجمع الإهلاك</th><td><?php echo e(number_format($asset->accumulated_depreciation, 2)); ?></td></tr>
                    <tr><th>القيمة الدفترية</th><td><strong><?php echo e(number_format($asset->book_value, 2)); ?></strong></td></tr>
                    <tr><th>المانح</th><td><?php echo e($asset->donor_name ?? '—'); ?></td></tr>
                    <tr><th>شروط المانح</th><td><?php echo e($asset->donor_conditions ?? '—'); ?></td></tr>
                    <tr><th>قيد المانح</th>
                        <td>
                            <?php echo e($asset->restriction_status === 'restricted' ? 'مقيد' : 'غير مقيد'); ?>

                            <?php if($asset->restriction_type): ?>
                                (<?php echo e($asset->restriction_type === 'temporary' ? 'مؤقت' : 'دائم'); ?>)
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr><th>انتهاء الضمان</th><td><?php echo e(optional($asset->warranty_end_date)->format('Y-m-d') ?? '—'); ?></td></tr>
                    <tr><th>الوصف</th><td><?php echo e($asset->description ?? '—'); ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card" style="text-align:center">
            <h4>رمز QR</h4>
            <div style="margin:12px 0"><?php echo $qrSvg; ?></div>
            <p class="small text-muted">امسح الرمز لعرض بيانات الأصل</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/assets/show.blade.php ENDPATH**/ ?>