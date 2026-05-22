<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">

<style>
    body {
        font-family: dejavusans;
        direction: rtl;
        margin: 40px;
    }

    .header {
        text-align: center;
        margin-bottom: 20px;
    }

    .logo {
        width: 80px;
    }

    .title {
        font-size: 22px;
        font-weight: bold;
    }

    .block {
        margin-top: 25px;
        page-break-inside: avoid;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    th {
        background: #f5f5f5;
    }

</style>
</head>

<body>

<!-- 🔥 HEADER -->
<div class="header">
    <img src="{{ public_path('Logo-tkafuul.png') }}" class="logo">
    <div class="title">تقرير تفصيلي - {{ $donor->name }}</div>
</div>

<!-- 🔥 معلومات -->
<div>
    <strong>الاسم:</strong> {{ $donor->name }}<br>
    <strong>الهاتف:</strong> {{ $donor->contact_phone }}<br>
    <strong>العنوان:</strong> {{ $donor->address }}
</div>

<!-- 🔥 العطاءات -->
@foreach($givings as $g)

<div class="block">

    <h3> المادة - {{ $g->item_name }}</h3>

    <p>
        الأصلي: {{ $g->original_quantity }} |
        المستخدم: {{ $g->used }} |
        المتبقي: {{ $g->quantity }}
    </p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>النوع</th>
                <th>المصدر</th>
                <th>الكمية</th>
                <th>التاريخ</th>
            </tr>
        </thead>

        <tbody>
            @forelse($g->withdrawals as $i => $w)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $w->type }}</td>
                    <td>{{ $w->source_name }}</td>
                    <td>{{ $w->quantity }}</td>
                    <td>{{ $w->date }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">لا يوجد سحب لهذا العطاء</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endforeach
</body>
</html>
