@extends('layouts.app')
@section('title', $user->exists ? 'تعديل مستخدم' : 'إضافة مستخدم')
@section('content')
<div class="card" style="max-width:700px">
    <h4 class="mb-4">{{ $user->exists ? 'تعديل مستخدم' : 'إضافة مستخدم' }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم الكامل *</label>
                <input name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الرقم الوظيفي</label>
                <input name="employee_number" value="{{ old('employee_number', $user->employee_number) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">البريد الإلكتروني *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الهاتف</label>
                <input name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الدور *</label>
                <select name="role" class="form-select" required>
                    @foreach(\App\Models\User::ROLES as $value => $label)
                        <option value="{{ $value }}" @selected(old('role', $user->role ?? 'employee') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">— بدون فرع —</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" @selected((string) old('branch_id', $user->branch_id) === (string) $branch->id)>{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">
                    كلمة المرور {{ $user->exists ? '(اتركها فارغة إذا لا تريد تغييرها)' : '*' }}
                </label>
                <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary">حفظ</button>
            <a class="btn btn-secondary" href="{{ route('users.index') }}">إلغاء</a>
        </div>
    </form>
</div>
@endsection
