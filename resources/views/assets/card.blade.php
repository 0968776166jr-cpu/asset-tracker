<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بطاقة {{ $asset->name }}</title>
    <style>
        body { font-family: Tahoma, Arial, sans-serif; margin: 0; padding: 24px; display: flex; justify-content: center; }
        .label { width: 320px; border: 2px solid #1f4e79; border-radius: 10px; padding: 14px; text-align: center; }
        .label h3 { margin: 0 0 8px; color: #1f4e79; font-size: 16px; }
        .qr svg { width: 180px; height: 180px; }
        .meta { font-size: 13px; margin: 4px 0; }
        .noprint { text-align: center; margin-top: 16px; }
        .noprint button { padding: 8px 18px; font-size: 14px; cursor: pointer; }
        @media print {
            .noprint { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
<div>
    <div class="label">
        <h3>{{ $asset->organization->name }}</h3>
        <div class="qr">{!! $qrSvg !!}</div>
        <div><strong>{{ $asset->name }}</strong></div>
        <div class="meta">الرمز: {{ $asset->qr_code }}</div>
        <div class="meta">الرقم التسلسلي: {{ $asset->serial_number }}</div>
        <div class="meta">الفرع: {{ $asset->branch->name ?? '—' }}</div>
        <div class="meta">الحالة: {{ \App\Models\Asset::STATUSES[$asset->status] ?? $asset->status }}</div>
    </div>
    <div class="noprint">
        <button onclick="window.print()">طباعة</button>
        <a href="{{ route('assets.show', $asset) }}">رجوع</a>
    </div>
</div>
</body>
</html>
