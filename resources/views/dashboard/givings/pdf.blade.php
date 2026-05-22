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

        /* 🔥 جدول الحملات */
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
            تقرير العطاء - {{ $giving->item_name }}
        </div>

        <div class="subtitle">
            نظام تكافل
        </div>
    </div>

    <!-- 🔥 INFO -->
    <table class="info-table">
        <tr>
            <td>
                <div class="label">المادة</div>
                <div class="value">{{ $giving->item_name }}</div>
            </td>

            <td>
                <div class="label">المتبرع</div>
                <div class="value">{{ $giving->donor_name ?? '—' }}</div>
            </td>

            <td>
                <div class="label">الأصلي</div>
                <div class="value">{{ $original }}</div>
            </td>

            <td>
                <div class="label">المتبقي</div>
                <div class="value">{{ $remaining }}</div>
            </td>
        </tr>
    </table>

    <!-- 🔥 TABLE -->
  <h4 style="margin-top:20px;">سجل استخدام العطاء</h4>

<table class="data">
    <thead>
        <tr>
            <th>#</th>
            <th>النوع</th>
            <th>الجهة</th>
            <th>الكمية</th>
            <th>التاريخ</th>
        </tr>
    </thead>

    <tbody>
        @forelse($withdrawals as $index => $w)
            <tr>
                <td>{{ $index + 1 }}</td>

                <!-- 🔥 نوع السحب -->
                <td>
                    @if($w->reference_type == 'camp_delivery')
                        حملة
                    @else
                        يدوي
                    @endif
                </td>

                <!-- 🔥 الجهة -->
                <td>
                    @if($w->reference_type == 'camp_delivery')
                        {{ $w->campaign_name ?? '-' }}
                    @else
                        سحب يدوي
                    @endif
                </td>

                <!-- 🔥 الكمية -->
                <td>{{ $w->quantity }}</td>

                <!-- 🔥 التاريخ -->
                <td>{{ $w->date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">لا يوجد استخدام لهذا العطاء</td>
            </tr>
        @endforelse
    </tbody>
</table>

    <!-- 🔥 نسبة -->
    <div class="progress-box">
        نسبة الاستهلاك: {{ $percentage }}%
    </div>

    <!-- 🔥 FOOTER -->
    <div class="footer">
        تم إنشاء التقرير بتاريخ {{ now()->format('Y-m-d') }}
    </div>

</body>

</html>
