@extends('layouts.app')

@section('bar-title')
   حملة - {{ $delivery->campaign_title }}
@endsection

@section('page-title')
    {{ $delivery->campaign_title }}
@endsection


@section('content')
    <div class="content d-flex flex-column flex-column-fluid pt-4">

        <div class="container-fluid px-1">

            <div class="card card-custom gutter-b">

                {{-- header --}}
                <div class="card-header align-items-center">

                    <div class="card-title">

                        <h3 class="card-label mb-1">
                           حملة -  {{ $delivery->campaign_title }}
                        </h3>

                        <span class="text-muted font-size-sm">
                            {{ $delivery->description ?? '—' }}
                        </span>

                    </div>

                    <div class="card-toolbar">

                        <a href="{{ route('campaign_deliveries.index') }}" class="btn btn-light">
                            <i class="la la-arrow-right"></i>
                            رجوع للقائمة
                        </a>

                    </div>

                </div>


                {{-- stats --}}
                <div class="card-body py-4">

                    <div class="row text-center">

                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted">إجمالي الأسر</h6>
                                    <h3>{{ $stats['total'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted">تم التسليم</h6>
                                    <h3 class="text-success">{{ $stats['completed'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted">قيد العمل</h6>
                                    <h3 class="text-primary">{{ $stats['inProgress'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h6 class="text-muted">فشل التسليم</h6>
                                    <h3 class="text-danger">{{ $stats['incomplete'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- progress --}}
                    <div class="card mt-4">

                        <div class="card-body">

                            <h6 class="mb-3">نسبة إنجاز الحملة</h6>

                            <div class="progress" style="height:10px">
                                <div class="progress-bar bg-success" style="width: {{ $stats['progress'] ?? 0 }}%"></div>
                            </div>

                            <div class="text-muted mt-2">
                                {{ $stats['progress'] ?? 0 }} %
                            </div>

                        </div>

                    </div>


                    {{-- campaign info --}}
                    <div class="mt-4">

                        <span class="badge badge-light-info p-2">
                            الفئة : {{ $delivery->category_name ?? '-' }}
                        </span>

                        <span class="badge badge-light-dark p-2">
                            الكمية : {{ $delivery->quantity ?? 0 }}
                        </span>

                        @php
                            $st = $delivery->status;
                        @endphp

                        <span
                            class="badge
{{ $st === 'inProgress' ? 'badge-light-warning' : ($st === 'Finished' ? 'badge-light-success' : 'badge-light-secondary') }} p-2">

                            الحالة : {{ $st ?? '-' }}

                        </span>

                        <span class="badge badge-light-secondary p-2">

                            تاريخ الإنشاء :
                            {{ \Carbon\Carbon::parse($delivery->created_at)->format('Y-m-d') }}

                        </span>

                    </div>

                </div>


                {{-- camps --}}
                <div class="card-body">

                    <h4 class="mb-4">
                        المخيمات المشاركة في الحملة
                    </h4>
                    <table id="tblCamps" class="table table-row-bordered table-row-gray-100 text-center">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المخيم</th>
                                <th>إجمالي الأسر</th>
                                <th>تم التسليم</th>
                                <th>قيد العمل</th>
                                <th>فشل التسليم</th>
                                <th>نسبة الإنجاز</th>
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
    $(function () {
        BindDataTable();
    });

    function BindDataTable() {

        if ($.fn.DataTable.isDataTable('#tblCamps')) {
            $('#tblCamps').DataTable().destroy();
        }

        $("#tblCamps").DataTable({

            lengthMenu: [10, 25, 50],
            pageLength: 10,

            processing: true,
            serverSide: true,
            searching: false,
            ordering: false,
            bDestroy: true,
            responsive: true,
            deferRender: true,

            ajax: {
                type: "POST",
                url: "{{ route('campaign.camps.ajax', $delivery->id) }}",
                data: function (d) {
                    d._token = "{{ csrf_token() }}";
                }
            },

            columns: [

                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },

                { data: 'name', name: 'name' },
                { data: 'total', name: 'total' },
                { data: 'completed', name: 'completed' },
                { data: 'inProgress', name: 'inProgress' },
                { data: 'incomplete', name: 'incomplete' },
                { data: 'progress', name: 'progress' },
                { data: 'actions', name: 'actions' },

            ]

        });
    }
</script>
@endsection
@section('script')
<script>
    // ✅ تسليم
$(document).on('click', '.deliver-btn', function () {

    let family_id = $(this).data('family');

    $.ajax({
        url: "/dashboard/campaign_deliveries/store",
        method: "POST",
        data: {
            family_id: family_id,
            status: 'completed',
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function () {
            toastr.success('تم التسليم بنجاح');
            table.ajax.reload();
        }
    });
});


// ❌ فشل
$(document).on('click', '.fail-btn', function () {

    let family_id = $(this).data('family');

    $.ajax({
        url: "/dashboard/campaign_deliveries/store",
        method: "POST",
        data: {
            family_id: family_id,
            status: 'incomplete',
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function () {
            toastr.warning('تم تسجيل فشل التسليم');
            table.ajax.reload();
        }
    });
});
</script>
@endsection
