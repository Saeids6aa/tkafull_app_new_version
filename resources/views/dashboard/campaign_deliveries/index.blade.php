@extends('layouts.app')

@section('bar-title')
    تسليم الحملات
@endsection
@section('page-title')
    تسليم الحملات
@endsection

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="container-fluid px-1">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap py-3">
                    <div class="card-title">
                        <h3 class="card-label">تسليم الحملات
                            <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; إدارة التسليم</span>
                        </h3>
                    </div>
                    {{-- <div class="card-toolbar">
            <a href="{{ route('campaign_deliveries.create') }}" class="btn btn-primary font-weight-bolder Popup"
              style="margin:2px;" title="إضافة تسليم">
              <span class="svg-icon svg-icon-md">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24">
                  <g fill="none">
                    <rect width="24" height="24" />
                    <circle fill="#000" cx="9" cy="15" r="6" />
                    <path
                      d="M8.8,7c1-1.8,3-3,5.2-3C17.3,4,20,6.7,20,10c0,2.2-1.2,4.2-3,5.2C17,15.1,17,15,17,15c0-4.4-3.6-8-8-8C9,7,8.9,7,8.8,7Z"
                      fill="#000" opacity=".3" />
                  </g>
                </svg>
              </span>إضافة تسليم
            </a>
          </div> --}}
                </div>

                <div class="card-body">
                    <div class="row mt-4">
                        <div class="col-12">
                            <form method="get" id="search-form" class="row gx-2 gy-2 align-items-center">

                                <label for="month" class="text-muted fs-7 fw-bold mb-1">تاريخ انطلاق الحملة</label>
                                <div class="col-auto">
                                    <input type="month" name="month" id="month" class="form-control"
                                        style="max-width:220px;">
                                </div>

                                <div class="col-auto">
                                    <select name="status" id="status" class="form-control" style="max-width:220px;">
                                        <option value="">فلتر بالحالة</option>
                                        <option value="Finished">الحملات المنتهية</option>
                                        <option value="inProgress">الحملات الجارية</option>
                                    </select>
                                </div>



                                <div class="col-auto">
                                    @php $categories = App\Models\Category::all(); @endphp
                                    <select name="category_id" id="category_id" class="form-control"
                                        style="max-width:220px;">
                                        <option value="">فلتر بالفئة</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-auto">
                                    <button type="submit" id="filter" class="btn btn-success">فلتر</button>
                                </div>

                                <div class="col-auto">
                                    <button type="submit" id="reset_filter" class="btn btn-info btn-sm"
                                        style="display:none;">تحديث</button>
                                </div>

                            </form>
                        </div>
                    </div>

                    <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
                        id="tblAjax">
                        <thead class="bg-dark text-center">
                            <tr class="fw-bold text-muted" style="color:#fff !important">
                                <th>#</th>
                                <th>اسم الحملة</th>
                                <th>الفئة</th>
                                <th>الكمية</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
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
    <script>
        PageLoadMethods();
    </script>
    <script>
        $(function() {

            $('#search-form').on('submit', function(e) {
                e.preventDefault();
                BindDataTable();
            });

            function hasAnyFilter() {
                return ($('#status').val() || $('#category_id').val() || $('#month').val());
            }

            function toggleResetBtn() {
                if (hasAnyFilter()) $('#reset_filter').show();
                else $('#reset_filter').hide();
            }

            function bindReset() {
                $('#reset_filter').off('click').on('click', function(e) {
                    e.preventDefault();
                    $('#status').val('').trigger('change');
                    $('#category_id').val('').trigger('change');
                    $('#month').val('');
                    toggleResetBtn();
                    BindDataTable();
                });
            }

            $('#status,  #category_id, #month').on('change input', function() {
                toggleResetBtn();
                BindDataTable();
            });

            bindReset();
            toggleResetBtn();
            BindDataTable();

            var oTable;

            function BindDataTable() {
                if ($.fn.DataTable.isDataTable('#tblAjax')) {
                    $('#tblAjax').DataTable().clear().destroy();
                }

                oTable = $('#tblAjax').DataTable({
                    lengthMenu: [10, 25, 50],
                    pageLength: 10,
                    paging: true,
                    searching: false,
                    ordering: false,
                    info: true,
                    serverSide: true,
                    bStateSave: true,
                    scrollX: true,
                    scrollY: '400px',
                    responsive: true,
                    dom: '<"top"i>rt<"bottom"flp><"clear">',

                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'title',
                            name: 'title'
                        },
                        {
                            data: 'categoryName',
                            name: 'categoryName'
                        },
                        {
                            data: 'quantity',
                            name: 'quantity'
                        },
                        {
                            data: 'status',
                            name: 'status'
                        },
                        {
                            data: 'Date',
                            name: 'Date'
                        },
                        {
                            data: 'actions',
                            name: 'actions',
                            orderable: false,
                            searchable: false
                        }
                    ], // ✅ الفاصلة هنا

                    ajax: {
                        type: "POST",
                        url: '/dashboard/campaign_deliveries/AjaxDT',
                        data: function(d) {
                            d.status = $('#status').val();
                            d.category_id = $('#category_id').val();
                            d.month = $('#month').val();
                            return d;
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    }
                });
            }
        });
    </script>
@endsection
