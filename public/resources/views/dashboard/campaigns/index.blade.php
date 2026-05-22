@extends('layouts.app')

@section('bar-title')
    الحملات
@endsection
@section('page-title')
    الحملات
@endsection


@section('content')
    <div class="container-fluid px-1">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap py-3">
                <div class="card-title">
                    <h3 class="card-label">الحملات
                        <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; الحملات</span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('campaigns.create') }}" class="btn btn-primary font-weight-bolder Popup"
                       style="margin: 2px;" title="أنشاء حملة">
                        <span class="svg-icon svg-icon-md">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                <g stroke="none" fill="none">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                    <path d="M8.8,7 C9.8,5.2 11.8,4 14,4 C17.3,4 20,6.7 20,10
                                             C20,12.2 18.8,14.2 17,15.2
                                             C17,10.6 13.4,7 9,7 Z"
                                          fill="#000000" opacity="0.3"></path>
                                </g>
                            </svg>
                        </span>أنشاء حملة
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="row mt-4">
                    <div class="col-12">
                        <form method="get" id="search-form" class="row gx-2 gy-2 align-items-center">

                            <label for="month" class="text-muted fs-7 fw-bold mb-1">تاريخ انشاء الحملة</label>
                            <div class="col-auto">
                                <input type="month" name="month" id="month" class="form-control" style="max-width: 220px;">
                            </div>

                            <div class="col-auto">
                                <select name="status" id="status" class="form-control" style="max-width: 220px;">
                                    <option value="">فلتر بالحالة</option>
                                    <option value="Finished">الحملات المنتهية</option>
                                    <option value="inProgress">الحملات الجارية</option>
                                </select>
                            </div>

                            <div class="col-auto">
                                @php $camps = App\Models\Camp::all(); @endphp
                                <select name="camp_id" id="camp_id" class="form-control" style="max-width: 220px;">
                                    <option value="">فلتر بالمخيم</option>
                                    @foreach ($camps as $camp)
                                        <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-auto">
                                @php $categories = App\Models\Category::all(); @endphp
                                <select name="category_id" id="category_id" class="form-control" style="max-width: 220px;">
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
                                <button type="submit" id="reset_filter" class="btn btn-info btn-sm" style="display:none;">تحديث</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dataTables_wrapper dt-bootstrap4 no-footer mt-4">
                    <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
                           id="tblCampaigns">
                        <thead class="bg-dark text-center">
                            <tr class="fw-bold text-muted" style="color:#fff!important">
                                <th class="text-center">#</th>
                                <th>اسم الحملة</th>
                                <th>الفئة</th>
                                <th>تمت الإضافة بواسطة</th>
                                <th>المخيم</th>
                                <th>الكمية</th>
                                <th>حالة الحملة</th>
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
    <script>


        $(document).ready(function() {
            BindDataTable();

        });
        var oTable;

        function BindDataTable() {

            oTable = $('#tblCampaigns').DataTable({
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
                        data: 'adminName',
                        name: 'adminName'
                    },
                    {
                        data: 'campName',
                        name: 'campName'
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
                        searchable: false,
                        sClass: 'text-center'
                    },
                ],
                ajax: {
                    type: "POST",
                    contentType: "application/json",
                    url: "/dashboard/campaigns/AjaxDT",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.status = $('#status').val();
                        d.camp_id = $('#camp_id').val();
                        d.category_id = $('#category_id').val();
                        d.month = $('#month').val();
                        return JSON.stringify(d);
                    }
                }
            });
        }

  $('#month').on('change input', function() {
         BindDataTable();
        });
    </script>
@endsection
