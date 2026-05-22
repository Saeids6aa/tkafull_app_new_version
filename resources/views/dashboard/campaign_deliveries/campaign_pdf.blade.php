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

/* 🔥 Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    width: 80px;
    text-align: center;
}

.date {
    text-align: right;
    font-size: 12px;
}

.title {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin-top: 10px;
}

/* 🔥 Info Table */
.info-table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

.info-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

/* 🔥 Data Table */
table.data {
    width: 100%;
    border-collapse: collapse;
    margin-top: 30px;
}

table.data th {
    background: #f3f3f3;
    border: 1px solid #ddd;
    padding: 10px;
}

table.data td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

/* 🔥 Signature */
.signature {
    margin-top: 40px;
}
</style>
</head>

<body>

@php
$inProgress = $families->where('status', 'inProgress');
$others = $families->where('status', '!=', 'inProgress');
@endphp

<!-- 🔥 HEADER -->
<div class="header" style="text-align:center; display:block;">

    <div class="date" style="text-align:right;">
        التاريخ: {{ now()->format('Y-m-d') }}
    </div>

    <div class="logo" style="margin:10px auto;">
        <img src="{{ public_path('Logo-tkafuul.png') }}" width="80">
    </div>

    <div style="margin-top:10px;">
        الحملة: {{ $campaign->title }}<br>
        المخيم: {{ $camp->name }}
    </div>

</div>

<div class="title">
    تقرير تسليم الأسر
</div>

<!-- 🔥 INFO -->
<table class="info-table">
<tr>
    <td>عدد الأسر قيد التسليم</td>
    <td>{{ count($inProgress) }}</td>
</tr>

<tr>
    <td>الحالات الأخرى</td>
    <td>{{ count($others) }}</td>
</tr>

<tr>
    <td>كمية الحملة</td>
    <td>{{ $campaign->quantity }}</td>
</tr>
</table>

<!-- 🔥 جدول قيد التسليم -->
<table class="data">
<thead>
<tr>
    <th>#</th>
    <th>اسم الأسرة</th>
    <th>رقم الهوية</th>
    <th>عدد الأفراد</th>
    <th>حالة التسليم</th>
    <th>التوقيع</th>
</tr>
</thead>

<tbody>
@foreach($inProgress as $i => $f)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $f->name }}</td>
    <td>{{ $f->id_number }}</td>
    <td>{{ $f->members_count }}</td>

    <td style="color:#e6a700; font-weight:bold;">
    </td>

    <td>__________________</td>
</tr>
@endforeach
</tbody>
</table>

<!-- 🔥 جدول الحالات الأخرى -->
@if(count($others) > 0)

<div style="margin-top:40px; font-weight:bold;">
    الحالات الأخرى (تمت معالجتها):
</div>

<table class="data">
<thead>
<tr>
    <th>#</th>
    <th>اسم الأسرة</th>
    <th>رقم الهوية</th>
    <th>عدد الأفراد</th>
    <th>الحالة</th>
</tr>
</thead>

<tbody>
@foreach($others as $i => $f)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $f->name }}</td>
    <td>{{ $f->id_number }}</td>
    <td>{{ $f->members_count }}</td>

    <td>
        @if($f->status == 'completed')
            <span style="color:green; font-weight:bold;">تم التسليم</span>
        @else
            <span style="color:red; font-weight:bold;">لم يتم التسليم</span>
        @endif
    </td>
</tr>
@endforeach
</tbody>
</table>

@endif

<!-- 🔥 SIGNATURE -->
<div class="signature">

    <p>اسم المندوب: ________________________</p>
    <p>التوقيع: ____________________________</p>
    <p>التاريخ: ____________________________</p>

</div>

</body>
</html>
