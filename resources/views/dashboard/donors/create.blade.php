<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('donors.store') }}" class="ajaxForm">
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
                <label for="contact_phone" class="col-3 col-form-label">رقم التواصل :</label>
                <div class="col-8">
                    <input class="form-control" name="contact_phone" id="contact_phone" type="text"
                        autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="address" class="col-3 col-form-label">العنوان :</label>
                <div class="col-8">
                    <input class="form-control" name="address" id="address" type="text" autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="city" class="col-3 col-form-label">المدينة/المنطقة :</label>
                <div class="col-8">
                    <select name="city[]" class="select2" multiple >
                            <option></option> <!-- مهم لعرض الـ placeholder -->

                        <option value="1">Select 1</option>
                        <option value="2">Select 2</option>
                        <option value="3">Select 3</option>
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
