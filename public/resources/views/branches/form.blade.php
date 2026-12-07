@extends('layouts.app')
@section('title', $branch->exists ? 'تعديل فرع' : 'إضافة فرع')
@section('content')
<div class="card" style="max-width:700px">
    <h4 class="mb-4">{{ $branch->exists ? 'تعديل فرع' : 'إضافة فرع' }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $branch->exists ? route('branches.update', $branch) : route('branches.store') }}">
        @csrf
        @if($branch->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">اسم الفرع *</label>
                <input name="name" value="{{ old('name', $branch->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">المدينة</label>
                <input name="city" value="{{ old('city', $branch->city) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">العنوان</label>
                <input name="address" value="{{ old('address', $branch->address) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الهاتف</label>
                <input name="phone" value="{{ old('phone', $branch->phone) }}" class="form-control">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">اسم مسؤول الفرع</label>
                <input name="manager_name" value="{{ old('manager_name', $branch->manager_name) }}" class="form-control">
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary">حفظ</button>
            <a class="btn btn-secondary" href="{{ route('branches.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
