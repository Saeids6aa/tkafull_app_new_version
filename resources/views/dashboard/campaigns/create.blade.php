@extends('layouts.app')

@section('bar-title')
    إضافة حملة
@endsection

@section('page-title')
    إضافة حملة
@endsection

@section('style')
    <style>
        .select2-container--default .select2-selection--single,
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #e4e6ef;
            border-radius: 8px;
            min-height: 45px;
            padding: 6px 10px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #e8f0fe;
            border: none;
            color: #0d6efd;
            border-radius: 6px;
        }

        .rule-section {
            border-left: 4px solid #198754;
            padding-left: 12px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4">

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white border-0">
                <h4 class="fw-bold text-primary mb-0">
                    <i class="la la-bullhorn me-1"></i>
                    إنشاء حملة جديدة
                </h4>
            </div>

            <div class="card-body">

                <form method="post" action="{{ route('campaigns.check') }}">
                    @csrf

                    {{-- ======================= --}}
                    {{-- بيانات الحملة --}}
                    {{-- ======================= --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 fw-bold">بيانات الحملة</h6>
                        </div>

                        <div class="card-body">
                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">نوع الحملة</label>
                                    <select id="campaign_type"  name="campaign_type" class="form-select">
                                        <option value="general">حملة عامة</option>
                                        <option value="sponsored">حملة ممولة</option>
                                    </select>
                                </div>

                                <div class="col-md-6" id="doner_wrapper" style="display:none;">
                                    <label class="form-label fw-bold">الجهة الداعمة</label>
                                    <select name="doner_id" id="doner_id" class="form-select">
                                        <option value="">اختر الجهة الداعمة</option>
                                        @foreach ($doners as $doner)
                                            <option value="{{ $doner->id }}">{{ $doner->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">اسم الحملة</label>
                                    <input type="text" name="title" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الفئة</label>
                                    <select name="category_id" id="category_id" class="form-select">
                                        <option value="">اختر الفئة</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المادة</label>
                                    <select name="item_id" id="item_id" class="form-select" required>
                                        <option value="">اختر المادة</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المتوفر في المخزون</label>
                                    <input type="text" id="available_quantity" class="form-control" readonly>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الكمية</label>
                                    <input type="number" name="quantity" class="form-control" min="1">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold">الوصف</label>
                                    <textarea name="description" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ======================= --}}
                    {{-- شروط الاستهداف --}}
                    {{-- ======================= --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0 fw-bold text-success">
                                <i class="la la-filter me-1"></i>
                                شروط الاستهداف
                            </h6>
                        </div>

                        <div class="card-body rule-section">

                            <div class="row g-4">

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المخيمات</label>
                                    <select name="camps[]" class="form-select select2" multiple>
                                        @foreach ($camps as $camp)
                                            <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">درجة الاحتياج</label>
                                    <select name="need_level" class="form-select">
                                        <option value="">الكل</option>
                                        <option value="high">عالية</option>
                                        <option value="medium">متوسطة</option>
                                        <option value="low">منخفضة</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الدخل</label>
                                    <select name="has_income" class="form-select">
                                        <option value="">الكل</option>
                                        <option value="1">لديه دخل</option>
                                        <option value="0">لا يوجد دخل</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الحالة الإنسانية</label>
                                    <select name="humanitarian_status" class="form-select">
                                        <option value="">الكل</option>
                                        <option value="displaced">نازحة</option>
                                        <option value="fully_damaged">متضررة كلياً</option>
                                        <option value="partially_damaged">متضررة جزئياً</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">احتياج خاص</label>
                                    <select name="special_need_type" class="form-select">
                                        <option value="">الكل</option>
                                        <option value="disability">إعاقة</option>
                                        <option value="elderly">كبير سن</option>
                                        <option value="chronic_disease">مرض مزمن</option>
                                    </select>
                                </div>

                                {{-- ======================= --}}
                                {{-- أعمار الأطفال --}}
                                {{-- ======================= --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">عمر الأطفال</label>
                                    <div class="d-flex gap-2">
                                        <input type="number" name="child_age_from" class="form-control"
                                            placeholder="من">
                                        <input type="number" name="child_age_to" class="form-control"
                                            placeholder="إلى">
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div>

                    {{-- ======================= --}}
                    {{-- المعاينة --}}
                    {{-- ======================= --}}
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center">
                            <h6 class="text-muted">عدد الأسر المطابقة للشروط</h6>
                            <h2 class="fw-bold text-primary" id="previewCount">0</h2>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('campaigns.index') }}" class="btn btn-light px-4">إلغاء</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="la la-check"></i>
                            التحقق من الحملة
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var previewTimeout;

        /*
        |--------------------------------
        | 🔥 Preview العائلات (Debounce)
        |--------------------------------
        */
        function previewTargetFamilies() {

            clearTimeout(previewTimeout);

            previewTimeout = setTimeout(function() {

                let data = {
                    _token: "{{ csrf_token() }}",
                    child_age_from: $('input[name="child_age_from"]').val(),
                    child_age_to: $('input[name="child_age_to"]').val(),
                    camps: $('select[name="camps[]"]').val(),
                    need_level: $('select[name="need_level"]').val(),
                    has_income: $('select[name="has_income"]').val(),
                    humanitarian_status: $('select[name="humanitarian_status"]').val(),
                    special_need_type: $('select[name="special_need_type"]').val(),
                };

                $.post("{{ route('campaigns.preview') }}", data, function(response) {
                    $('#previewCount').text(response.count);
                });

            }, 400);
        }

        $(document).on('keyup change', 'select, input', function() {
            previewTargetFamilies();
        });


        /*
        |--------------------------------
        | 🔥 تحميل المواد حسب الفئة + الممول
        |--------------------------------
        */
        function loadItems() {

            let category_id = $('#category_id').val();
            let doner_id = $('#doner_id').val();

            // reset
            $('#item_id').html('<option value="">اختر المادة</option>');
            $('#available_quantity').val('');
            $('input[name="quantity"]').val('');

            if (!category_id) return;

            $.ajax({
                url: '/dashboard/campaigns/get-items-by-category',
                type: 'GET',
                data: {
                    category_id: category_id,
                    doner_id: doner_id
                },
                beforeSend: function() {
                    $('#item_id').html('<option>جاري التحميل...</option>');
                },
                success: function(items) {

                    let itemSelect = $('#item_id');
                    itemSelect.empty();

                    if (items.length === 0) {
                        itemSelect.append('<option value="">لا يوجد مواد متاحة</option>');
                        return;
                    }

                    itemSelect.append('<option value="">اختر المادة</option>');

                    items.forEach(function(item) {
                        itemSelect.append(
                            `<option value="${item.id}" data-qty="${item.total_quantity}">
                            ${item.name} (متوفر: ${item.total_quantity})
                        </option>`
                        );
                    });
                }
            });
        }

        $('#category_id, #doner_id').on('change', loadItems);


        /*
        |--------------------------------
        | 🔥 عند اختيار المادة
        |--------------------------------
        */
        $('#item_id').on('change', function() {

            let selected = $(this).find(':selected');
            let qty = selected.data('qty') || 0;

            $('#available_quantity').val(qty);

            // reset quantity input
            $('input[name="quantity"]').val('');
        });


        /*
        |--------------------------------
        | 🔥 التحقق من الكمية (ذكي)
        |--------------------------------
        */
        $('input[name="quantity"]').on('input', function() {

            let entered = parseInt($(this).val()) || 0;
            let available = parseInt($('#available_quantity').val()) || 0;

            if (entered < 1) {
                $(this).val(1);
                return;
            }

            if (available === 0) {
                $(this).val('');
                return;
            }

            if (entered > available) {
                alert('⚠️ الكمية المطلوبة أكبر من المتوفر');
                $(this).val(available);
            }

        });


        /*
        |--------------------------------
        | 🔥 نوع الحملة (مهم جداً)
        |--------------------------------
        */
        $('#campaign_type').on('change', function() {

            let type = $(this).val();

            // reset كل شيء
            $('#item_id').html('<option value="">اختر المادة</option>');
            $('#available_quantity').val('');
            $('input[name="quantity"]').val('');

            if (type === 'sponsored') {
                $('#doner_wrapper').show();
            } else {
                $('#doner_wrapper').hide();
                $('#doner_id').val('');
            }

        });


        /*
        |--------------------------------
        | 🔥 لما يغير الممول
        |--------------------------------
        */
        $('#doner_id').on('change', function() {

            // إعادة تحميل المواد حسب الممول
            loadItems();

        });
    </script>
@endsection
