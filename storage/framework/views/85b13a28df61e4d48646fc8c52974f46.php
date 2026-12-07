<?php $__env->startSection('title', $user->exists ? 'تعديل مستخدم' : 'إضافة مستخدم'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:700px">
    <h4 class="mb-4"><?php echo e($user->exists ? 'تعديل مستخدم' : 'إضافة مستخدم'); ?></h4>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e($user->exists ? route('users.update', $user) : route('users.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($user->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم الكامل *</label>
                <input name="name" value="<?php echo e(old('name', $user->name)); ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الرقم الوظيفي</label>
                <input name="employee_number" value="<?php echo e(old('employee_number', $user->employee_number)); ?>" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">البريد الإلكتروني *</label>
                <input type="email" name="email" value="<?php echo e(old('email', $user->email)); ?>" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الهاتف</label>
                <input name="phone" value="<?php echo e(old('phone', $user->phone)); ?>" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الدور *</label>
                <select name="role" class="form-select" required>
                    <?php $__currentLoopData = \App\Models\User::ROLES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(old('role', $user->role ?? 'employee') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">— بدون فرع —</option>
                    <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($branch->id); ?>" <?php if((string) old('branch_id', $user->branch_id) === (string) $branch->id): echo 'selected'; endif; ?>><?php echo e($branch->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">
                    كلمة المرور <?php echo e($user->exists ? '(اتركها فارغة إذا لا تريد تغييرها)' : '*'); ?>

                </label>
                <input type="password" name="password" class="form-control" <?php echo e($user->exists ? '' : 'required'); ?>>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary">حفظ</button>
            <a class="btn btn-secondary" href="<?php echo e(route('users.index')); ?>">إلغاء</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/users/form.blade.php ENDPATH**/ ?>