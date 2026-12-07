@extends('layouts.app')
@section('title', 'التقارير')
@section('content')
<div class="page-header">
    <h4>التقارير</h4>
</div>

<div class="row">
    @foreach($types as $key => $label)
        <div class="col-md-6">
            <a href="{{ route('reports.show', $key) }}" style="text-decoration:none;color:inherit">
                <div class="card" style="cursor:pointer">
                    <h4 style="margin-bottom:4px">{{ $label }}</h4>
                    <div class="small text-muted">اضغط لعرض التقرير وطباعته أو حفظه كملف PDF</div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endsection
