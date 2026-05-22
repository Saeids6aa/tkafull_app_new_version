@extends('layouts.app')

@section('bar-title')
    تقارير الحملات
@endsection

@section('page-title')
    تقرير الحملات
@endsection
@section('style')
    <style>
        table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        table td {
            vertical-align: middle !important;
        }

        .badge {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 6px;
        }

        .form-label {
            font-weight: bold;
            font-size: 13px;
        }

        #btnFilter {
            background: linear-gradient(45deg, #3699ff, #5e72e4);
            border: none;

        }

        #btnReset {
            display: none;
        }
    </style>
@endsection


@section('content')
    <div class="container-fluid px-3">

        <!-- 🔥 Header بسيط -->
        <div class="mb-3">
            <h4 class="mb-1">📊 تقارير الحملات</h4>
            <small class="text-muted">تحليل شامل للأداء والتوزيع</small>
        </div>

        <!-- 🔥 KPI Cards -->
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <small class="text-muted">عدد الحملات</small>
                    <h4 class="text-primary" id="kpi_total_campaigns">{{ $totalCampaigns }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <small class="text-muted">الكمية </small>
                    <h4 class="text-dark" id="kpi_total_quantity">{{ $totalQuantity }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <small class="text-muted"> التسليمات المكتملة </small>
                    <h4 class="text-success" id="kpi_completed">{{ $completed }}</h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card p-3 text-center shadow-sm">
                    <small class="text-muted">المتبقي</small>
                    <h4 class="text-danger" id="kpi_remaining">{{ $remaining }}</h4>
                </div>
            </div>

        </div>

        <!-- 🔥 Filters -->
        <div class="card mb-3 p-3 shadow-sm">
            <div class="row g-2 align-items-end">

                <div class="col-md-3">
                    <label>اسم الحملة</label>
                    <input type="text" id="filter_title" class="form-control">
                </div>

                <div class="col-md-2">
                    <label>من تاريخ</label>
                    <input type="date" id="from_date" class="form-control">
                </div>

                <div class="col-md-2">
                    <label>إلى تاريخ</label>
                    <input type="date" id="to_date" class="form-control">
                </div>

                <div class="col-md-2">
                    <label>الحالة</label>
                    <select id="filter_status" class="form-control">
                        <option value="">الكل</option>
                        <option value="pending">قيد الانتظار</option>
                        <option value="inProgress">قيد التنفيذ</option>
                        <option value="completed">مكتملة</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">المخيم</label>
                    <select id="filter_camp" class="form-control">
                        <option value="">الكل</option>

                        @foreach ($camps as $camp)
                            <option value="{{ $camp->id }}">{{ $camp->name }} </option>
                        @endforeach

                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">

                    <button id="btnFilter" class="btn btn-primary flex-fill">
                        <i class="fa fa-filter mr-1"></i>
                        فلترة
                    </button>

                    <button id="btnReset" class="btn btn-light flex-fill">
                        <i class="fa fa-times mr-1"></i>
                        إلغاء
                    </button>

                </div>

            </div>


        </div>

        <!-- 🔥 Table -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table align-middle text-center" id="tblCampaigns">

                    <thead class="bg-dark text-white">
                        <tr>
                            <th>الحملة</th>
                            <th>الحالة</th>
                            <th>الكمية</th>
                            <th>نسبة الإنجاز</th>
                            <th>المتبقي</th>
                            <th>التاريخ</th>
                            <th>الإجراء</th>
                        </tr>
                    </thead>

                </table>

            </div>
        </div>

    </div>
@endsection

@section('script')
   <script>
    $(function() {
        BindTable();
        checkFilters(); // 🔥 أول تحميل
    });

    /* =========================
       DataTable
    ========================= */

    function BindTable() {

        $('#tblCampaigns').DataTable({
            processing: true,
            serverSide: true,
            destroy: true,

            ajax: {
                url: "{{ route('reports.campaigns.ajax') }}",
                type: "POST",
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                    d.status = $('#filter_status').val();
                    d.title = $('#filter_title').val();
                    d.from_date = $('#from_date').val();
                    d.to_date = $('#to_date').val();
                    d.camp_id = $('#filter_camp').val();
                }
            },

            columns: [

                {
                    data: 'title',
                    defaultContent: '-'
                },

                {
                    data: 'status',
                    orderable: false,
                    searchable: false
                },

                {
                    data: 'quantity',
                    defaultContent: '0'
                },

                {
                    data: 'progress',
                    orderable: false,
                    render: function(data, type, row) {

                        let percent = 0;

                        if (data) {
                            percent = parseInt(data.replace('%', '')) || 0;
                        }

                        return `
                        <div style="min-width:100px">
                            <div class="progress" style="height:6px;">
                                <div class="progress-bar bg-success" style="width:${percent}%"></div>
                            </div>
                            <small>${percent}%</small>
                        </div>
                    `;
                    }
                },

                {
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {

                        let total = parseInt(row.camps_quantity) || 0;
                        let completed = parseInt(row.completed) || 0;
                        let remaining = total - completed;

                        return `
                        <div class="text-center" style="line-height:1.4">

                            <div class="text-muted small">
                                الكمية: <strong>${total}</strong>
                            </div>

                            <div class="text-success small">
                                تم التسليم: <strong>${completed}</strong>
                            </div>

                            <div class="text-danger fw-bold">
                                المتبقي: ${remaining}
                            </div>

                        </div>
                    `;
                    }
                },

                {
                    data: 'date',
                    name: 'date'
                },

                {
                    data: 'id',
                    orderable: false,
                    searchable: false,
                    render: function(data) {
                        return `
                        <a href="/dashboard/reports/campaigns/${data}"
                           class="btn btn-sm btn-light-dark">
                           👁
                        </a>
                    `;
                    }
                }

            ]
        });
    }

    /* =========================
       🔥 CHECK FILTERS
    ========================= */

    function checkFilters() {

        let hasValue = false;

        let filters = [
            '#filter_title',
            '#from_date',
            '#to_date',
            '#filter_status',
            '#filter_camp'
        ];

        filters.forEach(function(selector) {
            let val = $(selector).val();
            if (val && val.toString().trim() !== '') {
                hasValue = true;
            }
        });

        if (hasValue) {
            $('#btnReset').fadeIn(150);
        } else {
            $('#btnReset').fadeOut(150);
        }
    }

    /* =========================
       🔥 EVENTS
    ========================= */

    // عند تغيير أي فلتر
    $('#filter_title, #from_date, #to_date, #filter_status, #filter_camp')
        .on('keyup change', function() {
            checkFilters();
        });

    // زر الفلترة
    $(document).on('click', '#btnFilter', function() {
        $('#tblCampaigns').DataTable().ajax.reload();
        checkFilters();
    });

    // زر الإلغاء
    $(document).on('click', '#btnReset', function() {

        $('#filter_status').val('');
        $('#filter_title').val('');
        $('#from_date').val('');
        $('#to_date').val('');
        $('#filter_camp').val('');

        $('#tblCampaigns').DataTable().ajax.reload();

        checkFilters(); // 🔥 يخفي الزر
    });

</script>
@endsection
