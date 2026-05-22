<div class="row">
    <div class="col-sm-12">
        <form method="POST" action="{{ route('campaigns.update', $campaign->id) }}" class="ajaxForm">
            @csrf
            <input type="hidden" name="_method" value="POST">

            {{-- اسم الحملة --}}
            <div class="form-group row">
                <label for="title" class="col-3 col-form-label">اسم الحملة:</label>
                <div class="col-8">
                    <input class="form-control" id="title" name="title" type="text"
                        value="{{ old('title', $campaign->title) }}" autocomplete="off">
                </div>
            </div>
            <br>

            {{-- المخيم --}}
            <div class="form-group row">
                <label for="camp_id" class="col-3 col-form-label">المخيم:</label>
                <div class="col-8">
                    <select class="form-control" id="camp_id" name="camp_id" disabled>
                        @foreach ($camps as $camp)
                            <option value="{{ $camp->id }}"
                                {{ (int) $camp->id === (int) $campaign->camp_id ? 'selected' : '' }}>
                                {{ $camp->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="camp_id" value="{{ $campaign->camp_id }}">

                    <small class="form-text text-{{ $approvedFamiliesCount ? 'muted' : 'danger' }}">
                        {!! $approvedFamiliesCount
                            ? "<strong>عدد الأسر المعتمدة لهذا المخيم : {$approvedFamiliesCount}</strong>"
                            : 'لا يوجد أسر معتمدة لهذا المخيم حالياً.' !!}
                    </small>
                </div>
            </div>
            <br>
            {{-- الفئة --}}
            <div class="form-group row">
                <label for="category_id" class="col-3 col-form-label">الفئة:</label>
                <div class="col-8">
                    <select class="form-control" id="category_id" name="category_id" disabled>
                        <option disabled selected>اختيار الفئة المراد توزيعها</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ (int) $cat->id === (int) $campaign->category_id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="category_id" value="{{ $campaign->category_id }}">
                    {{-- رصيد الفئة --}}

                    <small class="form-text text-{{ $total ? 'muted' : 'danger' }}">
                        {!! $total ? "<strong>الكمية المتاحة لهذه الفئة: {$total}</strong>" : 'لا يوجد رصيد ف الكمية' !!}
                    </small>
                </div>
            </div>

            <br>
            <div class="form-group row">
                <label for="giving_id" class="col-3 col-form-label">مصدر العطاء:</label>
                <div class="col-8">
                    <select id="giving_id" class="form-control" disabled>
                        @if ($campaign->givings->count() > 0)
                            @foreach ($campaign->givings as $giving)
                                <option value="{{ $giving->id }}" {{ $loop->first ? 'selected' : '' }}>
                                    {{ $giving->doner->name }} – الكمية: {{ $giving->pivot->quantity }}
                                </option>
                            @endforeach
                        @else
                            <option value="">لا يوجد مصدر عطاء مسجل</option>
                        @endif
                    </select>
                    <input type="hidden" name="giving_id" value="{{ $campaign->givings->first()->id ?? '' }}">
                </div>
            </div>

            <br>
            <div class="form-group row">
                <label for="quantity" class="col-3 col-form-label">الكمية:</label>
                <div class="col-8">
                    <input type="number" name="quantity" id="quantity" class="form-control"
                        placeholder="اتركه فارغاً إذا لا تريد تغييره">

                    <small class="form-text text-muted">
                        <strong> الكمية الحالية للحملة: {{ $campaign->quantity }}</strong>
                    </small>
                </div>
            </div>

            <br>

            {{-- الوصف --}}
            <div class="form-group row">
                <label for="description" class="col-3 col-form-label">الوصف:</label>
                <div class="col-8">
                    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $campaign->description) }}</textarea>
                </div>
            </div>

            <div class="col-sm-8 offset-sm-4 pt-4">
                <button type="submit" data-refresh="true" class="btn btn-primary">حفظ</button>
                <a class="btn btn-default" data-bs-dismiss="modal">إلغاء</a>
            </div>
        </form>
    </div>
</div>

<script>
    PageLoadMethods();

    $(document).ready(function() {
        // ✅ عند تغيير الفئة
        $(document).on('change', '#category_id', function() {
            const category_id = $(this).val();
            $('#category_quantity_container').html('');
            $('#giving_id').html('<option value="">-- اختر مصدر العطاء --</option>');
            if (!category_id) return;

            // 1) رصيد الفئة
            $.ajax({
                url: '/dashboard/campaigns/category_quantity/' + category_id,
                method: 'GET',
                success: function(response) {
                    const html = `
                          <small id="category_quantity_hint" class="form-text text-${response.status ? 'muted' : 'danger'}">
                            ${response.status
                                ? `<strong> الكمية المتبقية لهذه الفئة : ${response.total}</strong>`
                                : 'لا يوجد رصيد لهذه الفئة حالياً.'}
                          </small>
                        `;
                    $('#category_quantity_container').html(html);
                },
                error: function() {
                    $('#category_quantity_container').html(`
                          <small class="form-text text-danger">تعذر جلب الرصيد.</small>
                       `);
                }
            });

            // 2) مصادر العطاء
            $.ajax({
                url: '/dashboard/campaigns/givings-by-category/' + category_id,
                method: 'GET',
                success: function(data) {
                    if (!Array.isArray(data) || data.length === 0) {
                        $('#giving_id').html(
                            '<option value="">لا يوجد عطاءات متاحة</option>');
                        return;
                    }

                    let options = '<option value="">-- اختر مصدر العطاء --</option>';
                    data.forEach(function(item) {
                        // ✅ خلي القيمة المختارة تظهر
                        const selected = (item.id ==
                            "{{ $campaign->giving_id }}") ? 'selected' : '';
                        options +=
                            `<option value="${item.id}" ${selected}>${item.donor} – الكمية: ${item.quantity}</option>`;
                    });
                    $('#giving_id').html(options);
                },
                error: function() {
                    $('#giving_id').html('<option value="">تعذر تحميل العطاءات</option>');
                }
            });

            // ✅ عند تغيير المخيم
            $(document).on('change', '#camp_id', function() {
                const camp_id = $(this).val();
                loadCampFamilies(camp_id);
            });

            // ✅ تحميل أسر المخيم
            function loadCampFamilies(camp_id) {
                $('#familiy_quantity_container').html('');
                if (!camp_id) return;

                $.ajax({
                    url: '/dashboard/campaigns/familiy_quantity/' + camp_id,
                    method: 'GET',
                    success: function(response) {
                        const html = `
=                          <small id="familiy_quantity_hint" class="form-text text-${response.status ? 'muted' : 'danger'}">
                            ${response.status
                                ? `<strong> عدد الأسر المعتمدة لهذا المخيم : ${response.total}</strong>`
                                : 'لا يوجد أسر معتمدة لهذا المخيم حالياً.'}
                          </small>
                       `;
                        $('#familiy_quantity_container').html(html);
                    },
                    error: function() {
                        $('#familiy_quantity_container').html(`
                          <small class="form-text text-danger">تعذر جلب العدد.</small>
                        `);
                    }
                });
            }

            // ✅ تريجر تلقائي عند التعديل (Edit)
            @if ($campaign->category_id)
                $('#category_id').trigger('change');
            @endif
            @if ($campaign->camp_id)
                $('#camp_id').trigger('change');
            @endif
        });
    });
</script>
