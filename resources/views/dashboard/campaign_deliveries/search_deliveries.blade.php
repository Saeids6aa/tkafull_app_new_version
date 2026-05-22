@extends('layouts.app')

@section('content')
    <div class="container">

        <!-- 🔍 فلاتر -->
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" id="search_input" class="form-control" placeholder="بحث (اسم / هوية)">
            </div>

            <div class="col-md-2">
                <select id="status" class="form-control">
                    <option value="">الكل</option>
                    <option value="completed">تم التسليم</option>
                    <option value="incomplete">فشل</option>
                    <option value="inProgress">قيد الانتظار</option>
                </select>
            </div>

            <div class="col-md-2">
                <select id="camp_id" class="form-control">
                    <option value="">كل المخيمات</option>
                    @foreach (App\Models\Camp::all() as $camp)
                        <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <input type="month" id="startDate" class="form-control">
            </div>

            <div class="col-md-2">
                <button id="search_btn" class="btn btn-primary w-100">بحث</button>
            </div>
        </div>

        <!-- 🔥 زر جماعي -->
        <button class="btn btn-success mb-2" id="bulkDeliver">
            <i class="fa fa-check"></i> تسليم المحدد
        </button>

        <!-- 🔥 الجدول -->
        <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center" id="tblAjax">
            <thead>
                <tr>
                    <th></th>
                    <th>اسم</th>
                    <th>رقم الهوية</th>
                    <th>الحملة</th>
                    <th>المخيم</th>
                    <th>الهاتف</th>
                    <th>الحالة</th>
                    <th>تاريخ الاستفادة </th>
                    <th>إجراء</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

    </div>
@endsection

@section('script')
    <script>
        var table;

        // ================== INIT ==================
        $(function() {

            initTable();

            $('#search_btn').click(function(e) {
                e.preventDefault();
                table.ajax.reload();
            });

            $('#search_input').keyup(function() {
                clearTimeout(window.timer);
                window.timer = setTimeout(() => table.ajax.reload(), 400);
            });

        });

        // ================== TABLE ==================
        function initTable() {

            table = $('#tblAjax').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,

                ajax: {
                    url: '/dashboard/campaign_deliveries/Search-AjaxDT',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    data: function(d) {
                        d.id_number = $('#search_input').val();
                        d.status = $('#status').val();
                        d.camp_id = $('#camp_id').val();
                        d.startDate = $('#startDate').val();
                    }
                },

                columns: [{
                        data: 'delivery_id',
                        render: function(data) {
                            return `<input type="checkbox" class="row-check" value="${data}">`;
                        }
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'id_number'
                    },
                    {
                        data: 'campaign_title'
                    },
                    {
                        data: 'campName'
                    },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'delivery_status'
                    }, {
                        data: 'delivered_at'
                    },
                    {
                        data: 'actions'
                    }
                ]
            });
        }

        // ================== SINGLE ==================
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

                    $.post('/dashboard/family_distribution/deliver', {
                        _token: "{{ csrf_token() }}",
                        ids: [id]
                    }, function(res) {

                        if (res.status == 1) {

                            table.ajax.reload();
                            toastr.success(res.msg);

                        } else {
                            toastr.error(res.msg);
                        }

                    });

                }

            });

        });

        // ================== BULK ==================
        $('#bulkDeliver').click(function() {

            let ids = [];

            $('.row-check:checked').each(function() {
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

                    $.post('/dashboard/family_distribution/deliver', {
                        _token: "{{ csrf_token() }}",
                        ids: ids
                    }, function(res) {

                        if (res.status == 1) {

                            table.ajax.reload();
                            toastr.success(res.msg);

                        } else {
                            toastr.error(res.msg);
                        }

                    });

                }

            });

        });
    </script>
@endsection
