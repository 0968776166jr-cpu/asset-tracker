@extends('layouts.app')
@section('title', 'الأصول')
@section('content')
<div class="page-header">
    <h4>الأصول</h4>
    @if(!$isEmployee && in_array(auth()->user()->role, ['admin', 'storekeeper']))
        <a class="btn btn-primary" href="{{ route('assets.create') }}">+ تسجيل أصل</a>
    @endif
</div>

<div class="card">
    @if($isEmployee)
        <form method="GET" action="{{ route('assets.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center">
            <input name="q" value="{{ request('q') }}" class="form-control" style="flex:1;min-width:240px"
                   placeholder="اكتب رمز الأصل كاملاً مثل AST-0001" autocomplete="off">
            <button class="btn btn-primary">بحث</button>
        </form>
    @else
        <form method="GET" action="{{ route('assets.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;align-items:center">
            <input name="q" value="{{ request('q') }}" class="form-control" style="flex:2;min-width:220px"
                   placeholder="ابحث بالاسم أو الرقم التسلسلي أو رمز QR">
            <select name="category" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفئات</option>
                @foreach(\App\Models\Asset::CATEGORIES as $k => $v)
                    <option value="{{ $k }}" @selected(request('category') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <select name="status" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الحالات</option>
                @foreach(\App\Models\Asset::STATUSES as $k => $v)
                    <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            <select name="branch_id" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفروع</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected((string) request('branch_id') === (string) $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">بحث</button>
            <button type="button" class="btn btn-secondary" id="cam-start">مسح بالباركود</button>
            <a class="btn btn-secondary" href="{{ route('assets.index') }}">مسح</a>
        </form>
    @endif

    @if($isEmployee && request('q') === null)
        <div class="text-center text-muted" style="padding:30px 0">اكتب رمز الأصل أو امسحه لعرض بياناته</div>
    @else
        <div id="cam-msg" class="small text-muted" style="margin-bottom:8px"></div>
    <div id="reader" style="width:100%;max-width:420px;margin:0 0 12px"></div>
    <table class="table">
            <thead>
                <tr>
                    <th>الاسم</th><th>رمز QR</th>
                    @unless($isEmployee)<th>الفئة</th><th>الفرع</th><th>الحالة</th><th>القيمة الدفترية</th>@endunless
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($assets as $asset)
                <tr>
                    <td>{{ $asset->name }}</td>
                    <td><span class="badge">{{ $asset->qr_code }}</span></td>
                    @unless($isEmployee)
                        <td>{{ \App\Models\Asset::CATEGORIES[$asset->category] ?? $asset->category }}</td>
                        <td>{{ $asset->branch->name ?? '—' }}</td>
                        <td>{{ \App\Models\Asset::STATUSES[$asset->status] ?? $asset->status }}</td>
                        <td>{{ number_format($asset->book_value, 2) }}</td>
                    @endunless
                    <td><a class="btn btn-sm btn-secondary" href="{{ route('assets.show', $asset) }}">عرض</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">لا توجد أصول مطابقة</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="actions" style="justify-content:space-between;margin-top:14px">
            @if($assets->previousPageUrl())
                <a class="btn btn-secondary btn-sm" href="{{ $assets->previousPageUrl() }}">السابق</a>
            @else
                <span></span>
            @endif
            <span class="text-muted small">صفحة {{ $assets->currentPage() }} من {{ $assets->lastPage() }}</span>
            @if($assets->nextPageUrl())
                <a class="btn btn-secondary btn-sm" href="{{ $assets->nextPageUrl() }}">التالي</a>
            @else
                <span></span>
            @endif
        </div>
    @endif
</div>
<script src="/js/html5-qrcode.min.js"></script>
<script src="/js/scanner.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    AssetScanner.attach({
        button: document.getElementById('cam-start'),
        message: document.getElementById('cam-msg'),
        reader: document.getElementById('reader'),
        onText: function (text) {
            window.location.href = '{{ route("assets.lookup") }}?code=' + encodeURIComponent(text);
        }
    });
});
</script>
@endsection
