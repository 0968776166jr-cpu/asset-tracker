@extends('layouts.app')
@section('title', 'المستخدمون')
@section('content')
<div class="page-header">
    <h4>المستخدمون</h4>
    <a class="btn btn-primary" href="{{ route('users.create') }}">+ إضافة مستخدم</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>الاسم</th><th>الدور</th><th>الفرع</th><th>البريد</th><th>الهاتف</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td><span class="badge">{{ $user->roleLabel() }}</span></td>
                <td>{{ $user->branch->name ?? '—' }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td class="actions">
                    <a class="btn btn-sm btn-secondary" href="{{ route('users.edit', $user) }}">تعديل</a>
                    @if($user->id !== auth()->id())
                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                          onsubmit="return confirm('هل تريد حذف المستخدم؟')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">حذف</button>
                    </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted">لا يوجد مستخدمون</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
