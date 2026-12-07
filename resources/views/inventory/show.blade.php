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

        @if($count->status === 'approved')
            <form method="POST" action="{{ route('inventory.hide', $count) }}">
                @csrf
                <button class="btn btn-secondary" title="يخفى من شاشتك فقط">إخفاء من شاشتي</button>
            </form>
            @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('inventory.destroy', $count) }}" onsubmit="return confirm('حذف الجرد نهائياً؟ لا يمكن التراجع')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger">حذف نهائي</button>
                </form>
            @endif
        @endif
    </div>
</div>

@if($mode === 'counter')
    @if($count->status === 'draft')
        <div class="card">
            <form method="POST" action="{{ route('inventory.scan', $count) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                @csrf
                <input name="qr_code" class="form-control" style="flex:1;min-width:240px"
                       placeholder="امسح الرمز أو اكتب الرقم التسلسلي أو الصق رابط الأصل" autofocus autocomplete="off">
                <button type="button" class="btn btn-secondary" id="cam-start">مسح بالباركود</button>
                <button class="btn btn-primary">تسجيل</button>
            </form>
            <p class="small text-muted" style="margin:8px 0 0">امسح رمز كل جهاز موجود أمامك. إذا ما فيه ملصق، اكتب رقمه التسلسلي.</p>
        </div>

        <div class="card">
            
            <button type="button" class="btn btn-secondary" id="cam-stop" style="display:none">إيقاف الكاميرا</button>
            <div id="cam-msg" class="small text-muted" style="margin-top:8px"></div>
            <div id="reader" style="width:100%;max-width:420px;margin-top:10px"></div>
        </div>
        <script src="/js/html5-qrcode.min.js"></script>
        <script src="/js/scanner.js"></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var input = document.querySelector('input[name="qr_code"]');
            AssetScanner.attach({
                button: document.getElementById('cam-start'),
                message: document.getElementById('cam-msg'),
                reader: document.getElementById('reader'),
                onText: function (text) {
                    input.value = text;
                    input.form.submit();
                }
            });
        });
        </script>
        
        <div class="card">
            <h4 class="mb-4" style="font-size:16px">أصل بدون ملصق أو غير مسجل؟ أبلغ عنه</h4>
            <form method="POST" action="{{ route('inventory.report', $count) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
                @csrf
                <input name="serial_number" class="form-control" style="flex:1;min-width:200px" placeholder="الرقم التسلسلي للجهاز" autocomplete="off" required>
                <input name="description" class="form-control" style="flex:2;min-width:240px" placeholder="وصف مختصر (اختياري)">
                <button class="btn btn-secondary">إبلاغ</button>
            </form>
        </div>

        <div class="card" style="text-align:center">
            <div class="text-muted">عدد الأصول اللي تم مسحها حتى الآن</div>
            <div class="stat-number">{{ $scanned }}</div>
        </div>
    @else
        <div class="card text-center text-muted">الجرد أُغلق وأُرسل للمدير للمراجعة.</div>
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
        <h4 class="mb-4" style="font-size:16px">الأصول ونتيجة كل واحد</h4>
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

    <div class="card">
        <h4 class="mb-4" style="font-size:16px">مهام التصحيح من الجرد</h4>
        <table class="table">
            <thead>
                <tr><th>النوع</th><th>الأصل / الرقم التسلسلي</th><th>وصف الموظف</th><th>الحالة</th>@if($count->status === 'approved')<th></th>@endif</tr>
            </thead>
            <tbody>
            @forelse($exceptions as $ex)
                <tr>
                    <td>{{ \App\Models\InventoryException::KINDS[$ex->kind] ?? $ex->kind }}</td>
                    <td>
                        {{ $ex->asset->name ?? '—' }}
                        <div class="small text-muted">{{ $ex->serial_number }}</div>
                    </td>
                    <td>{{ $ex->description ?? '—' }}</td>
                    <td>
                        <span class="badge">{{ \App\Models\InventoryException::STATUSES[$ex->status] }}</span>
                        @if($ex->resolution_note)
                            <div class="small text-muted">{{ $ex->resolution_note }}</div>
                        @endif
                    </td>
                    @if($count->status === 'approved')
                        <td>
                            @if($ex->status === 'open' && in_array(auth()->user()->role, ['admin', 'storekeeper'], true))
                                <form method="POST" action="{{ route('inventory.resolve', [$count, $ex]) }}" style="display:flex;gap:6px">
                                    @csrf
                                    <input name="resolution_note" class="form-control" placeholder="ملاحظة المعالجة" style="min-width:160px">
                                    <button class="btn btn-sm btn-primary">تمت المعالجة</button>
                                </form>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">لا توجد بلاغات أو استثناءات</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endif
@endsection
