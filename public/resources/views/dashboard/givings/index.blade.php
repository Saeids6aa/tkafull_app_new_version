@extends('layouts.app')

@section('bar-title') العطاءات @endsection
@section('page-title') العطاءات @endsection

@section('content')
  <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="container-fluid px-1">
      <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap py-3">
          <div class="card-title">
            <h3 class="card-label">العطاءات
              <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; إدارة</span>
            </h3>
          </div>
          <div class="card-toolbar">
            <a href="{{ route('givings.create') }}" class="btn btn-primary font-weight-bolder Popup" title="إضافة عطاء">
              <span class="svg-icon svg-icon-md"></span>إضافة عطاء
            </a>
          </div>
        </div>

        <div class="card-body">
          <div class="row mt-4">
            <div class="col-12">
              <form id="search-form" class="row gx-2 gy-2 align-items-center" onsubmit="return false;">

                <label for="month" class="text-muted fs-7 fw-bold mb-1">تاريخ العطاء</label>
                <div class="col-auto">
                  <input type="month" name="month" id="month" class="form-control" style="max-width:150px;">
                </div>

                <div class="col-auto">
                  @php $categories = App\Models\Category::all(); @endphp
                  <select name="category_id" id="category_id" class="form-control" style="max-width:220px;">
                    <option value="">فلتر بالفئة</option>
                    @foreach ($categories as $category)
                      <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-auto">
                  @php $doners = App\Models\Doner::all(); @endphp
                  <select name="doner_id" id="doner_id" class="form-control" style="max-width:220px;">
                    <option value="">فلتر المتبرع</option>
                    @foreach ($doners as $doner)
                      <option value="{{ $doner->id }}">{{ $doner->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-auto">
                  <button type="button" id="filter" class="btn btn-success">فلتر</button>
                </div>
                <div class="col-auto">
                  <button type="button" id="reset_filter" class="btn btn-info btn-sm" style="display:none;">تحديث</button>
                </div>

              </form>
            </div>
          </div>

          <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center" id="tblGivings">
            <thead class="bg-dark text-center">
              <tr class="fw-bold text-muted" style="color:#fff!important">
                <th>#</th>
                <th>الاسم</th>
                <th>الكمية</th>
                <th>الفئة</th>
                <th>المتبرع</th>
                <th>تاريخ الإضافة</th>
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
    $(function () {
      BindDataTable();

      // ===== Helpers =====
      function hasAnyFilter() {
        return !!($('#category_id').val()) || !!($('#doner_id').val()) || !!($('#month').val());
      }
      function toggleResetBtn() {
        $('#reset_filter').toggle(hasAnyFilter());
      }
      function reloadIfReady() {
        if ($.fn.DataTable.isDataTable('#tblGivings')) {
          $('#tblGivings').DataTable().ajax.reload(null, true);
        }
      }

      // ===== أزرار الفلترة / التحديث =====
      $('#filter').on('click', function () {
        toggleResetBtn();
        reloadIfReady();
      });

      // تغيير مباشر على الفلاتر
      $('#category_id, #doner_id').on('change', function () {
        toggleResetBtn();
        reloadIfReady();
      });

      // فلتر الشهر (input type="month")
      $('#month').on('change input', function () {
        toggleResetBtn();
        reloadIfReady();
      });

      // Reset
      $('#reset_filter').on('click', function (e) {
        e.preventDefault();
        $('#category_id').val('').trigger('change');
        $('#doner_id').val('').trigger('change');
        $('#month').val('');
        toggleResetBtn();
        reloadIfReady();
      });

      // أول تحميل: صفّر الفلاتر
      $('#category_id').val('').trigger('change');
      $('#doner_id').val('').trigger('change');
      $('#month').val('');
      toggleResetBtn();
    });

    var oTable;
    function BindDataTable() {
      oTable = $('#tblGivings').DataTable({
        lengthMenu: [10, 25, 50],
        pageLength: 10,
        paging: true,
        searching: false,
        ordering: false,
        info: true,
        responsive: true,
        serverSide: true,
        bDestroy: true,
        bSort: true,
        iDisplayLength: 10,
        sPaginationType: "full_numbers",
        bStateSave: true,
        dom: '<"top"i>rt<"bottom"flp><"clear">',

        columns: [
          { data: 'id', name: 'givings.id' },
          { data: 'name', name: 'givings.name' },
          { data: 'quantity', name: 'givings.quantity' },
          { data: 'category_name', name: 'categories.name', orderable: false, searchable: true },
          { data: 'doner_name', name: 'doners.name', orderable: false, searchable: true },
          { data: 'Date', name: 'Date' },
          { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-center' },
        ],

        ajax: {
          type: "POST",
          contentType: "application/json",
          url: "/dashboard/givings/AjaxDT",
          headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
          data: function (d) {
            d._token = "{{ csrf_token() }}";
            d.category_id = $('#category_id').val() || '';
            d.doner_id = $('#doner_id').val() || '';
            d.month = $('#month').val() || '';
            return JSON.stringify(d);
          }
        }
      });
    }
  </script>
@endsection
