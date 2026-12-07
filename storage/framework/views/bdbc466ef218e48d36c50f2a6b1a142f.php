<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'نظام تتبع الأصول'); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <style>
        .notif { background: #e53935; color: #fff; border-radius: 10px; padding: 1px 7px; font-size: 12px; margin-left: 6px; display: inline-block; min-width: 20px; text-align: center; }
    </style>
</head>
<body>
<?php if(auth()->guard()->check()): ?>
<?php $badges = \App\Support\Badges::counts(auth()->user()); ?>
<header class="topbar">
    <div class="brand">نظام تتبع الأصول</div>
    <div class="userbox">
        <span><?php echo e(auth()->user()->name); ?> — <?php echo e(auth()->user()->roleLabel()); ?></span>
        <a href="<?php echo e(route('password.edit')); ?>" style="color:#fff;font-size:14px;text-decoration:underline">تغيير كلمة المرور</a>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button class="btn btn-light btn-sm">تسجيل الخروج</button>
        </form>
    </div>
</header>

<div class="layout">
    <aside class="sidebar">
        <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">لوحة المعلومات</a>
        <a href="<?php echo e(route('assets.index')); ?>" class="<?php echo e(request()->routeIs('assets.*') ? 'active' : ''); ?>">الأصول</a>

        <a href="<?php echo e(route('maintenance.index')); ?>" class="<?php echo e(request()->routeIs('maintenance.*') ? 'active' : ''); ?>">
            <?php if(($badges['maintenance'] ?? 0) > 0): ?><span class="notif"><?php echo e($badges['maintenance']); ?></span><?php endif; ?>
            الصيانة
        </a>

        <?php if(in_array(auth()->user()->role, ['admin', 'employee'])): ?>
            <a href="<?php echo e(route('asset-status.index')); ?>" class="<?php echo e(request()->routeIs('asset-status.*') ? 'active' : ''); ?>">
                <?php if(($badges['asset-status'] ?? 0) > 0): ?><span class="notif"><?php echo e($badges['asset-status']); ?></span><?php endif; ?>
                طلبات تغيير الحالة
            </a>
        <?php endif; ?>

        <a href="<?php echo e(route('inventory.index')); ?>" class="<?php echo e(request()->routeIs('inventory.*') ? 'active' : ''); ?>">
            <?php if(($badges['inventory'] ?? 0) > 0): ?><span class="notif"><?php echo e($badges['inventory']); ?></span><?php endif; ?>
            الجرد
        </a>

        <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('reports.index')); ?>" class="<?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>">التقارير</a>
            <a href="<?php echo e(route('branches.index')); ?>" class="<?php echo e(request()->routeIs('branches.*') ? 'active' : ''); ?>">الفروع</a>
            <a href="<?php echo e(route('users.index')); ?>" class="<?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>">المستخدمون</a>
        <?php endif; ?>
    </aside>

    <main class="content">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>
<?php else: ?>
<main class="container">
    <?php echo $__env->yieldContent('content'); ?>
</main>
<?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/layouts/app.blade.php ENDPATH**/ ?>