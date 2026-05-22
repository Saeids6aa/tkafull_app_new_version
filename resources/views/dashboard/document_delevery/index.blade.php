@extends('layouts.app')

@section('bar-title')
    توثيقات الحملات
@endsection

@section('page-title')
    توثيقات الحملات
@endsection

@section('content')
    <div class="content d-flex flex-column flex-column-fluid">
        <div class="container-fluid px-1">
            <div class="card">
                <div class="card-header">
                    <h3>توثيقات الحملات</h3>
                </div>

                <div class="card-body">
                    <table class="table text-center" id="tblAjax">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th>#</th>
                                <th>اسم الحملة</th>
                                <th>المخيم</th>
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
        $(function() {
            if ($.fn.DataTable.isDataTable('#tblAjax')) {
                $('#tblAjax').DataTable().destroy();
            }

            $("#tblAjax").DataTable({
                processing: true,
                serverSide: true,
            ajax: {
    url: "/dashboard/document_delivery/AjaxDT",
    type: "POST", // 🔥 الفاصلة هون
    data: function (d) {
        d._token = "{{ csrf_token() }}";
    }
},
                columns: [{
                        data: 'id'
                    },
                    {
                        data: 'campaign_name'
                    },
                    {
                        data: 'campName'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'Date'
                    },
                    {
                        data: 'actions',
                        orderable: false
                    }
                ]
            });
        });
    </script>
@endsection
