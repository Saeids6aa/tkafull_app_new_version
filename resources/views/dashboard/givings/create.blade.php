<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('givings.store') }}" class="ajaxForm">
            @csrf

            <!-- 🔹 المادة -->
            <div class="form-group row">
                <label for="item_id" class="col-3 col-form-label">المادة :</label>
                <div class="col-8">
                    <select class="form-control" name="item_id" id="item_id" required>
                        <option disabled selected>اختر المادة</option>
                        @foreach ($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <br>

            <!-- 🔹 المتبرع -->
            <div class="form-group row">
                <label for="doner_id" class="col-3 col-form-label">المتبرع :</label>
                <div class="col-8">
                    <select class="form-control" name="doner_id" id="doner_id">
                        <option value="">بدون متبرع</option>
                        @foreach ($doners as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <br>

            <!-- 🔹 الكمية -->
            <div class="form-group row">
                <label for="quantity" class="col-3 col-form-label">الكمية :</label>
                <div class="col-8">
                    <input class="form-control" name="quantity" id="quantity" type="number" min="1" required>
                </div>
            </div>

            <br>

            <!-- 🔹 ملاحظات -->
            <div class="form-group row">
                <label for="notes" class="col-3 col-form-label">ملاحظات :</label>
                <div class="col-8">
                    <textarea class="form-control" name="notes" id="notes"></textarea>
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
</script>
