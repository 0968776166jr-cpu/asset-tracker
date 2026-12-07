<?php $__env->startSection('title', 'طلب صيانة'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:600px">
    <h4 class="mb-4">طلب صيانة</h4>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('maintenance.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">رمز الأصل *</label>
            <input name="asset_code" value="<?php echo e(old('asset_code')); ?>" class="form-control"
                   placeholder="مثل AST-0001" autocomplete="off" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نوع العطل *</label>
            <select name="fault_type" class="form-select" required>
                <option value="">— اختر —</option>
                <?php $__currentLoopData = \App\Models\Maintenance::FAULT_TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($t); ?>" <?php if(old('fault_type') === $t): echo 'selected'; endif; ?>><?php echo e($t); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">وصف المشكلة</label>
            <textarea name="description" class="form-control" rows="2"><?php echo e(old('description')); ?></textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">تكلفة الصيانة (من الفاتورة) *</label>
                <input type="number" step="0.01" min="0" name="cost" value="<?php echo e(old('cost')); ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">رقم الفاتورة *</label>
                <input name="invoice_number" value="<?php echo e(old('invoice_number')); ?>" class="form-control" required>
            </div>
        </div>
        <p class="small text-muted">بعد الإرسال، المدير يعتمد الطلب، والأصل يتحول تلقائياً لتحت الصيانة.</p>
        <div class="actions">
            <button class="btn btn-primary">إرسال الطلب</button>
            <a class="btn btn-secondary" href="<?php echo e(route('maintenance.index')); ?>">إلغاء</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/maintenance/create.blade.php ENDPATH**/ ?>