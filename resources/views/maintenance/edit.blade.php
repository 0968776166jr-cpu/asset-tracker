@extends('layouts.app')
@section('title', 'تسجيل إنجاز الصيانة')
@section('content')
<div class="card" style="max-width:600px">
    <h4 class="mb-4">تسجيل إنجاز الصيانة</h4>

    <div class="mb-3">
        <div><strong>الأصل:</strong> {{ $maintenance->asset->name }} ({{ $maintenance->asset->qr_code }})</div>
        <div><strong>نوع العطل:</strong> {{ $maintenance->fault_type }}</div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('maintenance.update', $maintenance) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">اسم الفني *</label>
                <input name="technician_name" value="{{ old('technician_name', $maintenance->technician_name) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">التكلفة *</label>
                <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $maintenance->cost) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">رقم الفاتورة *</label>
                <input name="invoice_number" value="{{ old('invoice_number', $maintenance->invoice_number) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ الصيانة</label>
                <input type="date" name="maintenance_date" value="{{ old('maintenance_date', now()->toDateString()) }}" class="form-control">
            </div>
        </div>
        <p class="small text-muted">بعد الحفظ، الموظف صاحب الطلب يؤكد استلام الجهاز، ثم المدير يعتمد التكلفة.</p>
        <div class="actions">
            <button class="btn btn-primary">حفظ الإنجاز</button>
            <a class="btn btn-secondary" href="{{ route('maintenance.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
