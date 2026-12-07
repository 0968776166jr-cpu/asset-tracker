@extends('layouts.app')
@section('title', 'تسجيل منظمة جديدة')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card stat-card p-4">
            <h4 class="mb-4 text-center">تسجيل منظمة جديدة</h4>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <h6 class="text-muted">بيانات المنظمة</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">اسم المنظمة</label>
                        <input name="organization_name" value="{{ old('organization_name') }}"
                               class="form-control @error('organization_name') is-invalid @enderror" required>
                        @error('organization_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">نوع المنظمة</label>
                        <select name="organization_type" class="form-select @error('organization_type') is-invalid @enderror" required>
                            @foreach (['خيرية', 'صحية', 'تعليمية', 'إغاثية'] as $t)
                                <option value="{{ $t }}" @selected(old('organization_type') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h6 class="text-muted mt-2">حساب المدير</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">الاسم الكامل</label>
                        <input name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">الهاتف</label>
                        <input name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-primary w-100">إنشاء الحساب</button>
            </form>
            <hr>
            <p class="text-center mb-0 small">لديك حساب؟ <a href="{{ route('login') }}">تسجيل الدخول</a></p>
        </div>
    </div>
</div>
@endsection
