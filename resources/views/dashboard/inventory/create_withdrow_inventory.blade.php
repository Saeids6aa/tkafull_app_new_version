<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('inventory.withdraw') }}" class="ajaxForm">
            @csrf

            <!-- المادة -->
            <div class="mb-3">
                <label>المادة</label>
                <select name="item_id" class="form-select" required id="item_id">
                    <option value="" disabled selected>اختر المادة</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->name }} ({{ $item->stock }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>العطاء</label>
                <select name="giving_id" id="giving_id" class="form-control" required>
                    <option value="">اختر العطاء</option>
                </select>
            </div>

            <!-- الكمية -->
            <div class="mb-3">
                <label>الكمية</label>
                <input type="number" name="quantity" class="form-control" required>
            </div>

            <!-- النوع -->
            <div class="mb-3">
                <label>نوع السحب</label>
                <select name="reason_type" class="form-select">
                    <option value="manual">سحب يدوي</option>
                </select>
            </div>

            <!-- السبب -->
            <div class="mb-3">
                <label>ملاحظات</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>
            <div class="col-sm-8 offset-sm-4 pt-4">
                <button type="submit" data-refresh="true" class="btn btn-primary">حفظ</button>
                <a class="btn btn-default" data-bs-dismiss="modal">الغاء</a>
            </div>
        </form>
    </div>
</div>
<script>
    PageLoadMethods();

    $(document).ready(function() {

        $(document).on('change', '#item_id', function() {

            let item_id = $(this).val();

            if (!item_id) return;

            $.ajax({
                url: '/dashboard/inventory/get-givings',
                type: 'GET',
                data: {
                    item_id: item_id
                },

                success: function(res) {

                    let options = '<option value="">اختر العطاء</option>';

                    res.forEach(function(g) {
                        options += `
                            <option value="${g.id}">
                                ${g.donor_name ?? '—'} - متبقي (${g.quantity})
                            </option>
                        `;
                    });

                    $('#giving_id').html(options);
                },

                error: function(err) {
                    console.log('ERROR:', err);
                }

            });

        });

    });
</script>
