@extends('layouts.app')
@section('bar-title')
    تفاصيل العطاءات
@endsection
@section('page-title')
    تفاصيل العطاءات
@endsection
@section('content')
    <div class="container-fluid">
        <div class="mb-3">


            <div class="d-flex justify-content-between align-items-center mb-3">

                <!-- العنوان -->
                <h4 class="mb-0 fw-bold">
                    تفاصيل العطاء
                </h4>

                <!-- الأزرار -->
                <div class="d-flex gap-2">

                    <a href="{{ route('givings.index') }}" class="btn btn-light">
                        <i class="la la-arrow-right"></i>
                        رجوع
                    </a>

                    <a href="{{ route('givings.pdf', $giving->id) }}" class="btn btn-outline-success btn-sm">

                        <i class="la la-file-pdf"></i>
                        تصدير PDF

                    </a>

                </div>

            </div>
        </div>

        <!-- 🔥 معلومات العطاء -->
        <div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <small class="text-muted">المادة</small>
                <h5 class="fw-bold">{{ $giving->item_name }}</h5>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <small class="text-muted">المتبرع</small>
                <h5 class="fw-bold">{{ $giving->donor_name ?? '—' }}</h5>
            </div>
        </div>
    </div>

    <!-- 🔥 الأصلي من المخزون -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <small class="text-muted">الكمية الأصلية</small>
                <h4 class="fw-bold text-primary">{{ $original }}</h4>
            </div>
        </div>
    </div>

    <!-- 🔥 المتبقي الحقيقي -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 text-center">
            <div class="card-body">
                <small class="text-muted">المتبقي</small>
                <h4 class="fw-bold text-success">{{ $remaining }}</h4>
            </div>
        </div>
        </div>

</div>

        <!-- 🔥 الحملات -->
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">سجل استخدام العطاء</h5>

                    <span class="badge bg-light text-dark">
                        <!-- العدد رح يصير من AJAX لاحقًا -->
                        -
                    </span>
                </div>

                <div class="table-responsive">

                    <table class="table align-middle table-hover text-center" id="tblGivingDetails">

                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>حالة سحب العطاء</th>
                                <th>الكمية</th>
                                <th>نوع السحب</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>

                    </table>

                </div>

                <!-- 🔥 Pagination -->
                <div id="pagination-links" class="mt-3 text-center"></div>

            </div>
        </div>
        <br>
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">

                <div class="d-flex justify-content-between mb-2">

                    <span class="fw-bold">نسبة استهلاك العطاء</span>

                    <span class="fw-bold text-primary">
                        {{ $percentage }}%
                    </span>

                </div>

                <!-- 🔥 Progress Bar -->
                <div class="progress" style="height: 12px; border-radius: 10px;">

                    <div class="progress-bar
                @if ($percentage < 50) bg-success
                @elseif($percentage < 80) bg-warning
                @else bg-danger @endif
            "
                        role="progressbar" style="width: {{ $percentage }}%">
                    </div>

                </div>

                <!-- 🔥 تفاصيل -->
                <div class="d-flex justify-content-between mt-2 small text-muted">

                    <span>المستخدم: {{ $used }}</span>
                    <span>المتبقي: {{ $giving->quantity }}</span>

                </div>

            </div>
        </div>

    </div>
@endsection
@section('script')
<script>
    $(function() {
        BindGivingTable();
    });

    function BindGivingTable() {

        $("#tblGivingDetails").dataTable({
            lengthMenu: [5, 10, 25],
            pageLength: 5,
            serverSide: true,
            processing: true,
            searching: false,
            ordering: false,
            bDestroy: true,
            responsive: true,
            deferRender: true,

            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },

                // 🔥 اسم الجهة (حملة / يدوي)
                {
                    data: 'reference_name',
                    name: 'reference_name'
                },

                // 🔥 الكمية
                {
                    data: 'quantity',
                    name: 'quantity'
                },

                // 🔥 نوع السحب
                {
                    data: 'withdraw_type',
                    name: 'withdraw_type'
                },

                // 🔥 الحالة
                {
                    data: 'status',
                    name: 'status'
                },

                // 🔥 التاريخ
                {
                    data: 'created_at',
                    name: 'created_at'
                },
            ],

            ajax: {
                type: "POST",
                url: "{{ route('givings.show.ajax', $giving->id) }}",
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                },
            },
        });
    }
</script>
@endsection
