@extends('layouts.app')
@section('title', 'الفروع')
@section('content')
<div class="page-header">
    <h4>الفروع</h4>
    <a class="btn btn-primary" href="{{ route('branches.create') }}">+ إضافة فرع</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الفرع</th><th>المدينة</th><th>المسؤول</th><th>الهاتف</th><th>المستخدمون</th><th>الأصول</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($branches as $branch)
            <tr>
                <td>{{ $branch->name }}</td>
                <td>{{ $branch->city }}</td>
                <td>{{ $branch->manager_name }}</td>
                <td>{{ $branch->phone }}</td>
                <td><span class="badge">{{ $branch->users_count }}</span></td>
                <td><span class="badge">{{ $branch->assets_count }}</span></td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="{{ route('branches.edit', $branch) }}">تعديل</a>
                    <form method="POST" action="{{ route('branches.destroy', $branch) }}"
                          onsubmit="return confirm('هل تريد حذف الفرع؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted">لا توجد فروع بعد</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
