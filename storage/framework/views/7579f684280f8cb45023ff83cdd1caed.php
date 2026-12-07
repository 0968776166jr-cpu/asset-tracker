<?php $__env->startSection('title', 'جرد ' . $count->branch->name); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h4>جرد فرع: <?php echo e($count->branch->name); ?></h4>
        <div class="small text-muted">
            التاريخ: <?php echo e($count->count_date->format('Y-m-d')); ?> — فتحه: <?php echo e($count->creator->name ?? '—'); ?>

            — الحالة: <span class="badge"><?php echo e(\App\Models\InventoryCount::STATUSES[$count->status]); ?></span>
        </div>
    </div>
    <div class="actions">
        <?php if(auth()->user()->role === 'employee' && $count->status === 'draft'): ?>
            <form method="POST" action="<?php echo e(route('inventory.submit', $count)); ?>" onsubmit="return confirm('إنهاء العدّ وإرساله للمدير؟ بعدها لا يمكن المسح')">
                <?php echo csrf_field(); ?>
                <button class="btn btn-primary">إنهاء العدّ وإرساله للمدير</button>
            </form>
        <?php endif; ?>

        <?php if(auth()->user()->isAdmin() && $count->status === 'submitted'): ?>
            <form method="POST" action="<?php echo e(route('inventory.approve', $count)); ?>" onsubmit="return confirm('اعتماد نتيجة الجرد؟')">
                <?php echo csrf_field(); ?>
                <button class="btn btn-primary">اعتماد النتيجة</button>
            </form>
            <form method="POST" action="<?php echo e(route('inventory.reopen', $count)); ?>" onsubmit="return confirm('إرجاع الجرد للعدّ من جديد؟')">
                <?php echo csrf_field(); ?>
                <button class="btn btn-secondary">إعادة العدّ</button>
            </form>
        <?php endif; ?>

        <?php if($count->status === 'approved'): ?>
            <form method="POST" action="<?php echo e(route('inventory.hide', $count)); ?>">
                <?php echo csrf_field(); ?>
                <button class="btn btn-secondary" title="يخفى من شاشتك فقط">إخفاء من شاشتي</button>
            </form>
            <?php if(auth()->user()->isAdmin()): ?>
                <form method="POST" action="<?php echo e(route('inventory.destroy', $count)); ?>" onsubmit="return confirm('حذف الجرد نهائياً؟ لا يمكن التراجع')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger">حذف نهائي</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php if($mode === 'counter'): ?>
    <?php if($count->status === 'draft'): ?>
        <div class="card">
            <form method="POST" action="<?php echo e(route('inventory.scan', $count)); ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                <?php echo csrf_field(); ?>
                <input name="qr_code" class="form-control" style="flex:1;min-width:240px"
                       placeholder="امسح الرمز أو اكتب الرقم التسلسلي أو الصق رابط الأصل" autofocus autocomplete="off">
                <button type="button" class="btn btn-secondary" id="cam-start">مسح بالباركود</button>
                <button class="btn btn-primary">تسجيل</button>
            </form>
            <p class="small text-muted" style="margin:8px 0 0">امسح رمز كل جهاز موجود أمامك. إذا ما فيه ملصق، اكتب رقمه التسلسلي.</p>
        </div>

        <div class="card">
            
            <button type="button" class="btn btn-secondary" id="cam-stop" style="display:none">إيقاف الكاميرا</button>
            <div id="cam-msg" class="small text-muted" style="margin-top:8px"></div>
            <div id="reader" style="width:100%;max-width:420px;margin-top:10px"></div>
        </div>
        <script src="/js/html5-qrcode.min.js"></script>
        <script src="/js/scanner.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var input = document.querySelector('input[name="qr_code"]');
            AssetScanner.attach({
                button: document.getElementById('cam-start'),
                message: document.getElementById('cam-msg'),
                reader: document.getElementById('reader'),
                onText: function (text) {
                    input.value = text;
                    input.form.submit();
                }
            });
        });
        </script>
        
        <div class="card">
            <h4 class="mb-4" style="font-size:16px">أصل بدون ملصق أو غير مسجل؟ أبلغ عنه</h4>
            <form method="POST" action="<?php echo e(route('inventory.report', $count)); ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                <?php echo csrf_field(); ?>
                <input name="serial_number" class="form-control" style="flex:1;min-width:200px" placeholder="الرقم التسلسلي للجهاز" autocomplete="off" required>
                <input name="description" class="form-control" style="flex:2;min-width:240px" placeholder="وصف مختصر (اختياري)">
                <button class="btn btn-secondary">إبلاغ</button>
            </form>
        </div>

        <div class="card" style="text-align:center">
            <div class="text-muted">عدد الأصول اللي تم مسحها حتى الآن</div>
            <div class="stat-number"><?php echo e($scanned); ?></div>
        </div>
    <?php else: ?>
        <div class="card text-center text-muted">الجرد أُغلق وأُرسل للمدير للمراجعة.</div>
    <?php endif; ?>

