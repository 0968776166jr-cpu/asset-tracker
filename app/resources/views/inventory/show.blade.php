@extends('layouts.app')
@section('title', 'جرد ' . $count->branch->name)
@section('content')
<div class="page-header">
    <div>
        <h4>جرد فرع: {{ $count->branch->name }}</h4>
        <div class="small text-muted">
            التاريخ: {{ $count->count_date->format('Y-m-d') }} — فتحه: {{ $count->creator->name ?? '—' }}
            — الحالة: <span class="badge">{{ \App\Models\InventoryCount::STATUSES[$count->status] }}</span>
        </div>
    </div>
    <div class="actions">
        @if(auth()->user()->role === 'employee' && $count->status === 'draft')
            <form method="POST" action="{{ route('inventory.submit', $count) }}" onsubmit="return confirm('إنهاء العدّ وإرساله للمدير؟ بعدها لا يمكن المسح')">
                @csrf
                <button class="btn btn-primary">إنهاء العدّ وإرساله للمدير</button>
            </form>
        @endif
        @if(auth()->user()->isAdmin() && $count->status === 'submitted')
            <form method="POST" action="{{ route('inventory.approve', $count) }}" onsubmit="return confirm('اعتماد نتيجة الجرد؟')">
                @csrf
                <button class="btn btn-primary">اعتماد النتيجة</button>
            </form>
            <form method="POST" action="{{ route('inventory.reopen', $count) }}" onsubmit="return confirm('إرجاع الجرد للعدّ من جديد؟')">
                @csrf
                <button class="btn btn-secondary">إعادة العدّ</button>
            </form>
        @endif
    </div>
</div>

@if($mode === 'counter')
    @if($count->status === 'draft')
        <div class="card">
            <form method="POST" action="{{ route('inventory.scan', $count) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                @csrf
                <input name="qr_code" class="form-control" style="flex:1;min-width:240px"
                       placeholder="امسح رمز الأصل" autofocus autocomplete="off">
                <button class="btn btn-primary">تسجيل</button>
            </form>
            <p class="small text-muted" style="margin:8px 0 0">امسح رمز كل جهاز موجود أمامك في الفرع.</p>
        </div>
        <div class="card" style="text-align:center">
            <div class="text-muted">عدد الأصول اللي تم مسحها حتى الآن</div>
            <div class="stat-number">{{ $scanned }}</div>
        </div>
    @else
        <div class="card text-center text-muted">الجرد مغلق ولا يمكن المسح فيه.</div>
    @endif

@elseif($mode === 'waiting')
    <div class="card text-center text-muted">نتيجة هذا الجرد تظهر بعد اعتماد المدير.</div>

@else
    <div class="row">
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">الإجمالي</div><div class="stat-number">{{ $total }}</div></div></div>
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">موجود</div><div class="stat-number">{{ $found }}</div></div></div>
        <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">غير موجود (فرق)</div><div class="stat-number">{{ $missing }}</div></div></div>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr><th>الأصل</th><th>رمز QR</th><th>الحالة في الجرد</th></tr>
            </thead>
            <tbody>
            @forelse($items as $item)
                <tr>
                    <td>{{ $item->asset->name }}</td>
                    <td><span class="badge">{{ $item->asset->qr_code }}</span></td>
                    <td>
                        @if($item->found)
                            <span class="badge">موجود</span>
                        @else
                            <span class="badge" style="background:#fdecea;color:#a12b1f">غير موجود</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">لا توجد أصول في هذا الفرع</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
