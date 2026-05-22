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
            margin-bottom: 10px;
        }

        .title {
            font-size: 22px;
            font-weight: bold;
        }

        .subtitle {
            font-size: 14px;
            color: #666;
        }

        /* 🔥 الكاردات */
        .info-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            width: 25%;
        }

        .label {
            font-size: 12px;
            color: #777;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            margin-top: 5px;
        }

        /* 🔥 جدول */
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        table.data th {
            background: #f3f3f3;
            padding: 10px;
            border: 1px solid #ddd;
        }

        table.data td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        /* 🔥 نسبة */
        .progress-box {
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* 🔥 footer */
        .footer {
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #888;
        }

    </style>
</head>

<body>

    <!-- 🔥 HEADER -->
    <div class="header">
        <img src="{{ public_path('Logo-tkafuul.png') }}" class="logo">

        <div class="title">
            تقرير المتبرع - {{ $donor->name }}
        </div>

        <div class="subtitle">
            نظام تكافل
        </div>
    </div>

    <!-- 🔥 INFO -->
    <table class="info-table">
        <tr>
            <td>
                <div class="label">الاسم</div>
                <div class="value">{{ $donor->name }}</div>
            </td>

            <td>
                <div class="label">الهاتف</div>
                <div class="value">{{ $donor->contact_phone }}</div>
            </td>

            <td>
                <div class="label">العنوان</div>
                <div class="value">{{ $donor->address }}</div>
            </td>

            <td>
                <div class="label">عدد العطاءات</div>
                <div class="value">{{ $stats->total_givings }}</div>
            </td>
        </tr>

        <tr>
            <td>
                <div class="label">الإجمالي</div>
                <div class="value">{{ $stats->total }}</div>
            </td>

            <td>
                <div class="label">المستخدم</div>
                <div class="value">{{ $stats->used }}</div>
            </td>

            <td>
                <div class="label">المتبقي</div>
                <div class="value">{{ $stats->remaining }}</div>
            </td>

            <td>
                <div class="label">عدد السجلات</div>
                <div class="value">{{ count($givings) }}</div>
            </td>
        </tr>
    </table>

<!-- 🔥 TABLE -->
<table class="data">
    <thead>
        <tr>
            <th>#</th>
            <th>المادة</th>
            <th>الأصلي (IN)</th>
            <th>المستخدم (OUT)</th>
            <th>المتبقي</th>
            <th>التاريخ</th>
        </tr>
    </thead>

    <tbody>
        @forelse($givings as $index => $g)
            <tr>
                <td>{{ $index + 1 }}</td>

                <td>{{ $g->item_name }}</td>

                <td>
                    <strong>{{ number_format($g->original_quantity) }}</strong>
                </td>

                <td class="text-warning">
                    {{ number_format($g->used) }}
                </td>

                <td class="{{ $g->quantity == 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($g->quantity) }}
                </td>

                <td>{{ $g->date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">لا يوجد عطاءات لهذا المتبرع</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- 🔥 نسبة -->
@php
    $percentage = ($stats->total > 0)
        ? round(($stats->used / $stats->total) * 100)
        : 0;
@endphp

<div class="progress-box">
    نسبة الاستهلاك: {{ $percentage }}%

    {{-- <div style="margin-top:10px; height:8px; background:#eee; border-radius:5px;">
        <div style="
            width: {{ $percentage }}%;
            height: 100%;
            background: {{ $percentage == 100 ? '#dc3545' : '#28a745' }};
            border-radius:5px;
        "></div>
    </div> --}}
</div>

    <!-- 🔥 FOOTER -->
    <div class="footer">
        تم إنشاء التقرير بتاريخ {{ now()->format('Y-m-d') }}
    </div>

</body>
</html>
