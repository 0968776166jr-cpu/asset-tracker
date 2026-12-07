@extends('layouts.app')
@section('title', 'الجرد')
@section('content')
<div class="page-header">
    <h4>الجرد</h4>
    @if(in_array(auth()->user()->role, ['admin', 'storekeeper']))
        <a class="btn btn-primary" href="{{ route('inventory.create') }}">+ بدء جرد جديد</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الفرع</th><th>التاريخ</th><th>بدأه</th><th>الموجود / الإجمالي</th><th>الحالة</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($counts as $c)
            <tr>
                <td>{{ $c->branch->name }}</td>
                <td>{{ $c->count_date->format('Y-m-d') }}</td>
                <td>{{ $c->creator->name ?? '—' }}</td>
                <td>{{ $c->found_count }} / {{ $c->items_count }}</td>
                <td><span class="badge">{{ \App\Models\InventoryCount::STATUSES[$c->status] ?? $c->status }}</span></td>
                <td><a class="btn btn-sm btn-secondary" href="{{ route('inventory.show', $c) }}">عرض</a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">لا توجد عمليات جرد بعد</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="actions" style="justify-content:space-between;margin-top:14px">
        @if($counts->previousPageUrl())
            <a class="btn btn-secondary btn-sm" href="{{ $counts->previousPageUrl() }}">السابق</a>
        @else
            <span></span>
        @endif
        <span class="text-muted small">صفحة {{ $counts->currentPage() }} من {{ $counts->lastPage() }}</span>
        @if($counts->nextPageUrl())
            <a class="btn btn-secondary btn-sm" href="{{ $counts->nextPageUrl() }}">التالي</a>
        @else
            <span></span>
        @endif
    </div>
</div>
@endsection
