@extends('layouts.app')

@section('bar-title', 'معاينة الاستيراد')
@section('page-title', 'معاينة ملف Excel')

@section('style')
    <style>
        /* الجدول */
        #updatedTable {
            table-layout: fixed;
        }

        /* الخلايا */
        #updatedTable td {
            vertical-align: middle;
            padding: 14px;
        }

        /* منع اللصق */
        #updatedTable td:nth-child(3) {
            white-space: normal !important;
        }

        /* wrapper */
        .changes-wrapper {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        /* كل change */
        .change-item {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 8px 10px;
        }

        /* اسم الحقل */
        .change-label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        /* القيم */
        .change-values {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        /* القديم */
        .change-values .old {
            color: #dc3545;
            text-decoration: line-through;
        }

        /* الجديد */
        .change-values .new {
            color: #198754;
            font-weight: 600;
        }

        /* السهم */
        .change-values .arrow {
            color: #6c757d;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        {{-- Alerts --}}
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif


        {{-- ================= SUMMARY ================= --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card shadow-sm text-center p-3">
                    <div class="fs-3 fw-bold">{{ $summary['total'] }}</div>
                    <div class="text-muted small">إجمالي العائلات</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm text-center p-3 border-success">
                    <div class="fs-3 fw-bold text-success">{{ $summary['valid'] }}</div>
                    <div class="text-muted small">صالحة للاستيراد</div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm text-center p-3 border-danger">
                    <div class="fs-3 fw-bold text-danger">{{ $summary['invalid'] }}</div>
                    <div class="text-muted small">مرفوضة</div>
                </div>
            </div>

        </div>


        {{-- ================= UPDATED ================= --}}
        @if (!empty($updatedDetails))
            <div class="card shadow-sm mb-4">

                {{-- HEADER --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold">السجلات التي سيتم تحديثها</span>

                    <span class="badge bg-primary">
                        {{ $summary['updated'] }}
                    </span>
                </div>

                {{-- BODY --}}
                <div class="card-body p-0">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="updatedTable">

                            <thead class="table-light">
                                <tr>
                                    <th class="text-center" style="width:150px;">رقم الهوية</th>
                                    <th style="width:250px;">الاسم</th>
                                    <th>التغييرات</th>
                                </tr>
                            </thead>

                            <tbody>
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        @endif


        {{-- ================= ERRORS ================= --}}
        @if (count($errors))

            <div class="card shadow-sm mb-4">

                <div class="card-header text-danger fw-bold">
                    الأخطاء المكتشفة
                </div>

                <div class="card-body">

                    <div class="alert alert-warning mb-3">
                        العائلات التالية لن يتم استيرادها بسبب أخطاء في البيانات
                    </div>

                    <div class="table-responsive" style="max-height: 350px; overflow:auto;">

                        <table class="table table-bordered table-hover align-middle mb-0">

                            <thead class="table-light sticky-top">
                                <tr>
                                    <th width="150">Row Key</th>
                                    <th width="120">الشيت</th>
                                    <th>سبب الرفض</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($errors as $error)
                                    <tr>
                                        <td class="fw-bold">
                                            {{ $error['row_key'] ?? 'Row ' . $error['row'] }}
                                        </td>

                                        <td>
                                            <span class="badge bg-info">
                                                {{ $error['sheet'] }}
                                            </span>
                                        </td>

                                        <td class="text-danger fw-semibold">
                                            {{ $error['message'] }}
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        @endif


        {{-- ================= ACTIONS ================= --}}
        <div class="card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">

                <a href="{{ route('families.import.index') }}" class="btn btn-light">
                    رجوع
                </a>

                <div class="text-end">

                    @if ($summary['valid'] > 0)
                        <div class="text-muted mb-2 small">
                            سيتم استيراد {{ $summary['valid'] }} عائلة
                        </div>

                        <form method="POST" action="{{ route('families.import.execute', $importId) }}">
                            @csrf
                            <button class="btn btn-success">
                                تنفيذ الاستيراد
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            لا توجد بيانات صالحة
                        </div>
                    @endif

                </div>

            </div>
        </div>

    </div>
@endsection


@section('script')
<script>
$(document).ready(function () {
    BindDataTable();
});

var oTable;

function BindDataTable() {

    oTable = $('#updatedTable').DataTable({

        serverSide: true,
        processing: true,
        bDestroy: true,
        autoWidth: false,

        ajax: {
            url: "{{ route('families.import.updated.dt') }}",
            type: "POST",
            data: function (d) {
                d._token = "{{ csrf_token() }}";
                // لا ترجع JSON ❌
            }
        },

        columns: [
            {
                data: 'id_number',
                width: "20%",
                className: 'text-center'
            },
            {
                data: 'name',
                width: "30%"
            },
            {
                data: 'changes',
                width: "50%"
            }
        ]

    });
}
</script>
@endsection
