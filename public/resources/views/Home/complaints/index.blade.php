@extends('layouts.app')

@section('bar-title') الشكاوى @endsection
@section('page-title') الشكاوى @endsection

@section('content')
  <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-fluid px-1">
      <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
          <div class="card-title">
            <h3 class="card-label">الشكاوى
              <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; إدارة</span>
            </h3>
          </div>
          <div class="card-toolbar">

          </div>
        </div>

        <div class="card-body">
          <div class="row mt-8">
            <div class="col-12">
              <form method="get" id="search-form" class="row gx-2 gy-2 align-items-end DTForm">

                <div class="col-auto">
                  <label for="month" class="text-muted fs-7 fw-bold mb-1">تاريخ الشكوى</label>
                  <input type="month" name="month" id="month" class="form-control" style="max-width:150px;">
                </div>
                <!-- فلتر الحالة -->
                <div class="col-auto">
                  <label for="review_status" class="text-muted fs-7 fw-bold mb-2">الحالة</label>
                  <select name="review_status" id="review_status" class="form-control w-auto">
                    <option value="">فلتر بالحالة</option>
                    <option value="UnderReview">قيد المراجعة</option>
                    <option value="Reviewed">تم المراجعة </option>
                  </select>
                </div>


                <!-- الأزرار -->
                <div class="col-auto d-flex align-items-end">
                  <button type="submit" id="filter" class="btn btn-sm btn-success me-2">فلتر</button>
                  <button type="submit" id="reset_filter" class="btn btn-sm btn-info" style="display:none;">تحديث</button>
                </div>

              </form>
            </div>
          </div>
          <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
            id="tblComplaints">
            <thead class="bg-dark text-center">
              <tr class="fw-bold text-muted" style="color:#fff!important">
                <th>#</th>
                <th>الاسم</th>
                <th>الهاتف</th>
                <th>العنوان</th>
                <th>الصورة</th>
                <th>تاريخ الارسال</th>
                <th> الحالة</th>
                <th> الاجراءات</th>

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
    $(document).ready(function () {
      BindDataTable();

    });

    var oTable;


    function BindDataTable() {
      oTable = $('#tblComplaints').dataTable({
        lengthMenu: [10, 25, 50],
        pageLength: 10,
        "paging": true,
        "searching": false,
        "ordering": false,
        "info": true,
        "responsive": true,
        serverSide: true,
        "bDestroy": true,
        "bSort": true,
        "iDisplayLength": 10,
        "sPaginationType": "full_numbers",
        "bStateSave": true,
        "dom": '<"top"i>rt<"bottom"flp><"clear">',
        columns: [
          { data: 'id', name: 'id' },
          { data: 'person_name', name: 'person_name' },
          { data: 'phone', name: 'phone' },
          { data: 'title', name: 'title' },
          { data: 'image', name: 'image', orderable: false, searchable: false },
          { data: 'Date', name: 'created_at' },
          { data: 'review_status', name: 'review_status' },
          { data: 'actions', name: 'actions' },
        ], ajax: {
          method: 'POST',
          contentType: "application/json",
          url: '/dashboard/complaints/AjaxDT',
          data: function (d) {
            d._token = "{{ csrf_token() }}";
            d.review_status = $('#review_status').val() || '';
            d.month = $('#month').val() || '';
            return JSON.stringify(d);
          },
        }

      });

              //filter by review_status
        $('#review_status').on('change', function () {
            var review_status = $("#review_status").val();
            if (review_status != null && review_status != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function () {
                    $('#review_status').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });

                      //filter by month
        $('#month').on('change', function () {
            var month = $("#month").val();
            if (month != null && month != '') {
                BindDataTable();
                $("#reset_filter").css('display', 'block');
                $("#reset_filter").on('click', function () {
                    $('#month').val(null).trigger('change');
                    $("#reset_filter").css('display', 'none');
                });
            }
        });
      }
  </script>

@endsection