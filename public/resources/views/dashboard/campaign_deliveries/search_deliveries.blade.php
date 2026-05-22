@extends('layouts.app')

@section('bar-title') بحث التسليمات @endsection
@section('page-title') بحث التسليمات @endsection

@section('style')
    <style>
        /* نزّل أول كارد تحت الهيدر */
        .card.card-custom {
            margin-top: 550px !important;
            /* جرّب 20 أو 25 حسب ما تحب */
        }

        .card-body {
            margin-top: 50px !important;

        }
    </style>
@endsection


@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">



        <div class="card-body">
<div class="row mt-4">
  <div class="col-12">
    <form method="get" id="search-form" class="row gx-2 gy-2 align-items-end DTForm">

      <!-- فلتر التاريخ -->
      <div class="col-auto">
        <div class="form-group">
          <label for="startDate" class="text-muted fs-3 fw-bold mb-1">تاريخ التسليم</label>
          <div class="input-group" style="width: 300px;">
            <span class="input-group-text">من</span>
            <input type="month" class="form-control" name="startDate" id="startDate">
            <span class="input-group-text">إلى</span>
            <input type="month" class="form-control" name="endDate" id="endDate">
          </div>
        </div>
      </div>



      <!-- عدد افراد الاسرة -->
      <div class="col-auto">
        <label for="family_member" class="text-muted fs-7 fw-bold mb-2">عدد أفراد الأسرة</label>
        <input class="form-control w-auto" id="family_member" name="family_member" type="text" placeholder="عدد افراد الاسرة">
      </div>

      <!-- رقم الهوية -->
      <div class="col-auto">
        <label for="id_number" class="text-muted fs-7 fw-bold mb-2">رقم الهوية</label>
        <input class="form-control w-auto" id="id_number" name="id_number" type="text" placeholder="ادخال رقم الهوية">
      </div>

         <!-- فلتر الحالة -->
      <div class="col-auto">
        <label for="status" class="text-muted fs-7 fw-bold mb-2">الحالة</label>
        <select name="status" id="status" class="form-control w-auto">
          <option value="">فلتر بالحالة</option>
          <option value="completed">تم التسليم</option>
          <option value="incomplete">فشل التسليم</option>
          <option value="inProgress">قيد المعالجة</option>
        </select>
      </div>

      <!-- فلتر المخيم -->
      <div class="col-auto">
        <label for="camp_id" class="text-muted fs-7 fw-bold mb-2">المخيم</label>
        @php $camps = App\Models\Camp::all(); @endphp
        <select name="camp_id" id="camp_id" class="form-control w-auto">
          <option value="">فلتر بالمخيم</option>
          @foreach ($camps as $camp)
            <option value="{{ $camp->id }}">{{ $camp->name }}</option>
          @endforeach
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

            <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center" id="tblAjax">
                <thead class="bg-dark text-center">
                    <tr class="fw-bold text-muted" style="color:#fff !important">
                        <th>#</th>

                        <th>اسم العائلة</th>
                        <th>اسم الحملة</th>
                        <th> المخيم</th>
                        <th>الهاتف</th>
                        <th>عدد الافراد</th>
                        <th>حالة التسليم </th>
                        <th>تاريخ التسليم </th>
                        <th>رقم الهوية</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

@endsection

