@extends('layouts.app')
@section('title', 'الجرد')
@section('content')
<div class="page-header">
    <h4>الجرد</h4>
    @if(auth()->user()->isAdmin())
        <a class="btn btn-primary" href="{{ route('inventory.create') }}">+ فتح جرد جديد</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الفرع</th><th>التاريخ</th><th>فتحه</th><th>الموجود / الإجمالي</th><th>الحالة</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($counts as $c)
            <tr>
                <td>{{ $c->branch->name }}</td>
                <td>{{ $c->count_date->format('Y-m-d') }}</td>
                <td>{{ $c->creator->name ?? '—' }}</td>
                <td>
                    @if(auth()->user()->isAdmin() || $c->status === 'approved')
                        {{ $c->found_count }} / {{ $c->items_count }}
                    @else
                        —
                    @endif
                </td>
                <td><span class="badge">{{ \App\Models\InventoryCount::STATUSES[$c->status] ?? $c->status }}</span></td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="{{ route('inventory.show', $c) }}">عرض</a>
                    @if($c->status === 'approved')
                        <form method="POST" action="{{ route('inventory.hide', $c) }}">
                            @csrf
                            <button class="btn btn-sm btn-secondary" title="يخفى من شاشتك فقط">إخفاء</button>
                        </form>
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('inventory.destroy', $c) }}"
                                  onsubmit="return confirm('حذف الجرد نهائياً؟ لا يمكن التراجع')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">حذف</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">لا توجد عمليات جرد</td></tr>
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
            <a class="btn btn-sm btn-secondary" href="{{ $counts->nextPageUrl() }}">التالي</a>
        @else
            <span></span>
        @endif
    </div>
</div>
@endsection
