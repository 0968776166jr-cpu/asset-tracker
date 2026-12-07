@extends('layouts.app')
@section('title', $title)
@section('content')
<style>
    @media print {
        .sidebar, .topbar, .noprint { display: none !important; }
        .content { padding: 0 !important; }
        body { background: #fff; }
        .card { box-shadow: none; border: 1px solid #ccc; }
    }
</style>

<div class="page-header noprint">
    <h4>{{ $title }}</h4>
    <div class="actions">
        <a class="btn btn-secondary" href="{{ route('reports.index') }}">رجوع</a>
        <button class="btn btn-primary" onclick="window.print()">طباعة / حفظ PDF</button>
    </div>
</div>

<div class="card noprint">
    @if($type === 'inventory')
        <form method="GET" action="{{ route('reports.show', $type) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <select name="count_id" class="form-select" style="flex:1;min-width:280px">
                <option value="">— اختر جرداً —</option>
                @foreach($inventoryCounts as $c)
                    <option value="{{ $c->id }}" @selected((string) $selectedCount === (string) $c->id)>
                        {{ $c->branch->name }} — {{ $c->count_date->format('Y-m-d') }} ({{ \App\Models\InventoryCount::STATUSES[$c->status] }})
                    </option>
                @endforeach
            </select>
            <button class="btn btn-primary">عرض</button>
        </form>
    @else
        <form method="GET" action="{{ route('reports.show', $type) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">
            <select name="branch_id" class="form-select" style="flex:1;min-width:150px">
                <option value="">كل الفروع</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected((string) request('branch_id') === (string) $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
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
            <button class="btn btn-primary">تطبيق</button>
            <a class="btn btn-secondary" href="{{ route('reports.show', $type) }}">مسح</a>
        </form>
    @endif
</div>

@if($type === 'inventory' && empty($sections))
    <div class="card text-center text-muted">اختر جرداً من القائمة لعرض الأصول غير الموجودة فيه</div>
@endif

@foreach($sections as $section)
    <div class="card">
        <h4 class="mb-4">{{ $section['title'] }}</h4>
        <table class="table">
            <thead>
                <tr>@foreach($section['columns'] as $col)<th>{{ $col }}</th>@endforeach</tr>
            </thead>
            <tbody>
            @forelse($section['rows'] as $row)
                <tr>@foreach($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
            @empty
                <tr><td colspan="{{ count($section['columns']) }}" class="text-center text-muted">لا توجد بيانات</td></tr>
            @endforelse
            </tbody>
            @if(!empty($section['totals']))
            <tfoot>
                <tr>@foreach($section['totals'] as $t)<td><strong>{{ $t }}</strong></td>@endforeach</tr>
            </tfoot>
            @endif
        </table>
    </div>
@endforeach
@endsection
