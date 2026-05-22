@extends('layouts.app')

@section('bar-title')
    توزيع الحملة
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
                        <i class="bi bi-box-seam"></i>
                        {{ $campaign->title }}
                    </h3>
                    <small>توزيع الحملة على المخيمات</small>
                </div>

                <div style="font-size:50px; opacity:0.2;">
                    <i class="bi bi-diagram-3"></i>
                </div>

            </div>
        </div>

        <!-- 🔥 معلومات الحملة -->
        <div class="row g-3 mb-4">

            {{-- الكمية --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">الكمية</small>
                        <h3 class="fw-bold text-primary mb-0">
                            {{ $campaign->quantity }}
                        </h3>
                    </div>
                </div>
            </div>

            {{-- عدد الأسر --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">عدد الأسر</small>
                        <h3 id="totalFamilies" class="fw-bold mb-0">
                            {{ $totalFamilies }}
                        </h3>
                    </div>
                </div>
            </div>

            {{-- تم التسليم --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">تم التسليم</small>
                        <h3 id="deliveredCamps" class="fw-bold text-success mb-0">
                            {{ $deliveredCamps }}
                        </h3>
                    </div>
                </div>
            </div>

            {{-- المتبقي --}}
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center h-100">
                    <div class="card-body">
                        <small class="text-muted d-block mb-1">مخيمات لم تستلم بعد</small>
                        <h3 id="remainingCamps" class="fw-bold text-warning mb-0">
                            {{ $remainingCamps }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

        <!-- 🔥 جدول المخيمات -->
        <div class="card border-0 shadow-sm">

            <div class="card-header fw-bold pt-4">
                <i class="bi bi-table"></i> توزيع المخيمات
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table id="campsTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>المخيم</th>
                                <th>عدد الأسر</th>
                                <th>الحصة</th>
                                <th>الحالة</th>
                                <th>الإجراء</th>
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
        var oTable;

        $(document).ready(function() {
            BindDataTable();
            RefreshStats(); // 🔥 أول تحميل
        });
        var campaignId = {{ $campaign->id }};

        function BindDataTable() {

            oTable = $('#campsTable').dataTable({

                lengthMenu: [10, 25, 50],
                pageLength: 10,
                paging: true,
                searching: false,
                ordering: false,
                info: true,
                serverSide: true,
                bDestroy: true,
                bSort: true,
                iDisplayLength: 10,
                sPaginationType: "full_numbers",
                bStateSave: true,
                responsive: true,
                dom: '<"top"i>rt<"bottom"flp><"clear">',

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'families_count',
                        name: 'families_count'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],

                ajax: {
                    method: 'POST',
                    contentType: "application/json",
                    url: '/dashboard/distribution/campaign/' + campaignId + '/camps-dt',
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        return JSON.stringify(d);
                    }
                }

            });

        }

        function RefreshStats() {

            $.ajax({
                url: '/dashboard/distribution/stats/' + campaignId,
                type: 'GET',
                success: function(res) {

                    $('#totalFamilies').text(res.totalFamilies);
                    $('#deliveredCamps').text(res.deliveredCamps);
                    $('#remainingCamps').text(res.remainingCamps);

                }
            });

        }
    </script>
@endsection
