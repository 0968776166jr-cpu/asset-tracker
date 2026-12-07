@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card stat-card p-4">
            <h4 class="mb-4 text-center">تسجيل الدخول</h4>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">تذكرني</label>
                </div>
                <button class="btn btn-primary w-100">دخول</button>
            </form>
            <hr>
            <p class="text-center mb-0 small">منظمة جديدة؟ <a href="{{ route('register') }}">سجّل منظمتك</a></p>
        </div>
    </div>
</div>
@endsection
