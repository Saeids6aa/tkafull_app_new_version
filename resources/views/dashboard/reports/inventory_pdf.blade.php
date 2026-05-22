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

        .info-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .info-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            width: 33%;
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
            تقرير حركة المخزون
        </div>

        <div class="subtitle">
            نظام تكافل
        </div>
    </div>

    <!-- 🔥 INFO -->
    <table class="info-table">
        <tr>

            <td>
                <div class="label">إجمالي الإدخال (حسب الفلتر)</div>
                <div class="value">{{ $total_in }}</div>
            </td>

            <td>
                <div class="label">إجمالي السحب (حسب الفلتر)</div>
                <div class="value">{{ $total_out }}</div>
            </td>

            <td>
                <div class="label">الرصيد الحقيقي</div>
                <div class="value">{{ $real_balance }}</div>
            </td>

        </tr>
    </table>

    <!-- 🔥 الفلاتر -->
    @if ($request->item_id || $request->type || $request->from || $request->to || $request->reference_type)
        <div style="margin-top:15px; font-size:13px; text-align:center;">

            @if ($itemName)
                المادة: {{ $itemName }} |
            @endif

            @if ($request->type)
                النوع: {{ $request->type == 'IN' ? 'إدخال' : 'سحب' }} |
            @endif

            @if ($request->reference_type)
                نوع السحب:
                @if ($request->reference_type == 'camp_delivery')
                    مخيم |
                @elseif($request->reference_type == 'campaign')
                    حملة |
                @elseif($request->reference_type == 'manual')
                    يدوي |
                @elseif($request->reference_type == 'giving')
                    عطاء |
                @endif
            @endif

            @if ($request->from)
                من: {{ $request->from }} |
            @endif

            @if ($request->to)
                إلى: {{ $request->to }}
            @endif

        </div>
    @endif

    <!-- 🔥 TABLE -->
    <h4 style="margin-top:30px;">سجل حركة المخزون</h4>

    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>الفئة</th>
                <th>المادة</th>
                <th>النوع</th>
                <th>نوع الحركة</th>
                <th>الجهة</th>
                <th>الكمية</th>
                <th>المستخدم</th>
                <th>التاريخ</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $i => $row)
                <tr>

                    <td>{{ $i + 1 }}</td>

                    <td>{{ $row->category_name ?? '-' }}</td>

                    <td>{{ $row->item_name }}</td>

                    <td>
                        {{ $row->type == 'IN' ? 'إدخال' : 'سحب' }}
                    </td>

                    {{-- 🔥 أهم تعديل هون --}}
                    <td>
                        @if ($row->type == 'IN')
                            عطاء

                        @elseif($row->reference_type == 'camp_delivery')
                            تسليم مخيم

                        @elseif($row->reference_type == 'campaign')
                            حجز حملة

                        @else
                            سحب يدوي
                        @endif
                    </td>

                    {{-- 🔥 الجهة --}}
                    <td>
                        @if ($row->reference_type == 'camp_delivery')
                            {{ $row->camp_name ?? 'مخيم' }}

                        @elseif($row->reference_type == 'campaign')
                            {{ $row->campaign_name ?? '-' }}

                        @else
                            {{ $row->donor_name ?? '-' }}
                        @endif
                    </td>

                    <td>{{ $row->quantity }}</td>

                    <td>{{ $row->admin_name ?? '-' }}</td>

                    <td>{{ $row->date }}</td>

                </tr>
            @empty
                <tr>
                    <td colspan="9">لا يوجد بيانات</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 🔥 FOOTER -->
    <div class="footer">
        تم إنشاء التقرير بتاريخ {{ now()->format('Y-m-d') }}
    </div>

</body>

</html>
