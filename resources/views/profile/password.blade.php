@extends('layouts.app')
@section('title', 'تغيير كلمة المرور')
@section('content')
<div class="card" style="max-width:500px">
    <h4 class="mb-4">تغيير كلمة المرور</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">كلمة المرور الحالية *</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">كلمة المرور الجديدة *</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">تأكيد كلمة المرور الجديدة *</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button class="btn btn-primary">حفظ</button>
    </form>
</div>
@endsection
