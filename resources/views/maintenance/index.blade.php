@extends('layouts.app')
@section('title', 'الصيانة')
@section('content')
@php $role = auth()->user()->role; $isEmployee = $role === 'employee'; @endphp
<div class="page-header">
    <h4>{{ $isEmployee ? 'طلباتي للصيانة' : 'طلبات الصيانة' }}</h4>
    @if($isEmployee)
        <a class="btn btn-primary" href="{{ route('maintenance.create') }}">+ طلب صيانة</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الأصل</th><th>نوع العطل</th>
                @unless($isEmployee)<th>طلب من</th>@endunless
                <th>التاريخ</th><th>التكلفة</th><th>رقم الفاتورة</th><th>الحالة</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td>
                    {{ $item->asset->name }}
                    <div class="small text-muted">{{ $item->asset->qr_code }}</div>
                </td>
                <td>{{ $item->fault_type }}</td>
                @unless($isEmployee)<td>{{ $item->requester->name ?? '—' }}</td>@endunless
                <td>{{ $item->created_at->format('Y-m-d') }}</td>
                <td>{{ number_format($item->cost, 2) }}</td>
                <td>{{ $item->invoice_number ?? '—' }}</td>
                <td><span class="badge">{{ \App\Models\Maintenance::STATUSES[$item->status] ?? $item->status }}</span></td>
                <td class="actions">
                    @if($item->status === 'requested' && $role === 'admin')
                        <form method="POST" action="{{ route('maintenance.approve', $item) }}" onsubmit="return confirm('اعتماد الطلب؟ الأصل سيتحول لتحت الصيانة')">@csrf
                            <button class="btn btn-sm btn-primary">اعتماد</button></form>
                    @endif
                    @if($item->status === 'approved' && $item->requested_by === auth()->id())
                        <form method="POST" action="{{ route('maintenance.receive', $item) }}">@csrf
                            <button class="btn btn-sm btn-primary">تأكيد الاستلام</button></form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-muted">لا توجد طلبات صيانة</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="actions" style="justify-content:space-between;margin-top:14px">
        @if($items->previousPageUrl())
            <a class="btn btn-secondary btn-sm" href="{{ $items->previousPageUrl() }}">السابق</a>
        @else
            <span></span>
        @endif
        <span class="text-muted small">صفحة {{ $items->currentPage() }} من {{ $items->lastPage() }}</span>
        @if($items->nextPageUrl())
            <a class="btn btn-secondary btn-sm" href="{{ $items->nextPageUrl() }}">التالي</a>
        @else
            <span></span>
        @endif
    </div>
</div>
@endsection
