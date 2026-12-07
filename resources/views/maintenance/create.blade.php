@extends('layouts.app')
@section('title', 'طلب صيانة')
@section('content')
<div class="card" style="max-width:600px">
    <h4 class="mb-4">طلب صيانة</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('maintenance.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">رمز الأصل *</label>
            <input name="asset_code" value="{{ old('asset_code') }}" class="form-control"
                   placeholder="مثل AST-0001" autocomplete="off" required>
        </div>
        <div class="mb-3">
            <label class="form-label">نوع العطل *</label>
            <select name="fault_type" class="form-select" required>
                <option value="">— اختر —</option>
                @foreach(\App\Models\Maintenance::FAULT_TYPES as $t)
                    <option value="{{ $t }}" @selected(old('fault_type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">وصف المشكلة</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description') }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">تكلفة الصيانة (من الفاتورة) *</label>
                <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">رقم الفاتورة *</label>
                <input name="invoice_number" value="{{ old('invoice_number') }}" class="form-control" required>
            </div>
        </div>
        <p class="small text-muted">بعد الإرسال، المدير يعتمد الطلب، والأصل يتحول تلقائياً لتحت الصيانة.</p>
        <div class="actions">
            <button class="btn btn-primary">إرسال الطلب</button>
            <a class="btn btn-secondary" href="{{ route('maintenance.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
