@extends('layouts.app')

@section('bar-title')
    تفاصيل المخزون - {{ $item->name }}
@endsection

@section('page-title')
    المخزون
@endsection

@section('content')
    <div class="container py-4" style="max-width: 1200px;">

        <!-- 🔥 HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">تفاصيل المادة</h4>
                <small class="text-muted">{{ $item->name }}</small>
            </div>

            <a href="{{ route('inventory.index') }}" class="btn btn-light">
                ← رجوع
            </a>

        </div>

        <!-- 🔥 STATS -->
        <div class="row mb-4">

            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0">
                    <div class="card-body">
                        <small class="text-muted">إجمالي الداخل</small>
                        <h4 class="text-success">{{ $stats->total_in ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0">
                    <div class="card-body">
                        <small class="text-muted">إجمالي الخارج</small>
                        <h4 class="text-danger">{{ $stats->total_out ?? 0 }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center shadow-sm border-0">
                    <div class="card-body">
                        <small class="text-muted">الرصيد الحالي</small>
                        <h4 class="text-primary">
                            {{ ($stats->total_in ?? 0) - ($stats->total_out ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>


        <!-- 🔥 TABLE -->
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white fw-bold pt-4">
                سجل حركات المخزن
            </div>

            <div class="card-body">
                <table class="table table-hover align-middle text-center" id="tblInventory">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>النوع</th>
                            <th>الكمية</th>
                            <th>المستخدم</th>
                            <th>التاريخ</th>
                            <th>تفاصيل الحركة</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-4">

            <div class="card-header bg-white fw-bold pt-4">
                 (الرصيد التراكمي)
            </div>

            <div class="card-body">

                <table class="table table-hover align-middle text-center" id="tblLedger">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>العملية</th>
                            <th>الداخل</th>
                            <th>الخارج</th>
                            <th>الرصيد</th>
                        </tr>
                    </thead>

                    <tbody id="ledgerBody">

                    </tbody>

                </table>

            </div>

        </div>
    </div>
@endsection


@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            document.querySelectorAll(".Popup").forEach(btn => {

                btn.addEventListener("click", function(e) {
                    e.preventDefault();

                    let type = this.dataset.type;
                    let ref = this.dataset.ref;
                    let notes = this.dataset.notes;
                    let campaignDesc = this.dataset.campaignDesc;

                    let typeText = '';
                    let description = '';

                    // تحديد النوع
                    if (type === 'IN') {
                        typeText = 'إدخال';
                        description = notes;
                    } else {
                        // سحب
                        if (ref === 'campaign') {
                            typeText = 'سحب لحملة';
                            description = campaignDesc ?? notes;
                        } else {
                            typeText = 'سحب يدوي';
                            description = notes;
                        }
                    }

                    document.getElementById("popup_type").innerText = typeText;
                    document.getElementById("popup_description").innerText = description;

                    let modal = new bootstrap.Modal(document.getElementById('popupModal'));
                    modal.show();
                });

            });

        });

        $(function() {
            BindInventoryTable();
        });

        function BindInventoryTable() {

            $("#tblInventory").dataTable({
                lengthMenu: [5, 10, 25, 50],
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

                    {
                        data: 'type_badge',
                        name: 'type_badge'
                    },

                    {
                        data: 'quantity',
                        name: 'quantity'
                    },

                    {
                        data: 'admin_name',
                        name: 'admin_name'
                    },

                    {
                        data: 'date',
                        name: 'date'
                    },

                    {
                        data: 'actions',
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],

                ajax: {
                    type: "POST",
                    url: "{{ route('inventory.show.ajax', $item->id) }}",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    },
                },
            });
        }

        $(function() {
        BindLedgerTable();
    });

    function BindLedgerTable() {

        $("#tblLedger").dataTable({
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

                { data: 'date', name: 'date' },
                { data: 'type_badge', name: 'type_badge' },
                { data: 'in', name: 'in' },
                { data: 'out', name: 'out' },
                { data: 'balance', name: 'balance' },

            ],

            ajax: {
                type: "POST",
                url: "{{ route('inventory.ledger.ajax', $item->id) }}",
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                },
            },

        });
    }
    </script>


@endsection
