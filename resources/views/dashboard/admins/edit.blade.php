<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('admins.update', $admin->id) }}" class="ajaxForm"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="_method" value="POST">
            <br>
            <div class="form-group row">
                <label for="name" class="col-3 col-form-label">الاسم :</label>
                <div class="col-8">
                    <input class="form-control" name="name" id="name" type="text" autocomplete="off"
                        value="{{ $admin->name }}">
                </div>
            </div>
            <br>

            <div class="form-group row">
                <label for="phone" class="col-3 col-form-label">رقم الهاتف :</label>
                <div class="col-8">
                    <input class="form-control" name="phone" id="phone" type="text" autocomplete="off"
                        value="{{ $admin->phone }}">
                </div>

            </div>
            <br>
            <div class="form-group row">
                <label for="id_number" class="col-3 col-form-label">رقم الهوية :</label>
                <div class="col-8">
                    <input class="form-control" name="id_number" id="id_number" type="text" autocomplete="off"
                        value="{{ $admin->id_number }}">
                </div>
            </div>
            <br>


            <div class="form-group row">
                <label for="role" class="col-3 col-form-label">الدور :</label>
                <div class="col-8">
                    <select class="form-control" name="role" id="role">
                        <option value="super_admin" {{ $admin->role == 'super_admin' ? 'selected' : '' }}>Admin</option>
                        <option value="doner" {{ $admin->role == 'doner' ? 'selected' : '' }}>Donor</option>
                        <option value="camp_manager" {{ $admin->role == 'camp_manager' ? 'selected' : '' }}>Camp Manager
                        <option value="field_staff" {{ $admin->role == 'field_staff' ? 'selected' : '' }}>Field Staff

                        </option>
                    </select>

                </div>
            </div>

            <br>
            <div class="form-group row">
                <label for="adderss" class="col-3 col-form-label">العنوان :</label>
                <div class="col-8">
                    <input class="form-control" name="adderss" id="adderss" type="text" autocomplete="off"
                        value="{{ $admin->adderss }}">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="image" class="col-3 col-form-label">الصورة :</label>

                <div class="col-8">
                    <input class="form-control" name="image" id="image" type="file">


                </div>
                <br>
                <div id="imagePreviewWrap" class="mt-3 d-none">
                    <img id="imagePreview" alt="معاينة الصورة" class="preview-img" />
                </div>
                <br>

                <div class="col-sm-8 offset-sm-4 pt-4">
                    <button type="submit" data-refresh="true" class="btn green btn-primary">حفظ</button>
                    <a class="btn btn-default" data-bs-dismiss="modal">الغاء</a>
                </div>
        </form>
    </div>
</div>
<br>
<script>
    PageLoadMethods();
</script>

@include('layouts.image_preview')

