<?php $__env->startSection('title', 'الأصول'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h4>الأصول</h4>
    <?php if(!$isEmployee && in_array(auth()->user()->role, ['admin', 'storekeeper'])): ?>
        <a class="btn btn-primary" href="<?php echo e(route('assets.create')); ?>">+ تسجيل أصل</a>
    <?php endif; ?>
</div>

<div class="card">
    <?php if($isEmployee): ?>
        <form method="GET" action="<?php echo e(route('assets.index')); ?>" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center">
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="flex:1;min-width:240px"
                   placeholder="اكتب رمز الأصل كاملاً مثل AST-0001" autocomplete="off">
            <button class="btn btn-primary">بحث</button>
        </form>
    <?php else: ?>
        <form method="GET" action="<?php echo e(route('assets.index')); ?>" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center">
            <input name="q" value="<?php echo e(request('q')); ?>" class="form-control" style="flex:2;min-width:220px"
                   placeholder="ابحث بالاسم أو الرقم التسلسلي أو رمز QR">
            <select name="category" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفئات</option>
                <?php $__currentLoopData = \App\Models\Asset::CATEGORIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('category') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="status" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الحالات</option>
                <?php $__currentLoopData = \App\Models\Asset::STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(request('status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <select name="branch_id" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفروع</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>" <?php if((string) request('branch_id') === (string) $b->id): echo 'selected'; endif; ?>><?php echo e($b->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-primary">بحث</button>
            <button type="button" class="btn btn-secondary" id="cam-start">مسح بالباركود</button>
            <a class="btn btn-secondary" href="<?php echo e(route('assets.index')); ?>">مسح</a>
        </form>
    <?php endif; ?>

    <?php if($isEmployee && request('q') === null): ?>
        <div class="text-center text-muted" style="padding:30px 0">اكتب رمز الأصل أو امسحه لعرض بياناته</div>
    <?php else: ?>
        <div id="cam-msg" class="small text-muted" style="margin-bottom:8px"></div>
    <div id="reader" style="width:100%;max-width:420px;margin:0 0 12px"></div>
    <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th><th>رمز QR</th>
                    <?php if (! ($isEmployee)): ?><th>الفئة</th><th>الفرع</th><th>الحالة</th><th>القيمة الدفترية</th><?php endif; ?>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $assets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $asset): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($asset->name); ?></td>
                    <td><span class="badge"><?php echo e($asset->qr_code); ?></span></td>
                    <?php if (! ($isEmployee)): ?>
                        <td><?php echo e(\App\Models\Asset::CATEGORIES[$asset->category] ?? $asset->category); ?></td>
                        <td><?php echo e($asset->branch->name ?? '—'); ?></td>
                        <td><?php echo e(\App\Models\Asset::STATUSES[$asset->status] ?? $asset->status); ?></td>
                        <td><?php echo e(number_format($asset->book_value, 2)); ?></td>
                    <?php endif; ?>
                    <td><a class="btn btn-sm btn-secondary" href="<?php echo e(route('assets.show', $asset)); ?>">عرض</a></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted">لا توجد أصول مطابقة</td></tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="actions" style="justify-content:space-between;margin-top:14px">
            <?php if($assets->previousPageUrl()): ?>
                <a class="btn btn-secondary btn-sm" href="<?php echo e($assets->previousPageUrl()); ?>">السابق</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
            <span class="text-muted small">صفحة <?php echo e($assets->currentPage()); ?> من <?php echo e($assets->lastPage()); ?></span>
            <?php if($assets->nextPageUrl()): ?>
                <a class="btn btn-secondary btn-sm" href="<?php echo e($assets->nextPageUrl()); ?>">التالي</a>
            <?php else: ?>
                <span></span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<script src="/js/html5-qrcode.min.js"></script>
<script src="/js/scanner.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    AssetScanner.attach({
        button: document.getElementById('cam-start'),
        message: document.getElementById('cam-msg'),
        reader: document.getElementById('reader'),
        onText: function (text) {
            window.location.href = '<?php echo e(route("assets.lookup")); ?>?code=' + encodeURIComponent(text);
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/assets/index.blade.php ENDPATH**/ ?>