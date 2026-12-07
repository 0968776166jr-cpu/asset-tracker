<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
<style>
    @media print {
        .sidebar, .topbar, .noprint { display: none !important; }
        .content { padding: 0 !important; }
        body { background: #fff; }
        .card { box-shadow: none; border: 1px solid #ccc; }
    }
</style>

<div class="page-header noprint">
    <h4><?php echo e($title); ?></h4>
    <div class="actions">
        <a class="btn btn-secondary" href="<?php echo e(route('reports.index')); ?>">رجوع</a>
        <button class="btn btn-primary" onclick="window.print()">طباعة / حفظ PDF</button>
    </div>
</div>

<div class="card noprint">
    <?php if($type === 'inventory'): ?>
        <form method="GET" action="<?php echo e(route('reports.show', $type)); ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <select name="count_id" class="form-select" style="flex:1;min-width:280px">
                <option value="">— اختر جرداً —</option>
                <?php $__currentLoopData = $inventoryCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if((string) $selectedCount === (string) $c->id): echo 'selected'; endif; ?>>
                        <?php echo e($c->branch->name); ?> — <?php echo e($c->count_date->format('Y-m-d')); ?> (<?php echo e(\App\Models\InventoryCount::STATUSES[$c->status]); ?>)
                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <button class="btn btn-primary">عرض</button>
        </form>
    <?php else: ?>
        <form method="GET" action="<?php echo e(route('reports.show', $type)); ?>" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <select name="branch_id" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفروع</option>
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($b->id); ?>" <?php if((string) request('branch_id') === (string) $b->id): echo 'selected'; endif; ?>><?php echo e($b->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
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
            <button class="btn btn-primary">تطبيق</button>
            <a class="btn btn-secondary" href="<?php echo e(route('reports.show', $type)); ?>">مسح</a>
        </form>
    <?php endif; ?>
</div>

<?php if($type === 'inventory' && empty($sections)): ?>
    <div class="card text-center text-muted">اختر جرداً من القائمة لعرض الأصول غير الموجودة فيه</div>
<?php endif; ?>

<?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="card">
        <h4 class="mb-4"><?php echo e($section['title']); ?></h4>
        <table class="table">
            <thead>
                <tr><?php $__currentLoopData = $section['columns']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th><?php echo e($col); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $section['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr><?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><?php echo e($cell); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="<?php echo e(count($section['columns'])); ?>" class="text-center text-muted">لا توجد بيانات</td></tr>
            <?php endif; ?>
            </tbody>
            <?php if(!empty($section['totals'])): ?>
            <tfoot>
                <tr><?php $__currentLoopData = $section['totals']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><strong><?php echo e($t); ?></strong></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
            </tfoot>
            <?php endif; ?>
        </table>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\assest-tracker\resources\views/reports/show.blade.php ENDPATH**/ ?>