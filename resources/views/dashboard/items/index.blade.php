@extends('layouts.app')

@section('bar-title')
    المواد
@endsection

@section('page-title')
    المواد
@endsection

@section('content')
    <div class="container-fluid px-1">
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap py-3">
                <div class="card-title">
                    <h3 class="card-label">المواد
                        <span class="d-block text-muted pt-2 font-size-sm">عرض &amp; الفئات</span>
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('items.create') }}" class="btn btn-primary font-weight-bolder Popup "
                        style="margin: 2px;" title="اضافة مادة">
                        <span class="svg-icon svg-icon-md">
                            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <circle fill="#000000" cx="9" cy="15" r="6"></circle>
                                    <path
                                        d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                        fill="#000000" opacity="0.3"></path>
                                </g>
                            </svg>
                        </span>اضافة مادة
                    </a>
                </div>
            </div>


            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card-body p-0">

                                <table class="table table-bordered text-center" id="tblItems">

                                    <thead class="bg-dark text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>المادة</th>
                                            <th>الفئة</th>
                                            <th>التاريخ</th>
                                            <th>الإجراءات</th>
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
        $(function() {
            BindDataTable();
        });

        function BindDataTable() {

            $("#tblItems").dataTable({
                serverSide: true,
                processing: true,
                bDestroy: true,
                searching: false,
                ordering: false,

                columns: [

                    {
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },

                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'category_name',
                        name: 'category_name'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'actions',
                        name: 'actions'
                    }

                ],

                ajax: {
                    type: "POST",
                    url: "/dashboard/items/AjaxDT",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.category_id = $('#filter_category').val();
                    },
                },
            });
        }



    </script>
@endsection