@section('script')
<script>
  $(function () {
    BindDataTable();
    bindFilterEvents();
    toggleResetBtn();
  });

  function BindDataTable() {
    $('#tblAjax').DataTable({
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
        { data: 'id',              name: 'id' },
        { data: 'name',            name: 'name' },
        { data: 'campaign_title',  name: 'campaign_title' },
        { data: 'campName',        name: 'campName' },
        { data: 'phone',           name: 'phone' },
        { data: 'family_member',   name: 'family_member' },
        { data: 'delivery_status', name: 'delivery_status' },
        { data: 'Date',            name: 'Date' },
        { data: 'id_number',       name: 'id_number' },
        { data: 'actions',         name: 'actions', orderable:false, searchable:false, className:'text-center' },
      ],

      ajax: {
        type: "POST",
        url: '/dashboard/campaign_deliveries/Search-AjaxDT',
        contentType: "application/json",
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
        data: function (d) {
          d.id_number     = $('#id_number').val()     || '';
          d.family_member = $('#family_member').val() || '';
          d.status        = $('#status').val()        || '';
          d.startDate     = $('#startDate').val()     || '';
          d.endDate       = $('#endDate').val()       || '';
          d.camp_id       = $('#camp_id').val()       || '';
          return JSON.stringify(d);
        }
      }
    });
  }

  // ===== Helpers =====
  function hasAnyFilter() {
    return !!(
      $('#id_number').val()     ||
      $('#family_member').val() ||
      $('#status').val()        ||
      $('#startDate').val()     ||
      $('#endDate').val()       ||
      $('#camp_id').val()
    );
  }

  function toggleResetBtn() {
    $('#reset_filter').toggle( hasAnyFilter() );
  }

  function reloadTable() {
    if ($.fn.DataTable.isDataTable('#tblAjax')) {
      $('#tblAjax').DataTable().ajax.reload(null, true);
    }
  }

  // ===== Events (مفصولين وبلا تداخل) =====
  function bindFilterEvents() {
    // فك أي ربط سابق
    $('#status, #camp_id, #id_number, #family_member, #startDate, #endDate, #filter, #reset_filter').off();

    // Selects
    $('#status, #camp_id').on('change', function () {
      toggleResetBtn();
      reloadTable();
    });

    // Inputs النصية
    $('#id_number, #family_member').on('input', function () {
      toggleResetBtn();

    }).on('change', function () {
      toggleResetBtn();
      reloadTable();
    });

    // التاريخ
    $('#startDate, #endDate').on('change input', function () {
      toggleResetBtn();
      reloadTable();
    });

    // زر فلترة
    $('#filter').on('click', function (e) {
      e.preventDefault();
      toggleResetBtn();
      reloadTable();
    });

    $('#reset_filter').on('click', function (e) {
      e.preventDefault();
      $('#status').val('').trigger('change');
      $('#camp_id').val('').trigger('change');
      $('#id_number').val('');
      $('#family_member').val('');
      $('#startDate').val('');
      $('#endDate').val('');
      toggleResetBtn();
      reloadTable();
    });
  }
</script>
<script>
  $(document).ready(function () {
    let typingTimer;              // مؤقت
    const doneTypingInterval = 1000; // 1000ms = 1 ثانية

    $('#family_member').on('keyup', function () {
      clearTimeout(typingTimer); // كل ضغطة كيبورد تلغي المؤقت القديم
      typingTimer = setTimeout(doneTyping, doneTypingInterval);
    });

    function doneTyping() {
      var family_member = $("#family_member").val();
      if (family_member !== null && family_member !== '') {
        BindDataTable();
        $("#reset_filter").css('display', 'block');
        $("#reset_filter").off('click').on('click', function () {
          $('#family_member').val('');
          $("#reset_filter").css('display', 'none');
          BindDataTable();
        });
      }
    }
  });
</script>

<script>
  $(document).ready(function () {
    let typingTimer;              // مؤقت
    const doneTypingInterval = 1000; // 1000ms = 1 ثانية

    $('#id_number').on('keyup', function () {
      clearTimeout(typingTimer); // كل ضغطة كيبورد تلغي المؤقت القديم
      typingTimer = setTimeout(doneTyping, doneTypingInterval);
    });

    function doneTyping() {
      var id_number = $("#id_number").val();
      if (id_number !== null && id_number !== '') {
        BindDataTable();
        $("#reset_filter").css('display', 'block');
        $("#reset_filter").off('click').on('click', function () {
          $('#id_number').val('');
          $("#reset_filter").css('display', 'none');
          BindDataTable();
        });
      }
    }
  });
</script>
@endsection
