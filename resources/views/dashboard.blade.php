@extends('layouts.app')
@section('title', 'لوحة المعلومات')
@section('content')
<h4 class="mb-4">لوحة المعلومات</h4>

<div class="row g-3">
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">عدد الأصول</div><div class="stat-number">{{ number_format($stats['assets']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">عدد الفروع</div><div class="stat-number">{{ number_format($stats['branches']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">تحت الصيانة</div><div class="stat-number">{{ number_format($stats['under_maintenance']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">أصول تالفة</div><div class="stat-number">{{ number_format($stats['damaged']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">طلبات صيانة مفتوحة</div><div class="stat-number">{{ number_format($stats['open_maintenance']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">جرد غير معتمد</div><div class="stat-number">{{ number_format($stats['open_inventory']) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">القيمة الإجمالية</div><div class="stat-number" style="font-size:1.3rem">{{ number_format($stats['total_cost'], 2) }}</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3"><div class="text-muted">القيمة الدفترية</div><div class="stat-number" style="font-size:1.3rem">{{ number_format($stats['total_book_value'], 2) }}</div></div></div>
</div>

<div class="row" style="margin-top:8px">
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">الأصول حسب الفئة</h4>
            @foreach($byCategory as $c)
                <div style="margin-bottom:12px">
                    <div style="display:flex;justify-content:space-between;font-size:14px">
                        <span>{{ $c['label'] }}</span><strong>{{ $c['count'] }}</strong>
                    </div>
                    <div style="background:#e8edf3;border-radius:6px;height:12px;margin-top:4px">
                        <div style="background:#1f4e79;height:12px;border-radius:6px;width:{{ $maxCategory ? round($c['count'] / $maxCategory * 100) : 0 }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">آخر طلبات الصيانة</h4>
            <table class="table">
                <thead><tr><th>الأصل</th><th>نوع العطل</th><th>الحالة</th></tr></thead>
                <tbody>
                @forelse($recentMaintenance as $m)
                    <tr>
                        <td>{{ $m->asset->name }}</td>
                        <td>{{ $m->fault_type }}</td>
                        <td><span class="badge">{{ \App\Models\Maintenance::STATUSES[$m->status] ?? $m->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">لا توجد طلبات</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