<?php elseif($mode === 'waiting'): ?>
    <div class="card text-center text-muted">نتيجة هذا الجرد تظهر بعد اعتماد المدير.</div>

<?php else: ?>
    <div class="row">
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">الإجمالي</div><div class="stat-number"><?php echo e($total); ?></div></div></div>
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">موجود</div><div class="stat-number"><?php echo e($found); ?></div></div></div>
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">غير موجود (فرق)</div><div class="stat-number"><?php echo e($missing); ?></div></div></div>
    </div>

    <div class="card">
        <h4 class="mb-4" style="font-size:16px">الأصول ونتيجة كل واحد</h4>
        <table class="table">
            <thead>
                <tr><th>الأصل</th><th>رمز QR</th><th>الحالة في الجرد</th></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($item->asset->name); ?></td>
                    <td><span class="badge"><?php echo e($item->asset->qr_code); ?></span></td>
                    <td>
                        <?php if($item->found): ?>
                            <span class="badge">موجود</span>
                        <?php else: ?>
                            <span class="badge" style="background:#fdecea;color:#a12b1f">غير موجود</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="text-center text-muted">لا توجد أصول في هذا الفرع</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h4 class="mb-4" style="font-size:16px">مهام التصحيح من الجرد</h4>
        <table class="table">
            <thead>
                <tr><th>النوع</th><th>الأصل / الرقم التسلسلي</th><th>وصف الموظف</th><th>الحالة</th><?php if($count->status === 'approved'): ?><th></th><?php endif; ?></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $exceptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ex): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(\App\Models\InventoryException::KINDS[$ex->kind] ?? $ex->kind); ?></td>
                    <td>
                        <?php echo e($ex->asset->name ?? '—'); ?>

                        <div class="small text-muted"><?php echo e($ex->serial_number); ?></div>
                    </td>
                    <td><?php echo e($ex->description ?? '—'); ?></td>
                    <td>
                        <span class="badge"><?php echo e(\App\Models\InventoryException::STATUSES[$ex->status]); ?></span>
                        <?php if($ex->resolution_note): ?>
                            <div class="small text-muted"><?php echo e($ex->resolution_note); ?></div>
                        <?php endif; ?>
                    </td>
                    <?php if($count->status === 'approved'): ?>
                        <td>
                            <?php if($ex->status === 'open' && in_array(auth()->user()->role, ['admin', 'storekeeper'], true)): ?>
                                <form method="POST" action="<?php echo e(route('inventory.resolve', [$count, $ex])); ?>" style="display:flex;gap:6px">
                                    <?php echo csrf_field(); ?>
                                    <input name="resolution_note" class="form-control" placeholder="ملاحظة المعالجة" style="min-width:160px">
                                    <button class="btn btn-sm btn-primary">تمت المعالجة</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="5" class="text-center text-muted">لا توجد بلاغات أو استثناءات</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/inventory/show.blade.php ENDPATH**/ ?>