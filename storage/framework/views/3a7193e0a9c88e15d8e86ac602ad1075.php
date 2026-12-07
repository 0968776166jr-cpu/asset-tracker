<?php $__env->startSection('title', $branch->exists ? 'تعديل فرع' : 'إضافة فرع'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:700px">
    <h4 class="mb-4"><?php echo e($branch->exists ? 'تعديل فرع' : 'إضافة فرع'); ?></h4>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e($branch->exists ? route('branches.update', $branch) : route('branches.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($branch->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">اسم الفرع *</label>
                <input name="name" value="<?php echo e(old('name', $branch->name)); ?>"
                       class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">المدينة</label>
                <input name="city" value="<?php echo e(old('city', $branch->city)); ?>" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">العنوان</label>
                <input name="address" value="<?php echo e(old('address', $branch->address)); ?>" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الهاتف</label>
                <input name="phone" value="<?php echo e(old('phone', $branch->phone)); ?>" class="form-control">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">اسم مسؤول الفرع</label>
                <input name="manager_name" value="<?php echo e(old('manager_name', $branch->manager_name)); ?>" class="form-control">
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary">حفظ</button>
            <a class="btn btn-secondary" href="<?php echo e(route('branches.index')); ?>">إلغاء</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/branches/form.blade.php ENDPATH**/ ?>