@extends('layouts.app')
@section('title', $asset->name)
@section('content')
<div class="page-header">
    <h4>{{ $asset->name }}</h4>
    <div class="actions">
        @if(in_array(auth()->user()->role, ['admin', 'storekeeper']))
            <a class="btn btn-secondary" href="{{ route('assets.edit', $asset) }}">تعديل</a>
            <a class="btn btn-primary" href="{{ route('assets.card', $asset) }}">طباعة البطاقة</a>
        @endif
        @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('assets.destroy', $asset) }}" onsubmit="return confirm('هل تريد حذف الأصل؟')">
                @csrf @method('DELETE')
                <button class="btn btn-danger">حذف</button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <table class="table">
                <tbody>
                    <tr><th>رمز QR</th><td>{{ $asset->qr_code }}</td></tr>
                    <tr><th>الرقم التسلسلي</th><td>{{ $asset->serial_number }}</td></tr>
                    <tr><th>الفئة</th><td>{{ \App\Models\Asset::CATEGORIES[$asset->category] ?? $asset->category }}</td></tr>
                    <tr><th>الحالة</th><td>{{ \App\Models\Asset::STATUSES[$asset->status] ?? $asset->status }}</td></tr>
                    <tr><th>الفرع</th><td>{{ $asset->branch->name ?? '—' }}</td></tr>
                    <tr><th>المسؤول</th><td>{{ $asset->currentCustodian ? $asset->currentCustodian->name . ' — رقم وظيفي: ' . ($asset->currentCustodian->employee_number ?? '—') . ' — هاتف: ' . ($asset->currentCustodian->phone ?? '—') : '—' }}</td></tr>
                    <tr><th>طريقة الاقتناء</th><td>{{ \App\Models\Asset::ACQUISITION_TYPES[$asset->acquisition_type] ?? $asset->acquisition_type }}</td></tr>
                    <tr><th>تاريخ الاقتناء</th><td>{{ $asset->acquisition_date->format('Y-m-d') }}</td></tr>
                    <tr><th>التكلفة</th><td>{{ number_format($asset->cost, 2) }}</td></tr>
                    <tr><th>العمر الافتراضي</th><td>{{ $asset->useful_life_years }} سنة</td></tr>
                    <tr><th>القيمة التخريدية</th><td>{{ number_format($asset->residual_value, 2) }}</td></tr>
                    <tr><th>الإهلاك السنوي</th><td>{{ number_format($asset->annualDepreciation(), 2) }}</td></tr>
                    <tr><th>مجمع الإهلاك</th><td>{{ number_format($asset->accumulated_depreciation, 2) }}</td></tr>
                    <tr><th>القيمة الدفترية</th><td><strong>{{ number_format($asset->book_value, 2) }}</strong></td></tr>
                    <tr><th>المانح</th><td>{{ $asset->donor_name ?? '—' }}</td></tr>
                    <tr><th>شروط المانح</th><td>{{ $asset->donor_conditions ?? '—' }}</td></tr>
                    <tr><th>قيد المانح</th>
                        <td>
                            {{ $asset->restriction_status === 'restricted' ? 'مقيد' : 'غير مقيد' }}
                            @if($asset->restriction_type)
                                ({{ $asset->restriction_type === 'temporary' ? 'مؤقت' : 'دائم' }})
                            @endif
                        </td>
                    </tr>
                    <tr><th>انتهاء الضمان</th><td>{{ optional($asset->warranty_end_date)->format('Y-m-d') ?? '—' }}</td></tr>
                    <tr><th>الوصف</th><td>{{ $asset->description ?? '—' }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card" style="text-align:center">
            <h4>رمز QR</h4>
            <div style="margin:12px 0">{!! $qrSvg !!}</div>
            <p class="small text-muted">امسح الرمز لعرض بيانات الأصل</p>
        </div>
    </div>
</div>
@endsection
