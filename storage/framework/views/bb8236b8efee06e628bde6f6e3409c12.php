<?php $__env->startSection('title', 'بدء جرد'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:600px">
    <h4 class="mb-4">بدء جرد جديد</h4>
    <p class="small text-muted">سيتم تحميل كل أصول الفرع المختار (غير المتخلص منها) لتسجيل الموجود منها.</p>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('inventory.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">الفرع *</label>
            <select name="branch_id" class="form-select" required>
                <option value="">— اختر الفرع —</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>" <?php if((string) old('branch_id') === (string) $b->id): echo 'selected'; endif; ?>><?php echo e($b->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="2"><?php echo e(old('notes')); ?></textarea>
        </div>
        <div class="actions">
            <button class="btn btn-primary">بدء الجرد</button>
            <a class="btn btn-secondary" href="<?php echo e(route('inventory.index')); ?>">إلغاء</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/inventory/create.blade.php ENDPATH**/ ?>