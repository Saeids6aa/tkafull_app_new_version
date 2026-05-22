@extends('layouts.app')

@section('bar-title')
    الأسر
@endsection
@section('page-title')
    الأسر
@endsection
@section('style')
    <style>
        #tblFamilies {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        #tblFamilies thead {
            background-color: #1e1e2d;
            color: #ffffff;
        }

        #tblFamilies thead th {
            font-weight: 600;
            font-size: 14px;
            border-bottom: 2px solid #444;
        }

        #tblFamilies tbody tr {
            transition: all 0.2s ease-in-out;
        }

        #tblFamilies tbody tr:hover {
            background-color: #f5f8ff;
            transform: scale(1.002);
        }

        #tblFamilies td {
            border-right: 1px solid #e4e6ef;
        }

        .filter-card {
            border-radius: 16px;
        }

        .filter-card .card-header {
            border-bottom: 1px solid #f1f1f1;
        }

        .form-select,
        .form-control {
            border-radius: 10px;
            height: 44px;
            border: 1px solid #e5e5e5;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #3f6ad8;
            box-shadow: 0 0 0 0.15rem rgba(63, 106, 216, .15);
        }

        .btn-primary {
            border-radius: 10px;
        }

        .btn-light-danger {
            border-radius: 10px;
        }
    </style>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="container-fluid px-1">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap py-3">
                    <div class="card-title">
                        <h3 class="card-label">الأسر
                            <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; إدارة</span>
                        </h3>
                    </div>

                    <div class="card-toolbar">
                        <a href="{{ route('families.create') }}" class="btn btn-primary font-weight-bolder"
                            title="إضافة أسرة">إضافة أسرة</a>
                        <a href="{{ route('families.import.index') }}" class="btn btn-light-success">
                            <i class="la la-file-excel"></i>
                            استيراد من Excel
                        </a>

                    </div>

                </div>



                <div class="card-body">
                    <div class="card filter-card shadow-sm border-0 mb-4">

                        <div class="card-header bg-white d-flex justify-content-between align-items-center">

                            <h5 class="mb-0 fw-bold text-primary">
                                <i class="la la-filter me-1"></i>
                                            نظام الفلترة للأسر
                            </h5>

                            <button class="btn btn-sm btn-light-primary" data-bs-toggle="collapse"
                                data-bs-target="#filtersCollapse">
                                <i class="la la-angle-down"></i>
                            </button>

                        </div>

                        <div id="filtersCollapse" class="collapse">
                            <div class="card-body">

                                <div class="row g-3">

                                    {{-- الحالة --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">الحالة</label>
                                        <select id="status" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="approved">معتمد</option>
                                            <option value="pending">قيد المعالجة</option>
                                            <option value="rejected">مرفوض</option>
                                        </select>
                                    </div>

                                    {{-- المخيم --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">المخيم</label>
                                        <select id="camp_id" class="form-select">
                                            <option value="">الكل</option>
                                            @foreach (\App\Models\Camp::orderBy('name')->get() as $camp)
                                                <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- نوع السكن --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">نوع السكن</label>
                                        <select id="housing_type" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="tent">خيمة</option>
                                            <option value="apartment">شقة</option>
                                            <option value="barracks">بركس</option>
                                            <option value="farm_room">غرفة زراعية</option>
                                        </select>
                                    </div>

                                    {{-- الحالة الإنسانية --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">الحالة الإنسانية</label>
                                        <select id="humanitarian_status" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="displaced">نازحة</option>
                                            <option value="partially_damaged">متضررة جزئياً</option>
                                            <option value="fully_damaged">متضررة كلياً</option>
                                            <option value="martyrs_family">أسرة شهداء</option>
                                            <option value="lost_breadwinner">فقدان معيل</option>
                                        </select>
                                    </div>

                                    {{-- درجة الاحتياج --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">درجة الاحتياج</label>
                                        <select id="need_level" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="high">عالية</option>
                                            <option value="medium">متوسطة</option>
                                            <option value="low">منخفضة</option>
                                        </select>
                                    </div>

                                    {{-- الدخل --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">الدخل</label>
                                        <select id="has_income" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="1">لديه دخل</option>
                                            <option value="0">لا يوجد دخل</option>
                                        </select>
                                    </div>

                                    {{-- احتياج خاص --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">احتياج خاص</label>
                                        <select id="special_need_type" class="form-select">
                                            <option value="">الكل</option>
                                            <option value="disability">إعاقة</option>
                                            <option value="chronic_disease">مرض مزمن</option>
                                            <option value="elderly">كبير سن</option>
                                            <option value="infant">رضيع</option>
                                        </select>
                                    </div>

                                    {{-- رقم الهوية --}}
                                    <div class="col-md-3">
                                        <label class="form-label fw-bold">رقم الهوية</label>
                                        <input type="text" id="id_number" class="form-control"
                                            placeholder="بحث برقم الهوية">
                                    </div>

                                </div>

                                <div class="d-flex justify-content-end mt-4 gap-2">
                                    {{-- <button id="apply_filter" class="btn btn-primary px-4">
                                        <i class="la la-search"></i> تطبيق
                                    </button> --}}

                                    <button id="reset_filter" class="btn btn-light-danger px-4" style="display:none">
                                        <i class="la la-times"></i> مسح الكل
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>



                    <table class="table table-bordered table-hover table-striped align-middle text-center shadow-sm"
                        id="tblFamilies">
                        <thead class="bg-dark text-center">
                            <tr class="fw-bold text-muted" style="color:#fff!important">
                                <th>#</th>
                                <th>الاسم</th>
                                <th>المخيم</th>
                                <th>عدد الأفراد</th>
                                <th>رقم الهوية </th>
                                <th>نوع السكن</th>
                                <th> الحالة الإنسانية </th>
                                <th> الدخل </th>
                                <th>الحالة </th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('backend/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        var oTable;

        $(document).ready(function() {
            BindDataTable();
            bindFilters();
        });

        function BindDataTable() {

            oTable = $('#tblFamilies').dataTable({

                lengthMenu: [10, 25, 50],
                pageLength: 10,
                processing: true,
                serverSide: true,
                bDestroy: true,
                searching: false,
                ordering: false,
                responsive: true,

                ajax: {
                    url: "/dashboard/families/AjaxDT",
                    type: "POST",
                    contentType: "application/json",
                    data: function(d) {

                        d._token = "{{ csrf_token() }}";
                        d.status = $('#status').val();
                        d.camp_id = $('#camp_id').val();
                        d.id_number = $('#id_number').val();
                        d.housing_type = $('#housing_type').val();
                        d.humanitarian_status = $('#humanitarian_status').val();
                        d.need_level = $('#need_level').val();
                        d.has_income = $('#has_income').val();
                        d.special_need_type = $('#special_need_type').val();

                        return JSON.stringify(d);
                    }
                },

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'camp_name',
                        name: 'camp.name'
                    },
                    {
                        data: 'family_member',
                        name: 'family_member'
                    },
                    {
                        data: 'id_number',
                        name: 'id_number'
                    },
                    {
                        data: 'housing_type',
                        name: 'housing_type'
                    },
                    {
                        data: 'humanitarian_status',
                        name: 'humanitarian_status'
                    },
                    {
                        data: 'has_income',
                        name: 'has_income'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        }

        function bindFilters() {

            // جميع الفلاتر dropdown
            $('#status, #camp_id, #housing_type, #humanitarian_status, #need_level, #has_income, #special_need_type')
                .on('change', function() {

                    BindDataTable();
                    $('#reset_filter').show();
                });

            // الفلاتر النصية
            let typingTimer;
            const delay = 700;

            $('#id_number, #family_member').on('keyup', function() {

                clearTimeout(typingTimer);

                typingTimer = setTimeout(function() {

                    BindDataTable();
                    $('#reset_filter').show();

                }, delay);
            });

            // زر إعادة التعيين
            $('#reset_filter').on('click', function(e) {

                e.preventDefault();

                $('#filtersCollapse')
                    .find('select, input')
                    .val('');

                $(this).hide();

                BindDataTable();
            });

        }
    </script>
@endsection
