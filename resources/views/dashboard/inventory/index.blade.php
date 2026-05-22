@extends('layouts.app')

@section('bar-title')
    المخزون
@endsection

@section('content')
    <div class="container py-4" style="max-width: 1250px;">

        <!-- 🔥 HERO -->
        <div class="card border-0 shadow-sm mb-4"
            style="background: linear-gradient(135deg, #1e3c72, #2a5298); color:white; border-radius:12px;">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="bi bi-box-seam"></i>
                        إدارة المخزون
                    </h3>
                    <small>لوحة تحكم كاملة لمتابعة المواد داخل المستودع</small>
                </div>

                <div style="font-size:50px; opacity:0.2;">
                    <i class="bi bi-boxes"></i>
                </div>

            </div>
        </div>

        <!-- 🔥 KPI CARDS -->
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">عدد المواد</small>
                        <h3 id="stat-items" class="fw-bold">{{ $stats->items ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">إجمالي الداخل</small>
                        <h3 id="stat-in" class="fw-bold text-success">{{ $stats->total_in ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">إجمالي الخارج</small>
                        <h3 id="stat-out" class="fw-bold text-danger">{{ $stats->total_out ?? 0 }}</h3>

                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <small class="text-muted">المواد منخفضة</small>
                        <h3 id="stat-low" class="fw-bold text-warning">{{ $lowItems ?? 0 }}</h3>
                    </div>
                </div>
            </div>

        </div>

        <div class="card border-0 shadow-sm">

            <div class="card-header fw-bold d-flex justify-content-between">
                <span><i class="bi bi-table"></i> بيانات المخزون</span>
                <div class="card-toolbar">
                    <a href="{{ route('inventory.create') }}" class="btn btn-dark  font-weight-bolder Popup"
                        title="سحب من المخزن">
                        <i class="bi bi-box-arrow-up"></i>
                        <span class="svg-icon svg-icon-md"></span>سحب من المخزن
                    </a>
                </div>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center" id="inventoryTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>المادة</th>
                                <th>الداخل</th>
                                <th>الخارج</th>
                                <th>الرصيد</th>
                                <th>محجوز للحملات</th>
                                <th>المتبقي </th>
                                <th>الحالة</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                    </table>
                    💡 المتاح = الرصيد - الكمية المحجوزة للحملات
                </div>

            </div>

        </div>

    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            BindDataTable();
            RefreshStats(); // 🔥 أول تحميل
        });

        var oTable;

        function BindDataTable() {

            oTable = $('#inventoryTable').dataTable({

                serverSide: true,
                processing: true,
                bDestroy: true,

                ajax: {
                    method: 'POST',
                    url: '/dashboard/inventory/AjaxDT',
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        return JSON.stringify(d);
                    },
                    contentType: "application/json"
                },

                columns: [{
                        data: 'item_id'
                    },
                    {
                        data: 'item_name'
                    },
                    {
                        data: 'total_in'
                    },
                    {
                        data: 'total_out'
                    },
                    {
                        data: 'stock'
                    },
                    {
                        data: 'reserved'
                    },
                    {
                        data: 'available'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'actions'
                    },

                ]

            });

        }

        function RefreshStats() {

            $.ajax({
                url: '/dashboard/inventory/stats',
                type: 'GET',
                success: function(res) {

                    console.log('STATS:', res); // 🔥 تشخيص

                    $('#stat-items').text(res.items);
                    $('#stat-in').text(res.total_in);
                    $('#stat-out').text(res.total_out);
                    $('#stat-low').text(res.low);

                }
            });

        }
    </script>
@endsection
