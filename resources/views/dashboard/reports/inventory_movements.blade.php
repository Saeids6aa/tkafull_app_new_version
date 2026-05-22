    @extends('layouts.app')

    @section('bar-title')
        تقارير المخزون
    @endsection
    @section('page-title')
        تقارير المخزون
    @endsection

    @section('content')
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold pt-4 d-flex justify-content-between align-items-center">

                <!-- 🔹 العنوان -->
                <span>تقرير حركة المخزون</span>

                <!-- 🔹 الأزرار -->
                <div class="d-flex gap-2">

                    <a href="#" id="exportPdf" class="btn btn-outline-success btn-sm">
                        <i class="fa fa-file-pdf"></i> تصدير PDF

                    </a>
                    {{-- <a href="{{ route('reports.inventory.pdf') }}" id="exportPdf" class="btn btn-outline-success btn-sm">
                    </a> --}}

                    <button class="btn btn-light-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#advancedFilters">
                        🔍 فلترة متقدمة
                    </button>

                </div>

            </div>

            <div class="card-body">

                <div class="row mb-4">

                    <div class="col-md-3">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <div class="text-muted">إجمالي الإدخال</div>
                                <h4 class="text-success">{{ $stats->total_in ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <div class="text-muted">إجمالي السحب</div>
                                <h4 class="text-danger">{{ $stats->total_out ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <div class="text-muted">الصافي</div>
                                <h4 class="text-primary">{{ $stats->net ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card shadow-sm text-center">
                            <div class="card-body">
                                <div class="text-muted">عدد العمليات</div>
                                <h4>{{ $stats->total_operations ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- 🔥 Top Filters -->
                <div class="row mb-4">

                    <div class="col-md-3 ">
                        <label class="mb-2">المادة</label>
                        <select id="filter_item" class="form-control ">
                            <option value="">الكل</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="mb-2">النوع</label>
                        <select id="filter_type" class="form-control">
                            <option value="">الكل</option>
                            <option value="IN">إدخال</option>
                            <option value="OUT">سحب</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="mb-2">من تاريخ</label>
                        <input type="date" id="filter_from" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label class="mb-2">إلى تاريخ</label>
                        <input type="date" id="filter_to" class="form-control">
                    </div>

                    <div class="col-md-4 pt-4">
                        <label class="mb-2">الحملة</label>
                        <select id="filter_campaign" class="form-control ">
                            <option value="">الكل</option>
                            @foreach ($campaigns as $c)
                                <option value="{{ $c->id }}">{{ $c->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- 🔥 Advanced Filters -->
                <div class="collapse mb-4" id="advancedFilters">

                    <div class="card card-body bg-light">

                        <div class="row">

                            <div class="col-md-4">
                                <label class="mb-2">نوع السحب</label>
                                <select id="filter_reference" class="form-control">
                                    <option value="">الكل</option>
                                    <option value="campaign">حملة</option>
                                    <option value="manual">يدوي</option>
                                    <option value="camp_delivery">تسليم مخيم</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="mb-2">المستخدم</label>
                                <select id="filter_admin" class="form-control">
                                    <option value="">الكل</option>
                                    @foreach ($admins as $a)
                                        <option value="{{ $a->id }}">{{ $a->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- 🔥 Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center" id="tblMovements">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>المادة</th>
                                <th>النوع</th>
                                <th>نوع السحب</th>
                                <th>مصدر العملية</th>
                                <th>الكمية</th>
                                <th>المستخدم</th>
                                <th>التاريخ</th>
                                <th>الممول</th>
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

            });

            function BindTable() {

                $("#tblMovements").dataTable({
                    lengthMenu: [10, 25, 50],
                    pageLength: 10,
                    serverSide: true,
                    processing: true,
                    searching: false,
                    ordering: false,
                    bDestroy: true,
                    responsive: true,
                    deferRender: true,

                    columns: [

                        {
                            data: null,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },

                        {
                            data: 'item_name',
                            name: 'item_name'
                        },
                        {
                            data: 'type_badge',
                            name: 'type_badge'
                        },
                        {
                            data: 'reference_badge',
                            name: 'reference_badge'
                        },
                        {
                            data: 'reference_name',
                            name: 'reference_name'
                        },
                        {
                            data: 'quantity',
                            name: 'quantity'
                        },
                        {
                            data: 'admin_name',
                            name: 'admin_name'
                        },
                        {
                            data: 'date',
                            name: 'date'
                        },
                        {
                            data: 'source_name',
                            name: 'source_name'
                        },

                    ],

                    ajax: {
                        type: "POST",
                        url: "{{ route('reports.inventory.movements.ajax') }}",
                        data: function(d) {

                            d._token = "{{ csrf_token() }}";

                            // 🔥 filters
                            d.item_id = $('#filter_item').val();
                            d.type = $('#filter_type').val();
                            d.from = $('#filter_from').val();
                            d.to = $('#filter_to').val();
                            d.reference_type = $('#filter_reference').val();
                            d.admin_id = $('#filter_admin').val();
                            d.campaign_id = $('#filter_campaign').val(); // 🔥 الجديد
                        }
                    }

                });
            }


            // 🔥 reload on filter change
            $(document).on('change',
                '#filter_item, #filter_type, #filter_from, #filter_to, #filter_reference, #filter_admin,#filter_campaign',
                function() {
                    $('#tblMovements').DataTable().ajax.reload();
                });


            $('#exportPdf').click(function(e) {
                e.preventDefault();

                console.log("clicked");

                let params = {};

                let item = $('#filter_item').val();
                let type = $('#filter_type').val();
                let reference = $('#filter_reference').val();
                let admin = $('#filter_admin').val();
                let from = $('#filter_from').val();
                let to = $('#filter_to').val();

                if (item) {
                    params.item_id = item;
                }

                if (type) {
                    params.type = type;
                }

                if (reference) {
                    params.reference_type = reference;
                }

                if (admin) {
                    params.admin_id = admin;
                }

                if (from) {
                    params.from = from;
                }

                if (to) {
                    params.to = to;
                }

                let query = $.param(params);

                console.log("query:", query);

                window.open('/dashboard/reports/inventory-movements/pdf?' + query, '_blank');
            });
        </script>
    @endsection
