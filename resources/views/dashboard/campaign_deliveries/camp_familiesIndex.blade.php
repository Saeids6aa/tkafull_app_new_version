@extends('layouts.app')

@section('bar-title')
    تسليم الأسر
@endsection

@section('page-title')
    تسليم أسر المخيم
@endsection
@section('style')
    <style>
        table {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        #lastUpdate {
            font-size: 13px;
            background: #f1f3f5;
            padding: 3px 8px;
            border-radius: 6px;
        }

        h5,
        h6 {
            margin-bottom: 5px !important;
        }

        #btnResetFilter {
            display: none;
        }

        .export-pdf-btn {
            background: #1e293b;
            /* لون غامق */
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-weight: 500;
            border-radius: 6px;
            transition: 0.3s;
        }

        .export-pdf-btn i {
            margin-left: 6px;
        }

        .export-pdf-btn:hover {
            background: #0f172a;
            color: #fff;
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

        #btnFilterMembers {
            background: linear-gradient(45deg, #3699ff, #5e72e4);
            border: none;
        }

        .card-body {
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
    </style>
@endsection
@section('content')
    <div class="content d-flex flex-column flex-column-fluid">
        <div class="container-fluid px-3">

            <!-- 🔥 Header -->
            <div class="card mb-4 p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h3 class="mb-1">الحملة : {{ $campaign->title ?? '' }}</h3>
                        <span class="text-muted">
                            المخيم: {{ $camp->name ?? '' }}
                        </span>
                    </div>

                    <span class="badge badge-light-primary p-2">
                        إدارة تسليم الأسر
                    </span>

                </div>
            </div>

            <!-- 🔥 Stats -->
            <div class="row mb-4">

                <!-- 🔵 قيد التسليم -->
                <div class="col-md-4">
                    <div class="card text-center p-4 shadow-sm">
                        <i class="fa fa-truck text-primary mb-2"></i>
                        <h6>قيد التسليم</h6>
                        <h2 class="text-primary" id="stat-inprogress">{{ $inProgress ?? 0 }}</h2>
                    </div>
                </div>

                <!-- 🟢 تم التسليم -->
                <div class="col-md-4">
                    <div class="card text-center p-4 shadow-sm">
                        <i class="fa fa-check text-success mb-2"></i>
                        <h6>تم التسليم</h6>
                        <h2 class="text-success" id="stat-delivered">{{ $delivered ?? 0 }}</h2>
                    </div>
                </div>

                <!-- 🔴 فشل التسليم -->
                <div class="col-md-4">
                    <div class="card text-center p-4 shadow-sm">
                        <i class="fa fa-times text-danger mb-2"></i>
                        <h6>فشل التسليم</h6>
                        <h2 class="text-danger" id="stat-incomplete">{{ $incomplete ?? 0 }}</h2>
                    </div>
                </div>

            </div>

            <!-- 🔥 Table Card -->
            <div class="card card-custom gutter-b shadow-sm">

                <!-- ✅ Header مضبوط -->
                <div class="card-header d-flex justify-content-between align-items-center">

                    <h3 class="card-label mb-0">قائمة الأسر</h3>

                    <!-- 🔥 الأزرار -->
                    <div class="d-flex gap-2">
                        <a href="{{ route('campaign.pdf', [$campaign_id, $camp_id]) }}" class="btn export-pdf-btn">

                            <i class="fa fa-file-pdf"></i>
                            تصدير كشف التسليم
                        </a>
                        <button class="btn btn-light-success btn-sm" id="bulkDeliver">
                            <i class="fa fa-check"></i>
                            تسليم المحدد
                        </button>

                        <button class="btn btn-light-danger btn-sm" id="bulkFail">
                            <i class="fa fa-times"></i>
                            فشل التسليم
                        </button>

                    </div>

                </div>



                <div class="card-body">
                    <div class="row mb-4 align-items-end">

                        <div class="col-md-2">
                            <label class="form-label">من عدد أفراد الأسرة</label>
                            <input type="number" id="min_members" class="form-control" placeholder="مثلاً 3">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">إلى عدد أفراد الأسرة</label>
                            <input type="number" id="max_members" class="form-control" placeholder="مثلاً 7">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">بحث برقم الهوية</label>
                            <input type="text" id="filter_id_number" class="form-control" placeholder="ادخل رقم الهوية">
                        </div>

                        <!-- 🔥 الجديد: البحث بالاسم -->
                        <div class="col-md-3">
                            <label class="form-label">بحث باسم الأسرة</label>
                            <input type="text" id="filter_name" class="form-control" placeholder="ادخل اسم الأسرة">
                        </div>

                        <!-- 🔥 الأزرار جنب بعض -->
                        <div class="col-md-3 d-flex gap-2">

                            <button id="btnFilterMembers" class="btn btn-primary flex-fill">
                                <i class="fa fa-filter mr-1"></i>
                                فلترة
                            </button>

                            <button id="btnResetFilter" class="btn btn-light flex-fill">
                                <i class="fa fa-times mr-1"></i>
                                إلغاء
                            </button>

                        </div>

                    </div>

                    <table class="table table-row-bordered table-row-gray-100 align-middle text-center" id="tblFamilies">

                        <thead class="bg-dark text-white">
                            <tr>
                                <th style="width:40px;">
                                    <input type="checkbox" id="select_all">
                                </th>
                                <th>اسم الأسرة</th>
                                <th>رقم هوية رب الأسرة</th>
                                <th>عدد افراد العائلة</th>
                                <th>الحالة</th>
                                <th style="width:120px;">الإجراء</th>
                            </tr>
                        </thead>

                    </table>

                </div>

            </div>
            <div class="card mt-4 shadow-sm pt-4">
                {{-- <div class="card-header"> --}}
                <h5 class="mb-0 p-4">📋 سجل التسليم (نجاح / فشل)</h5>
                {{-- </div> --}}

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">تصفية بالحالة</label>

                        <select id="deliveryStatusFilter" class="form-control" style="width:200px;">
                            <option value="">كل الحالات</option>
                            <option value="completed">تم التسليم</option>
                            <option value="incomplete">فشل التسليم</option>
                        </select>

                    </div>
                    <div class="d-flex justify-content-end align-items-center mb-2">

                        <small class="text-muted">
                            🕒 آخر تحديث:
                            <span id="lastUpdate" class="fw-bold text-dark"></span>
                        </small>

                    </div>
                    <table class="table text-center" id="tblDeliveryLog">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>اسم الأسرة</th>
                                <th>رقم الهوية</th>
                                <th>الحالة</th>
                                <th>بواسطة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="failModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">سبب فشل التسليم</h5>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="fail_id">

                    <div class="form-group">
                        <label>سبب الفشل</label>
                        <textarea id="fail_description" class="form-control" rows="3"></textarea>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        إلغاء
                    </button> <button class="btn btn-danger" id="confirmFail">تأكيد الفشل</button>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="reassignModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">إعادة توزيع الطرد</h5>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">

                        <div class="col-md-6">
                            <input type="text" id="search_name" class="form-control"
                                placeholder="🔍 بحث باسم الأسرة">
                        </div>

                        <div class="col-md-6">
                            <input type="text" id="search_id_number" class="form-control"
                                placeholder="🔍 بحث برقم الهوية">
                        </div>

                    </div>
                    <table class="table table-bordered text-center" id="reassignTable">
                        <thead>
                            <tr>
                                <th></th>
                                <th>اسم الأسرة</th>
                                <th>رقم هوية الأسرة</th>
                            </tr>
                        </thead>
                    </table>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        إلغاء
                    </button> <button class="btn btn-primary" id="confirmReassign">
                        تأكيد إعادة التوزيع
                    </button>
                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
    <script>
        $(function() {

            BindDataTable();
            RefreshStats();
            BindDeliveryLog();

            checkFilters();

        });


        $(document).on('click', '#btnFilterMembers', function() {
            $('#tblFamilies').DataTable().ajax.reload();
            checkFilters(); //
        });

        function BindDataTable() {

            $("#tblFamilies").DataTable({
                serverSide: true,
                processing: true,
                destroy: true,

                ajax: {
                    type: "POST",
                    url: "/dashboard/family_distribution/AjaxDT",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.campaign_id = "{{ $campaign_id }}";
                        d.camp_id = "{{ $camp_id }}";
                        d.min_members = $('#min_members').val();
                        d.max_members = $('#max_members').val();
                        d.name = $('#filter_name').val();
                        d.id_number = $('#filter_id_number').val();
                        d.benefit_status = $('#benefit_status').val();
                    }
                },

                columns: [{
                        data: 'checkbox',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'family_name'
                    },
                    {
                        data: 'family_id_number'
                    },
                    {
                        data: 'family_member'
                    },
                    {
                        data: 'status_text'
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        }


        $(document).on('click', '#select_all', function() {
            $('.family_checkbox').prop('checked', this.checked);
        });


        $(document).off('click', '.deliver-btn').on('click', '.deliver-btn', function(e) {

            e.preventDefault();

            let id = $(this).data('id');

            Swal.fire({
                title: 'تأكيد العملية',
                text: 'هل تريد تسليم هذه الأسرة؟',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'نعم، تسليم',
                cancelButtonText: 'إلغاء'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.post("{{ route('campaign.families.deliver') }}", {
                        _token: "{{ csrf_token() }}",
                        ids: [id]
                    }, function(res) {

                        if (res.status == 1) {
                            $('#tblFamilies').DataTable().ajax.reload();
                            RefreshStats();
                            RefreshDeliveryLog();
                            toastr.success("تم التسليم بنجاح");
                        } else {
                            toastr.error(res.msg);
                        }

                    });

                }

            });

        });


        $(document).off('click', '#bulkDeliver').on('click', '#bulkDeliver', function() {

            let ids = [];

            $('.family_checkbox:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                toastr.warning('اختر أسر أولاً');
                return;
            }

            Swal.fire({
                title: 'تأكيد العملية',
                text: 'هل تريد تسليم الأسر المحددة؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'نعم',
                cancelButtonText: 'إلغاء'
            }).then((result) => {

                if (result.isConfirmed) {

                    $.post("{{ route('campaign.families.deliver') }}", {
                        _token: "{{ csrf_token() }}",
                        ids: ids
                    }, function(res) {

                        if (res.status == 1) {
                            $('#tblFamilies').DataTable().ajax.reload();
                            RefreshStats();
                            RefreshDeliveryLog();
                            toastr.success("تم التسليم الجماعي");
                        } else {
                            toastr.error(res.msg);
                        }

                    });

                }

            });

        });


        function RefreshStats() {

            $.get("{{ route('campaign.families.state') }}", {
                campaign_id: "{{ $campaign_id }}",
                camp_id: "{{ $camp_id }}"
            }, function(res) {

                $('#stat-inprogress').text(res.inProgress);
                $('#stat-delivered').text(res.delivered);
                $('#stat-incomplete').text(res.incomplete);

            });

        }

        var selectedFailIds = [];

        $(document).off('click', '.failBtn').on('click', '.failBtn', function() {

            selectedFailIds = [$(this).data('id')];
            $('#fail_description').val('');
            $('#failModal').modal('show');

        });

        $(document).off('click', '#bulkFail').on('click', '#bulkFail', function() {

            let ids = [];

            $('.family_checkbox:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                toastr.warning('اختر أسر أولاً');
                return;
            }

            selectedFailIds = ids;
            $('#fail_description').val('');
            $('#failModal').modal('show');

        });

        $(document).off('click', '#confirmFail').on('click', '#confirmFail', function() {
            let note = $('#fail_description').val().trim();

            if (!note) {
                toastr.warning('اكتب سبب الفشل');
                return;
            }

            let btn = $(this);
            btn.prop('disabled', true);

            $.post("{{ route('campaign.families.fail') }}", {
                _token: "{{ csrf_token() }}",
                ids: selectedFailIds,
                description: note
            }, function(res) {

                if (res.status == 1) {
                    $('#failModal').modal('hide');
                    $('#tblFamilies').DataTable().ajax.reload();
                    RefreshStats();
                    RefreshDeliveryLog();
                    toastr.success("تم تسجيل الفشل");
                    selectedFailIds = [];
                } else {
                    toastr.error(res.msg);
                }

            }).always(function() {
                btn.prop('disabled', false);
            });

        });


        $(document).on('click', '#btnResetFilter', function() {

            $('#min_members').val('');
            $('#max_members').val('');
            $('#filter_id_number').val('');
            $('#filter_name').val('');

            $('#tblFamilies').DataTable().ajax.reload();

            checkFilters();

        });

        function checkFilters() {

            let hasValue = false;

            let filters = [
                '#min_members',
                '#max_members',
                '#filter_id_number',
                '#filter_name'
            ];

            filters.forEach(function(selector) {
                let val = $(selector).val();
                if (val && val.toString().trim() !== '') {
                    hasValue = true;
                }
            });

            if (hasValue) {
                $('#btnResetFilter').fadeIn(150);
            } else {
                $('#btnResetFilter').fadeOut(150);
            }
        }


        $('#min_members, #max_members, #filter_id_number, #filter_name')
            .on('keyup change', function() {
                checkFilters();
            });


        function BindDeliveryLog() {

            $('#tblDeliveryLog').DataTable({
                processing: false,
                serverSide: true,
                destroy: true,
                deferRender: true,
                order: [
                    [4, 'desc']
                ],
                ajax: {
                    url: "{{ route('delivery.log.ajax') }}",
                    type: "POST",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.campaign_id = "{{ $campaign_id }}";
                        d.camp_id = "{{ $camp_id }}";
                        d.status = $('#deliveryStatusFilter').val();
                    }
                },
                drawCallback: function(settings) {

                    let data = settings.json.data;

                    if (data && data.length > 0) {

                        let lastDate = data[0].date;

                        $('#lastUpdate').text(lastDate);
                    }
                },
                columns: [{
                        data: 'name'
                    },
                    {
                        data: 'id_number'
                    },
                    {
                        data: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'admin_name'
                    },
                    {
                        data: 'date'
                    }
                ]
            });
        }

        function RefreshDeliveryLog() {
            if ($.fn.DataTable.isDataTable('#tblDeliveryLog')) {
                $('#tblDeliveryLog').DataTable().ajax.reload(null, false);
            }
        }

        $('#deliveryStatusFilter').on('change', function() {
            $('#tblDeliveryLog').DataTable().ajax.reload(null, false);
        });

        let selectedReassignId = null;

        $(document).off('click', '.reassign-btn').on('click', '.reassign-btn', function(e) {

            e.preventDefault();

            selectedReassignId = $(this).data('id');

            $('#reassignModal').modal('show');

            loadReassignTable(); // تحميل الجدول

        });

        function loadReassignTable() {

            $('#reassignTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,

                ajax: {
                    url: "{{ route('campaign.families.eligible') }}",
                    type: "POST",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.campaign_id = "{{ $campaign_id }}";
                        d.camp_id = "{{ $camp_id }}";
                        d.name = $('#search_name').val();
                        d.id_number = $('#search_id_number').val();
                    }
                },

                columns: [{
                        data: 'select',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'id_number'
                    }
                ]
            });
        }

        $(document).off('click', '#confirmReassign').on('click', '#confirmReassign', function() {

            let family_id = $('input[name="family_select"]:checked').val();

            if (!family_id) {
                toastr.warning('اختر أسرة أولاً');
                return;
            }

            $.post("{{ route('campaign.families.reassign') }}", {
                _token: "{{ csrf_token() }}",
                delivery_id: selectedReassignId,
                family_id: family_id
            }, function(res) {

                if (res.status == 1) {
                    $('#reassignModal').modal('hide');
                    $('#tblFamilies').DataTable().ajax.reload();
                    RefreshStats();
                    toastr.success(res.msg);
                } else {
                    toastr.error(res.msg);
                }

            });

        });

        $('#search_name, #search_id_number').on('keyup', function() {
            $('#reassignTable').DataTable().ajax.reload();
        });
        $('#benefit_status').on('change', function() {
            $('#families_table').DataTable().ajax.reload();
        });
    </script>
@endsection
