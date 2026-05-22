@extends('layouts.app')

@section('bar-title')
    تقارير المتبرع - {{ $donor->name }}
@endsection
@section('page-title')
    تقارير
@endsection


@section('content')
    <div class="container py-4" style="max-width: 1200px;">

        <!-- 🔥 HEADER -->
       <div class="d-flex justify-content-between align-items-center mb-4">

    <!-- 🔹 العنوان -->
    <div>
        <h4 class="fw-bold mb-1">تفاصيل المتبرع</h4>
        <small class="text-muted">{{ $donor->name }}</small>
    </div>

    <!-- 🔹 الأزرار -->
    <div class="d-flex gap-2">

        <a href="{{ route('reports.donor.detailed.pdf', $donor->id) }}"
            class="btn btn-outline-success">
            <i class="la la-file-pdf"></i>
            تقرير تفصيلي
        </a>

        <a href="{{ route('reports.donor.pdf' , $donor->id) }}"
            class="btn btn-outline-success">
            <i class="la la-file-pdf"></i>
            تصدير PDF
        </a>

        <a href="{{ route('reports.donors') }}"
            class="btn btn-light">
            ← رجوع
        </a>

    </div>

</div>

        <!-- 🔥 DONOR INFO -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">

                <div class="row text-center">

                    <div class="col-md-4">
                        <div class="fw-semibold text-muted">الاسم</div>
                        <div class="fw-bold">{{ $donor->name }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="fw-semibold text-muted">الهاتف</div>
                        <div>{{ $donor->contact_phone }}</div>
                    </div>

                    <div class="col-md-4">
                        <div class="fw-semibold text-muted">العنوان</div>
                        <div>{{ $donor->address }}</div>
                    </div>

                </div>

            </div>
        </div>

        <!-- 🔥 STATS -->
        <div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="text-muted small">عدد العطاءات</div>
                <h3 class="fw-bold text-dark">
                    {{ $stats->total_givings ?? 0 }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="text-muted small">الإجمالي (من المخزون)</div>
                <h3 class="fw-bold text-primary">
                    {{ number_format($stats->total ?? 0) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="text-muted small">المستخدم</div>
                <h3 class="fw-bold text-warning">
                    {{ number_format($stats->used ?? 0) }}
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body">
                <div class="text-muted small">المتبقي</div>
                <h3 class="fw-bold text-success">
                    {{ number_format($stats->remaining ?? 0) }}
                </h3>
            </div>
        </div>
    </div>

</div>

        <!-- 🔥 TABLE -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 fw-bold">
                سجل العطاءات
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table align-middle table-hover text-center" id="donorTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>المادة</th>
                                <th>الأصلي</th>
                                <th>المستخدم</th>
                                <th>المتبقي</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                                <th>اجراءات</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>

    </div>
@endsection


@section('script')
<script>
    $(document).ready(function() {

        var donorTable;

        if ($.fn.DataTable.isDataTable('#donorTable')) {
            $('#donorTable').DataTable().destroy();
        }

        donorTable = $('#donorTable').DataTable({

            processing: true,
            serverSide: true,

            ajax: {
                method: 'POST',
                url: '/dashboard/reports/donors/details/AjaxDT',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                    d.id = "{{ $id }}";
                }
            },

            columns: [
                { data: 'id' },

                { data: 'item_name' },

                // 🔥 الأصلي من المخزون
                { data: 'total_quantity' },

                // 🔥 المستخدم
                { data: 'used' },

                // 🔥 المتبقي
                { data: 'remaining' },

                { data: 'status' },

                { data: 'date' },

                {
                    data: 'actions',
                    orderable: false,
                    searchable: false
                }
            ]

        });

    });
</script>
@endsection
