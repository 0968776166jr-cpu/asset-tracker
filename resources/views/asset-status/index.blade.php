@extends('layouts.app')
@section('title', 'طلبات تغيير الحالة')
@section('content')
@php $isAdmin = auth()->user()->isAdmin(); @endphp
<div class="page-header">
    <h4>{{ $isAdmin ? 'طلبات تغيير الحالة' : 'طلباتي لتغيير الحالة' }}</h4>
    @if(! $isAdmin)
        <a class="btn btn-primary" href="{{ route('asset-status.create') }}">+ طلب تغيير حالة</a>
    @endif
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الأصل</th><th>الحالة المطلوبة</th><th>السبب</th>
                @if($isAdmin)<th>طلب من</th>@endif
                <th>التاريخ</th><th>القرار</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td>{{ $item->asset->name }} <div class="small text-muted">{{ $item->asset->qr_code }}</div></td>
                <td>{{ \App\Models\AssetStatusRequest::TARGETS[$item->target_status] ?? $item->target_status }}</td>
                <td>{{ $item->reason }}</td>
                @if($isAdmin)<td>{{ $item->requester->name ?? '—' }}</td>@endif
                <td>{{ $item->created_at->format('Y-m-d') }}</td>
                <td><span class="badge">{{ \App\Models\AssetStatusRequest::STATUSES[$item->status] ?? $item->status }}</span></td>
                <td class="actions">
                    @if($isAdmin && $item->status === 'pending')
                        <form method="POST" action="{{ route('asset-status.approve', $item) }}" onsubmit="return confirm('الموافقة وتغيير حالة الأصل؟')">@csrf
                            <button class="btn btn-sm btn-primary">موافقة</button></form>
                        <form method="POST" action="{{ route('asset-status.reject', $item) }}">@csrf
                            <button class="btn btn-sm btn-danger">رفض</button></form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">لا توجد طلبات</td></tr>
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
