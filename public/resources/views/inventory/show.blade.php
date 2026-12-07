@extends('layouts.app')
@section('title', 'جرد ' . $count->branch->name)
@section('content')
<div class="page-header">
    <div>
        <h4>جرد فرع: {{ $count->branch->name }}</h4>
        <div class="small text-muted">
            التاريخ: {{ $count->count_date->format('Y-m-d') }} — بدأه: {{ $count->creator->name ?? '—' }}
            — الحالة: <span class="badge">{{ \App\Models\InventoryCount::STATUSES[$count->status] }}</span>
        </div>
    </div>
    <div class="actions">
        @if($count->status === 'draft' && in_array(auth()->user()->role, ['admin', 'storekeeper']))
            <form method="POST" action="{{ route('inventory.submit', $count) }}" onsubmit="return confirm('إرسال الجرد للاعتماد؟ بعدها لا يمكن التعديل')">
                @csrf
                <button class="btn btn-primary">إرسال للاعتماد</button>
            </form>
        @endif
        @if($count->status === 'submitted' && auth()->user()->isAdmin())
            <form method="POST" action="{{ route('inventory.approve', $count) }}" onsubmit="return confirm('اعتماد نتيجة الجرد؟')">
                @csrf
                <button class="btn btn-primary">اعتماد النتيجة</button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">الإجمالي</div><div class="stat-number">{{ $total }}</div></div></div>
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">موجود</div><div class="stat-number">{{ $found }}</div></div></div>
    <div class="col-md-4"><div class="card stat-card p-3"><div class="text-muted">مفقود / غير مسجّل في الجرد</div><div class="stat-number">{{ $missing }}</div></div></div>
</div>

@if($count->status === 'draft')
<div class="card">
    <form method="POST" action="{{ route('inventory.scan', $count) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
        @csrf
        <input name="qr_code" class="form-control" style="flex:1;min-width:240px"
               placeholder="امسح رمز QR أو اكتب الرمز (مثل AST-0001)" autofocus autocomplete="off">
        <button class="btn btn-primary">تسجيل</button>
    </form>
    <p class="small text-muted" style="margin:8px 0 0">ضع المؤشر في الخانة وامسح الرمز بقارئ الباركود، أو اكتب الرمز يدوياً.</p>
</div>
@endif

<div class="card">
    <table class="table">
        <thead>
            <tr><th>الأصل</th><th>رمز QR</th><th>الحالة في الجرد</th>@if($count->status === 'draft')<th></th>@endif</tr>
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
                @if($count->status === 'draft')
                <td>
                    <form method="POST" action="{{ route('inventory.toggle', [$count, $item]) }}">
                        @csrf
                        <button class="btn btn-sm btn-secondary">{{ $item->found ? 'إلغاء التسجيل' : 'تسجيل موجود' }}</button>
                    </form>
                </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted">لا توجد أصول في هذا الفرع</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
