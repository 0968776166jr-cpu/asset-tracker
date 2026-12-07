<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'نظام تتبع الأصول')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
<header class="topbar">
    <div class="brand">نظام تتبع الأصول</div>
    <div class="userbox">
        <span>{{ auth()->user()->name }} — {{ auth()->user()->roleLabel() }}</span>
        <a href="{{ route('password.edit') }}" style="color:#fff;font-size:14px;text-decoration:underline">تغيير كلمة المرور</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-light btn-sm">تسجيل الخروج</button>
        </form>
    </div>
</header>

<div class="layout">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">لوحة المعلومات</a>
        <a href="{{ route('assets.index') }}" class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">الأصول</a>
        <a href="{{ route('maintenance.index') }}" class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}">الصيانة</a>
        <a href="{{ route('inventory.index') }}" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">الجرد</a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">التقارير</a>
            <a href="{{ route('branches.index') }}" class="{{ request()->routeIs('branches.*') ? 'active' : '' }}">الفروع</a>
            <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">المستخدمون</a>
        @endif
    </aside>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
@else
<main class="container">
    @yield('content')
</main>
@endauth
</body>
</html>
