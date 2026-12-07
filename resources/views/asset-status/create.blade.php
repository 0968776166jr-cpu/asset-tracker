@extends('layouts.app')
@section('title', 'طلب تغيير حالة')
@section('content')
<div class="card" style="max-width:600px">
    <h4 class="mb-4">طلب تغيير حالة أصل</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('asset-status.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">رمز الأصل *</label>
            <input name="asset_code" value="{{ old('asset_code') }}" class="form-control"
                   placeholder="مثل AST-0001" autocomplete="off" required>
        </div>
        <div class="mb-3">
            <label class="form-label">الحالة المطلوبة *</label>
            <select name="target_status" class="form-select" required>
                <option value="">— اختر —</option>
                @foreach(\App\Models\AssetStatusRequest::TARGETS as $k => $v)
                    <option value="{{ $k }}" @selected(old('target_status') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">السبب *</label>
            <textarea name="reason" class="form-control" rows="3" required>{{ old('reason') }}</textarea>
        </div>
        <p class="small text-muted">الطلب يحتاج موافقة المدير قبل ما تتغير حالة الأصل.</p>
        <div class="actions">
            <button class="btn btn-primary">إرسال للمدير</button>
            <a class="btn btn-secondary" href="{{ route('asset-status.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
