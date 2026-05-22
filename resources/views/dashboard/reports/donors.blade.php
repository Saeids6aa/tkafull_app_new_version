@extends('layouts.app')
@section('bar-title')
    تقارير
@endsection
@section('page-title')
    تقارير
@endsection
@section('content')
    <div class="container py-4">
        <!-- 🔥 HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h4 class="fw-bold mb-0">
                تقارير المتبرعين
            </h4>

        </div>

        <!-- 🔥 CARDS -->
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <small class="text-muted">عدد المتبرعين</small>
                        <h3 class="fw-bold" id="totalDonors">--</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <small class="text-muted">إجمالي الكميات</small>
                        <h3 class="fw-bold text-primary" id="totalQty">--</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <small class="text-muted">المستخدم</small>
                        <h3 class="fw-bold text-warning" id="usedQty">--</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <small class="text-muted">المتبقي</small>
                        <h3 class="fw-bold text-success" id="remainingQty">--</h3>
                    </div>
                </div>
            </div>

        </div>

        <!-- 🔥 FILTERS -->
        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <div class="row g-2">
                    <div class="col-md-4">
                        <select id="filter_doner" class="form-control">
                            <option value="">كل المتبرعين</option>
                            @foreach (\App\Models\Doner::all() as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" id="from" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <input type="date" id="to" class="form-control">
                    </div>
                    <div class="col-md-3">

                        <select id="status" class="form-control">
                            <option value="">كل الحالات</option>
                            <option value="new">جديد</option>
                            <option value="active">نشط</option>
                            <option value="finished">منتهي</option>
                            <option value="empty">بدون بيانات</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button id="resetFilters" class="btn btn-light w-100">
                            إعادة تعيين
                        </button>
                    </div>

                </div>

            </div>
        </div>

        <!-- 🔥 TABLE -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table align-middle table-hover" id="reportTable">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المتبرع</th>
                            <th>عدد العطاءات</th>
                            <th>الإجمالي</th>
                            <th>المستخدم</th>
                            <th>المتبقي</th>
                            <th>الحالة</th>
                            <th>تفاصيل</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>

    </div>
@endsection

@section('script')
    <script>
        var oTable;

        $(document).ready(function() {
            BindDataTable();
        });

        function BindDataTable() {

            oTable = $('#reportTable').dataTable({

                serverSide: true,
                bDestroy: true,

                ajax: {
                    method: 'POST',
                    url: '/dashboard/reports/donors/AjaxDT',
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.doner_id = $('#filter_doner').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                        d.status = $('#status').val();
                    }
                },

                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'total_givings'
                    },
                    {
                        data: 'total_quantity'
                    },
                    {
                        data: 'used_quantity'
                    },
                    {
                        data: 'remaining_quantity'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'actions'
                    }
                ],

                drawCallback: function(settings) {

                    var data = settings.json.data;

                    let total = 0;
                    let used = 0;
                    let remaining = 0;

                    data.forEach(row => {
                        total += parseInt(row.total_quantity);
                        used += parseInt(row.used_quantity);
                        remaining += parseInt(row.remaining_quantity);
                    });

                    $('#totalDonors').text(data.length);
                    $('#totalQty').text(total);
                    $('#usedQty').text(used);
                    $('#remainingQty').text(remaining);
                }

            });

        }

        // 🔥 filters
        $('#filter_doner, #from, #to,#status').change(function() {
            oTable.api().ajax.reload(null, false);

        });

        $('#resetFilters').click(function() {

            $('#filter_doner').val('').trigger('change');
            $('#from').val('');
            $('#to').val('');

            oTable.api().ajax.reload();
        });
    </script>
@endsection
