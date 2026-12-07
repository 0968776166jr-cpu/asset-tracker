@extends('layouts.app')
@section('title', 'بدء جرد')
@section('content')
<div class="card" style="max-width:600px">
    <h4 class="mb-4">بدء جرد جديد</h4>
    <p class="small text-muted">سيتم تحميل كل أصول الفرع المختار (غير المتخلص منها) لتسجيل الموجود منها.</p>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('inventory.store') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">الفرع *</label>
            <select name="branch_id" class="form-select" required>
                <option value="">— اختر الفرع —</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" @selected((string) old('branch_id') === (string) $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">ملاحظات</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>
        <div class="actions">
            <button class="btn btn-primary">بدء الجرد</button>
            <a class="btn btn-secondary" href="{{ route('inventory.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
