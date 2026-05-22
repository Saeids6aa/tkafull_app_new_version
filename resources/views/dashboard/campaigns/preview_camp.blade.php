@extends('layouts.app')

@section('bar-title')
    التحقق من الحملة
@endsection

@section('page-title')
    التحقق من الحملة
@endsection


@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">

        <div class="container-fluid px-1">

            <div class="card card-custom gutter-b">

                <div class="card-header flex-wrap py-3">

                    <div class="card-title">
                        <h3 class="card-label">
                            الأسر المطابقة للحملة
                            <span class="d-block text-muted pt-2 font-size-sm">
                                عرض الأسر المطابقة لشروط الاستهداف
                            </span>
                        </h3>
                    </div>

                    <div class="card-toolbar">

                        <span class="badge badge-primary p-3">
                            عدد الأسر المطابقة :
                            <span id="families_count">0</span>
                            / الكمية المطلوبة: {{ $requestData['quantity'] }}
                        </span>

                        <div id="count_warning"></div>

                    </div>
                </div>

            </div>


            <div class="card-body">
                <div class="mb-5">

                    <h5 class="fw-bold">بيانات الحملة:</h5>

                    <p> الاسم: {{ $requestData['title'] }}</p>

                    <p> المادة: {{ $requestData['item_name'] ?? '-' }}</p>

                    <p> الكمية: {{ $requestData['quantity'] }}</p>

                    <p>
                        نوع الحملة:
                        @if ($requestData['campaign_type'] == 'sponsored')
                            <span class="badge badge-success">ممولة</span>
                        @else
                            <span class="badge badge-info">عامة</span>
                        @endif
                    </p>

                    @if (!empty($requestData['doner_name']))
                        <p> الجهة الداعمة: {{ $requestData['doner_name'] }}</p>
                    @endif

                    <div class="col-md-3 mb-3">
                        <label class="form-label">حالة الاستفادة</label>
                        <select id="benefit_status" class="form-control">
                            <option value="">الكل</option>
                            <option value="benefited">مستفيد</option>
                            <option value="not_benefited">غير مستفيد</option>
                        </select>
                    </div>
                </div>

                <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3 text-center"
                    id="families_table">

                    <thead class="bg-dark text-center">

                        <tr class="fw-bold text-muted" style="color:#fff!important">

                            <th>#</th>

                            <th>اسم الأسرة</th>

                            <th>رقم الهوية</th>

                            <th>عدد الأفراد</th>

                            <th>المخيم</th>
                            <th>آخر استلام</th>
                            <th> الحالة</th>
                        </tr>

                    </thead>


                </table>

                {{-- زر حفظ الحملة --}}

                <div class="text-end mt-5">

                    <form method="post" action="{{ route('campaigns.store') }}" class="ajaxForm">
                        @csrf

                        <input type="hidden" name="title" value="{{ $requestData['title'] }}">
                        <input type="hidden" name="category_id" value="{{ $requestData['category_id'] }}">
                        <input type="hidden" name="item_id" value="{{ $requestData['item_id'] }}">
                        <input type="hidden" name="doner_id" value="{{ $requestData['doner_id'] }}">
                        <input type="hidden" name="campaign_type" value="{{ $requestData['campaign_type'] }}">
                        <input type="hidden" name="quantity" value="{{ $requestData['quantity'] }}">
                        <input type="hidden" name="description" value="{{ $requestData['description'] }}">

                        <div id="camps_hidden_inputs"></div>

                        <button type="submit" class="btn btn-success font-weight-bolder">

                            <i class="la la-check"></i>

                            حفظ الحملة

                        </button>


                        <a href="{{ route('campaigns.index') }}" class="btn btn-light">

                            رجوع

                        </a>

                    </form>

                </div>


            </div>

        </div>

    </div>

    </div>
@endsection
@section('script')
    <script>
        $(document).off('submit', '.ajaxForm').on('submit', '.ajaxForm', function(e) {

            e.preventDefault();

            let form = $(this);

            if (form.data('sending')) {
                return;
            }

            form.data('sending', true);

            let url = form.attr('action');
            let data = form.serialize();

            $.post(url, data, function(response) {

                form.data('sending', false);

                if (response.status == 1) {

                    toastr.success(response.msg);

                    if (response.redirect) {
                        setTimeout(function() {
                            window.location = response.redirect;
                        }, 800);
                    }

                } else {

                    toastr.error(response.msg);

                }

            }).fail(function() {

                form.data('sending', false);
                toastr.error('حدث خطأ في الاتصال');

            });

        });
    </script>


    <script>
        $(document).ready(function() {

            loadFamilies();
        });

        function loadFamilies() {

            if ($.fn.DataTable.isDataTable('#families_table')) {
                $('#families_table').DataTable().destroy();
            }
            let table = $('#families_table').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                ordering: false,
                pageLength: 10,
                order: [],
                ajax: {
                    url: "{{ route('campaigns.check') }}",
                    type: "POST",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.camps = @json($requestData['camps'] ?? []);
                        d.need_level = "{{ $requestData['need_level'] ?? '' }}";
                        d.has_income = "{{ $requestData['has_income'] ?? '' }}";
                        d.humanitarian_status = "{{ $requestData['humanitarian_status'] ?? '' }}";
                        d.category_id = $('input[name="category_id"]').val();
                        d.quantity = "{{ $requestData['quantity'] ?? 0 }}";
                            d.benefit_status = $('#benefit_status').val();


                    },
                    dataSrc: function(json) {

                        // 🔥 تعبئة campIds للفورم
                        let inputs = '';
                        json.campIds.forEach(camp => {
                            inputs +=
                                `<input type="hidden" name="camps[]" value="${camp}">`;
                        });

                        $('#camps_hidden_inputs').html(inputs);

                        // 🔥 تحديث العدد
                        $('#families_count').text(json.recordsFiltered);

                        let quantity = "{{ $requestData['quantity'] ?? 0 }}";

                        if (json.recordsFiltered < quantity) {
                            $('#count_warning').html(`
                    <div class="alert alert-warning mt-3">
                        عدد الأسر أقل من الكمية المطلوبة، سيتم توزيع على ${json.recordsFiltered}
                    </div>
                `);
                        } else {
                            $('#count_warning').html('');
                        }

                        return json.data;
                    }
                },

                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'id_number'
                    },
                    {
                        data: 'family_member'
                    },
                    {
                        data: 'camp_name'
                    },
                    {
                        data: 'last_received_debug',
                        name: 'last_received_debug'
                    },
                    {
                        data: 'is_selected',
                        name: 'is_selected',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

        }
        $('#benefit_status').on('change', function() {
            $('#families_table').DataTable().ajax.reload();
        });
    </script>
@endsection
