@extends('layouts.app')
@section('title', $asset->exists ? 'تعديل أصل' : 'تسجيل أصل')
@section('content')
@php $isStorekeeper = auth()->user()->role === 'storekeeper'; @endphp
<div class="card" style="max-width:800px">
    <h4 class="mb-4">{{ $asset->exists ? 'تعديل أصل' : 'تسجيل أصل جديد' }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $asset->exists ? route('assets.update', $asset) : route('assets.store') }}">
        @csrf
        @if($asset->exists) @method('PUT') @endif

        <h6 class="text-muted">بيانات الأصل</h6>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">اسم الأصل *</label>
                <input name="name" value="{{ old('name', $asset->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الرقم التسلسلي *</label>
                <input name="serial_number" value="{{ old('serial_number', $asset->serial_number) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الفئة *</label>
                <select name="category" class="form-select" required>
                    @foreach(\App\Models\Asset::CATEGORIES as $k => $v)
                        <option value="{{ $k }}" @selected(old('category', $asset->category) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الحالة</label>
                @if($asset->exists && $isStorekeeper && ! in_array($asset->status, ['new', 'in_use'], true))
                    <div class="form-control" style="background:#f7f9fb">{{ \App\Models\Asset::STATUSES[$asset->status] ?? $asset->status }}</div>
                    <div class="small text-muted" style="margin-top:4px">تتغير الحالة من الصيانة أو من طلبات تغيير الحالة</div>
                @else
                    <select name="status" class="form-select" required>
                        @foreach(\App\Models\Asset::STATUSES as $k => $v)
                            @if(! $isStorekeeper || in_array($k, ['new', 'in_use']))
                                <option value="{{ $k }}" @selected(old('status', $asset->status ?? 'new') === $k)>{{ $v }}</option>
                            @endif
                        @endforeach
                    </select>
                @endif
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الفرع</label>
                <select name="branch_id" class="form-select">
                    <option value="">— بدون فرع —</option>
                    @foreach($branches as $b)
                        <option value="{{ $b->id }}" @selected((string) old('branch_id', $asset->branch_id) === (string) $b->id)>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">اسم المسؤول عن العهدة *</label>
                <input name="custodian_name" value="{{ old('custodian_name', optional($asset->currentCustodian)->name) }}" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">الرقم الوظيفي *</label>
                <input name="custodian_employee_number" value="{{ old('custodian_employee_number', optional($asset->currentCustodian)->employee_number) }}" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">هاتف المسؤول *</label>
                <input name="custodian_phone" value="{{ old('custodian_phone', optional($asset->currentCustodian)->phone) }}" class="form-control" required>
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $asset->description) }}</textarea>
            </div>
        </div>

        <h6 class="text-muted mt-2">الاقتناء والإهلاك</h6>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">طريقة الاقتناء *</label>
                <select name="acquisition_type" id="acq" class="form-select" required>
                    @foreach(\App\Models\Asset::ACQUISITION_TYPES as $k => $v)
                        <option value="{{ $k }}" @selected(old('acquisition_type', $asset->acquisition_type) === $k)>{{ $v }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ الاقتناء *</label>
                <input type="date" name="acquisition_date" value="{{ old('acquisition_date', optional($asset->acquisition_date)->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">التكلفة (أو القيمة العادلة عند التبرع) *</label>
                <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $asset->cost) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">العمر الافتراضي (بالسنوات) *</label>
                <input type="number" min="1" max="100" name="useful_life_years" value="{{ old('useful_life_years', $asset->useful_life_years) }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">القيمة التخريدية</label>
                <input type="number" step="0.01" min="0" name="residual_value" value="{{ old('residual_value', $asset->residual_value ?? 0) }}" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">انتهاء الضمان</label>
                <input type="date" name="warranty_end_date" value="{{ old('warranty_end_date', optional($asset->warranty_end_date)->format('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        <h6 class="text-muted mt-2" id="funding-title">مصدر التمويل والقيود</h6>
        <div class="row" id="funding-section">
            <div class="col-md-6 mb-3">
                <label class="form-label">اسم المانح</label>
                <input name="donor_name" value="{{ old('donor_name', $asset->donor_name) }}" class="form-control">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">شروط المانح (الغرض، المدة، أي قيود أخرى)</label>
                <textarea name="donor_conditions" class="form-control" rows="2">{{ old('donor_conditions', $asset->donor_conditions) }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">حالة القيد</label>
                <select name="restriction_status" class="form-select" required>
                    <option value="unrestricted" @selected(old('restriction_status', $asset->restriction_status ?? 'unrestricted') === 'unrestricted')>غير مقيد</option>
                    <option value="restricted" @selected(old('restriction_status', $asset->restriction_status) === 'restricted')>مقيد</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">نوع القيد</label>
                <select name="restriction_type" class="form-select">
                    <option value="">— لا يوجد —</option>
                    <option value="temporary" @selected(old('restriction_type', $asset->restriction_type) === 'temporary')>مؤقت</option>
                    <option value="permanent" @selected(old('restriction_type', $asset->restriction_type) === 'permanent')>دائم</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">تاريخ انتهاء القيد</label>
                <input type="date" name="restriction_end_date" value="{{ old('restriction_end_date', optional($asset->restriction_end_date)->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-12 mb-3">
                <label class="form-label">ملاحظات القيد</label>
                <textarea name="restriction_notes" class="form-control" rows="2">{{ old('restriction_notes', $asset->restriction_notes) }}</textarea>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-primary">حفظ</button>
            <a class="btn btn-secondary" href="{{ $asset->exists ? route('assets.show', $asset) : route('assets.index') }}">إلغاء</a>
        </div>
    </form>
</div>
<script>
(function () {
    var acq = document.getElementById('acq');
    var section = document.getElementById('funding-section');
    var title = document.getElementById('funding-title');
    var donor = document.querySelector('input[name="donor_name"]');
    var conditions = document.querySelector('textarea[name="donor_conditions"]');
    var restriction = document.querySelector('select[name="restriction_status"]');

    function sync(initial) {
        var v = acq.value;
        var show = v !== 'purchase';
        section.style.display = show ? '' : 'none';
        title.style.display = show ? '' : 'none';
        if (donor) donor.required = (v === 'grant' || v === 'in_kind_donation');
        if (conditions) conditions.required = (v === 'grant');
        if (!initial && restriction && v === 'grant') restriction.value = 'restricted';
    }

    acq.addEventListener('change', function () { sync(false); });
    sync(true);
})();
</script>
@endsection
