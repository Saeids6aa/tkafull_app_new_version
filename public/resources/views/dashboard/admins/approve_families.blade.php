@extends('layouts.app')

@section('bar-title')
    آعتماد العائلة
@endsection

@section('page-title')
    آعتماد العائلة
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-fluid px-1">
        <div class="card card-custom gutter-b">

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">

                            {{-- الفلاتر --}}
                            <div class="row mt-4 ">
                                <div class="col-12 col-md-10">
                                    <form method="get" id="search-form" class="row g-2 align-items-center">
                                        @php $camps = App\Models\Camp::all(); @endphp

                                        <div class="col-6 col-md-2">
                                            <select name="camp_id" id="camp_id" class="form-control">
                                                <option value="">فلتر بالمخيم</option>
                                                @foreach ($camps as $camp)
                                                    <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <input class="form-control" id="family_member" name="family_member"
                                                type="text" placeholder="عدد أفراد الأسرة">
                                        </div>

                                        <div class="col-6 col-md-2">
                                            <input class="form-control" id="id_number" name="id_number"
                                                type="text" placeholder="رقم الهوية">
                                        </div>

                                        <div class="col-12 col-md-1 d-flex gap-2">
                                            <button type="submit" id="filter" class="btn btn-success flex-fill">
                                                فلتر
                                            </button>
                                            <button type="submit" id="reset_filter"
                                                class="btn btn-info btn-sm flex-fill d-none">
                                                تحديث
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            {{-- الجدول --}}
                            <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
                                id="tblAjax">
                                <thead class="bg-dark text-center">
                                    <tr class="fw-bold text-muted" style="color:#fff!important">
                                        <th>#</th>
                                        <th>الاسم</th>
                                        <th>عدد الأفراد</th>
                                        <th>الهاتف</th>
                                        <th>رقم الهوية</th>
                                        <th>العنوان</th>
                                        <th>المخيم</th>
                                        <th>إعتماد الأسرة</th>
                                        <th>رفض الأسرة</th>
                                    </tr>
                                </thead>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function() {
    BindDataTable();
    bindRowActions();
    bindFilterEvents();
    toggleResetBtn();
});

var oTable;

function BindDataTable() {
    if ($.fn.DataTable.isDataTable('#tblAjax')) {
        $('#tblAjax').DataTable().ajax.reload(null, true);
        return;
    }

    oTable = $('#tblAjax').DataTable({
        lengthMenu: [10, 25, 50],
        pageLength: 10,
        paging: true,
        searching: false,
        ordering: false,
        info: true,
        responsive: true,

        serverSide: true,
        bDestroy: true,
        iDisplayLength: 10,
        sPaginationType: "full_numbers",
        bStateSave: true,
        dom: '<"top"i>rt<"bottom"flp><"clear">',

        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'family_member', name: 'family_member' },
            { data: 'phone', name: 'phone' },
            { data: 'id_number', name: 'id_number' },
            { data: 'address', name: 'address' },
            { data: 'camp_name', name: 'camp.name', orderable: false, searchable: true },
            { data: 'change_status', name: 'change_status', orderable: false, searchable: false },
            { data: 'change_status_to_rejected', name: 'change_status_to_rejected', orderable: false, searchable: false }
        ],

        ajax: {
            method: 'POST',
            contentType: "application/json",
            url: '/dashboard/admins/approve-families/AjaxDT',
            headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
            data: function(d) {
                d._token = "{{ csrf_token() }}";
                d.id_number = $('#id_number').val() || '';
                d.family_member = $('#family_member').val() || '';
                d.camp_id = $('#camp_id').val() || '';
                return JSON.stringify(d);
            },
        }
    });
}

// ===== أزرار اعتماد/رفض =====
function bindRowActions() {
    $(document)
        .off('click', '.active-btn')
        .on('click', '.active-btn', function() {
            var id = $(this).data('id');
            Swal.fire({
                icon: 'warning',
                title: 'تأكيد الاعتماد',
                text: 'هل تريد اعتماد هذه الأسرة؟',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonText: 'إلغاء',
                cancelButtonColor: '#d33',
                confirmButtonText: 'اعتمد'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/dashboard/admins/activate-family/' + id,
                        method: 'GET',
                        success: function(response) {
                            ShowMessage(response.msg, "success", "تكافل");
                            $('#tblAjax').DataTable().ajax.reload(null, true);
                        }
                    });
                }
            });
        });

    $(document)
        .off('click', '.reject-btn')
        .on('click', '.reject-btn', function() {
            var id = $(this).data('id');
            Swal.fire({
                icon: 'warning',
                title: 'تأكيد الرفض',
                text: 'هل تريد رفض هذه الأسرة؟',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonText: 'إلغاء',
                cancelButtonColor: '#d33',
                confirmButtonText: 'رفض'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/dashboard/admins/reject-family/' + id,
                        method: 'GET',
                        success: function(response) {
                            ShowMessage(response.msg, "success", "تكافل");
                            $('#tblAjax').DataTable().ajax.reload(null, true);
                        }
                    });
                }
            });
        });
}

// ===== Helpers =====
function reloadTable() {
    if ($.fn.DataTable.isDataTable('#tblAjax')) {
        $('#tblAjax').DataTable().ajax.reload(null, true);
    } else {
        BindDataTable();
    }
}

function hasAnyFilter() {
    return !!($('#camp_id').val() || $('#family_member').val() || $('#id_number').val());
}

function toggleResetBtn() {
    $('#reset_filter').toggleClass('d-none', !hasAnyFilter());
}

function bindFilterEvents() {
    $('#camp_id, #family_member, #id_number').off().on('change input', function() {
        toggleResetBtn();
        reloadTable();
    });

    $('#reset_filter').off().on('click', function(e) {
        e.preventDefault();
        $('#camp_id').val('').trigger('change');
        $('#family_member').val('');
        $('#id_number').val('');
        toggleResetBtn();
        reloadTable();
    });
}
</script>
@endsection
