@extends('layouts.app')
@section('title', 'الرئيسية')
@section('content')
<h4 class="mb-4">أهلاً {{ auth()->user()->name }}</h4>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <h4 class="mb-4">ماذا تريد أن تفعل؟</h4>
            <p class="text-muted">من القائمة الجانبية تقدر:</p>
            <ul>
                <li><strong>الأصول:</strong> تبحث عن أصل برمزه وتشوف بياناته.</li>
                <li><strong>الصيانة:</strong> ترسل طلب صيانة لأي جهاز فيه عطل.</li>
                <li><strong>الجرد:</strong> تمسح رموز الأصول الموجودة أثناء الجرد المفتوح.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
