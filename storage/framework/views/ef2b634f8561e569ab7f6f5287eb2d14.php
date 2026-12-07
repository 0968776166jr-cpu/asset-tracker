<?php $__env->startSection('title', 'طلب تغيير حالة'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:600px">
    <h4 class="mb-4">طلب تغيير حالة أصل</h4>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('asset-status.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">رمز الأصل *</label>
            <input name="asset_code" value="<?php echo e(old('asset_code')); ?>" class="form-control"
                   placeholder="مثل AST-0001" autocomplete="off" required>
        </div>
        <div class="mb-3">
            <label class="form-label">الحالة المطلوبة *</label>
            <select name="target_status" class="form-select" required>
                <option value="">— اختر —</option>
                <?php $__currentLoopData = \App\Models\AssetStatusRequest::TARGETS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($k); ?>" <?php if(old('target_status') === $k): echo 'selected'; endif; ?>><?php echo e($v); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">السبب *</label>
            <textarea name="reason" class="form-control" rows="3" required><?php echo e(old('reason')); ?></textarea>
        </div>
        <p class="small text-muted">الطلب يحتاج موافقة المدير قبل ما تتغير حالة الأصل.</p>
        <div class="actions">
            <button class="btn btn-primary">إرسال للمدير</button>
            <a class="btn btn-secondary" href="<?php echo e(route('asset-status.index')); ?>">إلغاء</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/asset-status/create.blade.php ENDPATH**/ ?>