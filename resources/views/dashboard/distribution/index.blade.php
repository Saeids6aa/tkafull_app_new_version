@extends('layouts.app')

@section('bar-title')
    توزيع الحملات
@endsection
@section('page-title')
توزيع الحملات
@endsection


@section('content')
<div class="container py-4" style="max-width: 1250px;">

    <!-- 🔥 HERO -->
    <div class="card border-0 shadow-sm mb-4"
        style="background: linear-gradient(135deg, #1e3c72, #2a5298); color:white; border-radius:12px;">

        <div class="card-body d-flex justify-content-between align-items-center">

            <div>
                <h3 class="fw-bold mb-1">
                    <i class="bi bi-megaphone"></i>
                    توزيع الحملات
                </h3>
                <small>إدارة توزيع الحملات على المخيمات والأسر</small>
            </div>

            <div style="font-size:50px; opacity:0.2;">
                <i class="bi bi-diagram-3"></i>
            </div>

        </div>
    </div>

    <!-- 🔥 KPI CARDS -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <small class="text-muted">عدد الحملات</small>
                    <h3 id="stat-campaigns" class="fw-bold">{{ $stats['campaigns'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <small class="text-muted">إجمالي الأسر</small>
                    <h3 id="stat-families" class="fw-bold text-primary">{{ $stats['families'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <small class="text-muted">تم التسليم</small>
                    <h3 id="stat-completed" class="fw-bold text-success">{{ $stats['completed'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <small class="text-muted">قيد الانتظار</small>
                    <h3 id="stat-pending" class="fw-bold text-warning">{{ $stats['pending'] ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- 🔥 TABLE -->
    <div class="card border-0 shadow-sm">

        <div class="card-header fw-bold d-flex justify-content-between">
            <span><i class="bi bi-table"></i> الحملات</span>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center" id="campaignTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الحملة</th>
                            <th>الكمية</th>
                            <th>عدد الأسر</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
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
        BindDataTable();
    });

        function BindDataTable() {

        // 🔥 تدمير الجدول إذا موجود
        if ($.fn.DataTable.isDataTable('#campaignTable')) {
            $('#campaignTable').DataTable().destroy();
        }

        // 🔥 إنشاء الجدول
        $('#campaignTable').DataTable({
            processing: true,
            serverSide: true,

            ajax: {
                url: "{{ route('distribution.AjaxDT') }}",
                type: "POST",
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                }
            },

            columns: [{
                    data: 'id',
                    name: 'id',
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'quantity',
                    name: 'quantity'
                },
                {
                    data: 'families_count',
                    name: 'families_count',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ]
        });

    }
</script>
@endsection
