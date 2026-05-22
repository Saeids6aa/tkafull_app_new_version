<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('items.store') }}" class="ajaxForm">
            @csrf
            <br>
            <div class="form-group row">
                <label for="name" class="col-3 col-form-label">الاسم :</label>
                <div class="col-8">
                    <input class="form-control" name="name" id="name" type="text" autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="city" class="col-3 col-form-label">الفئة :</label>
                <div class="col-8">
                    <select name="category_id" class="form-control">
                        <option disabled selected>اختر الفئة</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <br>

            <div class="col-sm-8 offset-sm-4 pt-4">
                <button type="submit" data-refresh="true" class="btn btn-primary">حفظ</button>
                <a class="btn btn-default" data-bs-dismiss="modal">الغاء</a>
            </div>
        </form>
    </div>
</div>

<script>
    // $(function() {
    PageLoadMethods();
    // $('.select2').select2();
    // });
</script>
