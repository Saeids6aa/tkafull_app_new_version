@extends('layouts.app')

@section('bar-title')
    تقارير الحملات
@endsection

@section('page-title')
    تفاصيل الحملة
@endsection

@section('content')

<div class="container-fluid">

    <!-- 🔵 HEADER -->
    <div class="card p-4 mb-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h4 class="fw-bold mb-1">{{ $campaign->title }}</h4>
                <small class="text-muted">
                    تاريخ الإنشاء:
                    {{ \Carbon\Carbon::parse($campaign->created_at)->format('Y-m-d') }}
                </small>
            </div>

            <div>
                @if($campaign->status == 'pending')
                    <span class="badge bg-warning px-3 py-2">قيد الانتظار</span>
                @elseif($campaign->status == 'inProgress')
                    <span class="badge bg-primary px-3 py-2">قيد التنفيذ</span>
                @else
                    <span class="badge bg-success px-3 py-2">مكتملة</span>
                @endif
            </div>

        </div>
    </div>

    <!-- 🟢 KPI -->
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-4 border-primary">
                <small class="text-muted">الكمية الكلية</small>
                <h3 class="fw-bold">{{ $campaign->quantity }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-4 border-success">
                <small class="text-muted">تم التسليم</small>
                <h3 class="fw-bold text-success">{{ $families->completed ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-4 border-danger">
                <small class="text-muted">المتبقي</small>
                <h3 class="fw-bold text-danger">
                    {{ $campaign->quantity - ($families->completed ?? 0) }}
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-3 shadow-sm border-start border-4 border-info">
                <small class="text-muted">نسبة الإنجاز</small>
                <h3 class="fw-bold text-primary">{{ $progress }}%</h3>
            </div>
        </div>

    </div>

    <!-- 📊 PROGRESS -->
    <div class="card p-4 mb-4 shadow-sm">

        <div class="d-flex justify-content-between mb-2">
            <span class="fw-bold">تقدم الحملة</span>
            <span class="text-muted">{{ $progress }}%</span>
        </div>

        <div class="progress" style="height:12px;">
            <div class="progress-bar bg-success"
                 style="width: {{ $progress }}%">
            </div>
        </div>

        <small class="text-muted mt-2 d-block">
            تم تسليم {{ $families->completed ?? 0 }} من أصل {{ $campaign->quantity }}
        </small>

    </div>

    <div class="row">

        <!-- 🟣 CAMPS -->
        <div class="col-md-6">
            <div class="card p-4 mb-4 shadow-sm">

                <h6 class="fw-bold mb-3">توزيع المخيمات</h6>

                @forelse($camps as $camp)

                    <div class="mb-3">

                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">{{ $camp->name }}</span>
                            <span>{{ $camp->quantity }} طرد</span>
                        </div>

                        <div class="progress mt-2" style="height:8px;">
                            <div class="progress-bar bg-info"
                                 style="width: {{ $camp->percent }}%">
                            </div>
                        </div>

                        <small class="text-muted">
                            {{ round($camp->percent) }}% من الحملة
                        </small>

                    </div>

                @empty
                    <p class="text-muted">لا يوجد بيانات مخيمات</p>
                @endforelse

            </div>
        </div>

        <!-- 🟠 SUMMARY -->
        <div class="col-md-6">
            <div class="card p-4 mb-4 shadow-sm">

                <h6 class="fw-bold mb-3">ملخص الحملة</h6>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>عدد الأسر المنجزة</span>
                    <strong class="text-success">{{ $families->completed ?? 0 }}</strong>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>قيد التنفيذ</span>
                    <strong class="text-warning">{{ $families->inProgress ?? 0 }}</strong>
                </div>

                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span>فشل</span>
                    <strong class="text-danger">{{ $families->failed ?? 0 }}</strong>
                </div>

                <div class="d-flex justify-content-between py-2">
                    <span>إجمالي المستفيدين</span>
                    <strong>
                        {{ ($families->completed ?? 0) + ($families->inProgress ?? 0) + ($families->failed ?? 0) }}
                    </strong>
                </div>

            </div>
        </div>

    </div>

    <!-- 🟤 FUNDING -->
    <div class="card p-4 shadow-sm">

        <h6 class="fw-bold mb-3">الممولين</h6>

        @forelse($funding as $f)

            <div class="d-flex justify-content-between py-2 border-bottom">
<span class="badge rounded-pill px-3 py-2"
      style="background:#eef4ff; color:#3b5bdb; font-weight:500;">
    {{ $f->donor_name }}
</span>
                <strong>{{ $f->quantity }}</strong>
            </div>

        @empty
            <p class="text-muted">لا يوجد بيانات تمويل</p>
        @endforelse

    </div>

</div>

@endsection
