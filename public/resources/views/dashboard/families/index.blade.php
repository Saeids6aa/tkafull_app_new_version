@extends('layouts.app')

@section('bar-title')
    الأسر
@endsection
@section('page-title')
    الأسر
@endsection

@section('content')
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
                        <a href="{{ route('families.create') }}" class="btn btn-primary font-weight-bolder Popup"
                            title="إضافة أسرة">
                            <span class="svg-icon svg-icon-md"></span>إضافة أسرة
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mt-4">
                        <div class="col-12">
                            <form method="get" id="search-form" class="row g-3 align-items-end">

                                <div class="col-auto">
                                    <label for="status" class="form-label fw-bold text-muted">الحالة</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">فلتر بالحالة</option>
                                        <option value="approved">معتمد</option>
                                        <option value="pending">قيد المعالجة</option>
                                        <option value="rejected">مرفوض</option>
                                    </select>
                                </div>

                                <div class="col-auto">
                                    <label for="camp_id" class="form-label fw-bold text-muted">المخيم</label>
                                    @php $camps = App\Models\Camp::all(); @endphp
                                    <select name="camp_id" id="camp_id" class="form-control">
                                        <option value="">فلتر بالمخيم</option>
                                        @foreach ($camps as $camp)
                                            <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-auto">
                                    <label for="family_member" class="form-label fw-bold text-muted">عدد الأفراد</label>
                                    <input class="form-control" id="family_member" name="family_member" type="text"
                                        placeholder="عدد أفراد الأسرة">
                                </div>

                                <div class="col-auto">
                                    <label for="id_number" class="form-label fw-bold text-muted">رقم الهوية</label>
                                    <input class="form-control" id="id_number" name="id_number" type="text"
                                        placeholder="رقم الهوية">
                                </div>

                                <div class="col-12 col-md-1 d-flex gap-2">
                                    <button type="submit" id="filter" class="btn btn-success flex-fill">
                                        فلتر
                                    </button>
                                    <button type="submit" id="reset_filter" style="display:none;"
                                        class="btn btn-info flex-fill">
                                        تحديث
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
                        id="tblFamilies">
                        <thead class="bg-dark text-center">
                            <tr class="fw-bold text-muted" style="color:#fff!important">
                                <th>#</th>
                                <th>الاسم</th>
                                <th>المخيم</th>
                                <th>عدد الأفراد</th>
                                <th>رقم الهوية </th>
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
        $(function() {
            BindDataTable();
        });
        var oTable;

        function BindDataTable() {
            oTable = $("#tblFamilies").dataTable({
                lengthMenu: [10, 25, 50],
                pageLength: 10,
                "paging": true,
                "searching": false,
                "ordering": false,
                "info": true,
                serverSide: true,
                "bDestroy": true,
                "bSort": true,
                "iDisplayLength": 10,
                "sPaginationType": "full_numbers",
                "bStateSave": true,
                "dom": '<"top"i>rt<"bottom"flp><"clear">',
                responsive: true,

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
                        name: 'camp.name',
                        orderable: false,
                        searchable: true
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
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                ],

                ajax: {
                    type: "post",
                    contentType: "application/json",
                    url: "/dashboard/families/AjaxDT",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.id_number = $('#id_number').val();
                        d.family_member = $('#family_member').val();
                        d.status = $('#status').val();
                        d.camp_id = $('#camp_id').val();

                        return JSON.stringify(d);
                    },
                },


            });
        }

        //filter by status
        $('#status').on('change', function() {
            var status = $("#status").val();
            if (status != null && status != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function() {
                    $('#status').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });



        $('#camp_id').on('change', function() {
            var camp_id = $("#camp_id").val();
            if (camp_id != null && camp_id != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function() {
                    $('#camp_id').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });
        $('#family_member').on('change', function() {
            var family_member = $("#family_member").val();
            if (family_member != null && family_member != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function() {
                    $('#family_member').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });
        $('#id_number').on('change', function() {
            var id_number = $("#id_number").val();
            if (id_number != null && id_number != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function() {
                    $('#id_number').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });

    </script>


    <script>
        $(document).ready(function() {
            let typingTimer; // مؤقت
            const doneTypingInterval = 1000; // 1000ms = 1 ثانية

            $('#id_number').on('keyup', function() {
                clearTimeout(typingTimer); // كل ضغطة كيبورد تلغي المؤقت القديم
                typingTimer = setTimeout(doneTyping, doneTypingInterval);
            });

            function doneTyping() {
                var id_number = $("#id_number").val();
                if (id_number !== null && id_number !== '') {
                    BindDataTable();
                    $("#reset_filter").css('display', 'block');
                    $("#reset_filter").off('click').on('click', function() {
                        $('#id_number').val('');
                        $("#reset_filter").css('display', 'none');
                        BindDataTable();
                    });
                }
            }

            $('#family_member').on('keyup', function() {
                clearTimeout(typingTimer); // كل ضغطة كيبورد تلغي المؤقت القديم
                typingTimer = setTimeout(doneTyping, doneTypingInterval);
            });

            function doneTyping() {
                var family_member = $("#family_member").val();
                if (family_member !== null && family_member !== '') {
                    BindDataTable();
                    $("#reset_filter").css('display', 'block');
                    $("#reset_filter").off('click').on('click', function() {
                        $('#family_member').val('');
                        $("#reset_filter").css('display', 'none');
                        BindDataTable();
                    });
                }
            }



        });
    </script>
@endsection
