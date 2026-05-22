@extends('layouts.app')
@section('bar-title')
    العطاءات
@endsection
@section('page-title')
    العطاءات
@endsection
@section('content')
    <div class="container-fluid">

        <!-- 🔥 CARDS -->
          <div class="row mb-4">

        <!-- عدد الدفعات -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">عدد الدفعات</h6>
                    <h3 class="fw-bold text-dark">{{ $totalBatches }}</h3>
                </div>
            </div>
        </div>

        <!-- عدد المواد -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">عدد المواد</h6>
                    <h3 class="fw-bold text-primary">{{ $totalItems }}</h3>
                </div>
            </div>
        </div>

        <!-- 🔥 المخزون حسب الفلتر -->
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">المخزون حسب المادة</h6>
                    <h3 class="fw-bold text-success" id="stockCount">--</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- 🔥 FILTERS -->
    <div class="card mb-3 shadow-sm">
        <div class="card-body">

            <div class="row">

                <!-- المادة -->
                <div class="col-md-3">
                    <select id="filter_item" class="form-control">
                        <option value="">كل المواد</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- المتبرع -->
                <div class="col-md-3">
                    <select id="filter_doner" class="form-control">
                        <option value="">كل المتبرعين</option>
                        @foreach($doners as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- التاريخ -->
                <div class="col-md-3">
                    <input type="month" id="filter_month" class="form-control">
                </div>

                <!-- reset -->
                <div class="col-md-3">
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
                <div class="card-toolbar d-flex justify-content-end w-100"> <a href="{{ route('givings.create') }}"
                        class="btn btn-primary font-weight-bolder Popup " style="margin: 2px;" title="اضافة عطاء">
                        <span class="svg-icon svg-icon-md">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                    <path
                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                        fill="#000000" opacity="0.3"></path>
                                </g>
                            </svg>
                        </span>اضافة عطاء </a>
                </div>
                <table class="table table-bordered table-hover" id="givingsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>المادة</th>
                            <th>المتبرع</th>
                            <th>الأصلي</th>
                            <th>المتبقي</th>
                            <th>الحالة</th>
                            <th>التاريخ</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>

    </div>
@endsection

@section('script')
  <script>

    $(document).ready(function() {
        BindDataTable();
        loadStock();
    });

    var oTable;

    function BindDataTable() {

        oTable = $('#givingsTable').dataTable({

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

            scrollX: true,
            scrollY: '400px',

            responsive: true,

            dom: '<"top"i>rt<"bottom"flp><"clear">',

            columns: [
                { data: 'id', name: 'id' },
                { data: 'item_name', name: 'items.name' },
                { data: 'doner_name', name: 'doners.name' },
                { data: 'original_quantity', name: 'original_quantity' },
                { data: 'quantity', name: 'quantity' },
                { data: 'status', name: 'status', orderable:false, searchable:false },
                { data: 'Date', name: 'givings.created_at', orderable:false, searchable:false },
                { data: 'actions', name: 'actions', orderable:false, searchable:false }
            ],

            ajax: {
                method: 'POST',
                url: '/dashboard/givings/AjaxDT',
                data: function(d) {
                    d._token   = "{{ csrf_token() }}";
                    d.item_id  = $('#filter_item').val();
                    d.doner_id = $('#filter_doner').val();
                    d.month    = $('#filter_month').val();
                }
            }

        });

    }

    // 🔥 فلترة
    $('#filter_item, #filter_doner, #filter_month').change(function () {
        oTable.fnDraw();
        loadStock();
    });

    // 🔥 reset
    $('#resetFilters').click(function () {
        $('#filter_item').val('');
        $('#filter_doner').val('');
        $('#filter_month').val('');
        oTable.fnDraw();
        loadStock();
    });

    // 🔥 تحميل المخزون حسب المادة
    function loadStock() {

        $.get('/dashboard/givings/stock', {
            item_id: $('#filter_item').val()
        }, function(res) {

            if($('#filter_item').val()){
                $('#stockCount').text(res.total);
            }else{
                $('#stockCount').text('--');
            }

        });

    }

</script>
@endsection
