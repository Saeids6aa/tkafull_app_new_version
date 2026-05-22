<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('admins.store') }}" class="ajaxForm" enctype="multipart/form-data">
            {{-- {{ csrf_field() }} --}}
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
                <label for="phone" class="col-3 col-form-label">رقم الهاتف :</label>
                <div class="col-8">
                    <input class="form-control" name="phone" id="phone" type="text" autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="whatsupp_number" class="col-3 col-form-label">رقم الواتس آب :</label>
                <div class="col-8">
                    <input class="form-control" name="whatsupp_number" id="whatsupp_number" type="text" autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="id_number" class="col-3 col-form-label">رقم الهوية :</label>
                <div class="col-8">
                    <input class="form-control" name="id_number" id="id_number" type="text" autocomplete="off">
                </div>
            </div>


            <br>
            <div class="form-group row">
                <label for="role" class="col-3 col-form-label">الدور :</label>
                <div class="col-8">
                    <select class="form-control" name="role" id="role">
                        <option value="super_admin">Admin</option>
                       <option value="camp_manager">Camp Manager</option>
                        <option value="doner">doner</option>
                        <option value="field_staff">field_staff</option>
                    </select>
                </div>
            </div>

            <br>
            <div class="form-group row">
                <div class="col-12" id="doners_container">
                    <!-- القيمة رح تنعرض هنا -->
                </div>
            </div>

            <br>
            <div class="form-group row">
                <label for="password" class="col-3 col-form-label">كلمة المرور :</label>
                <div class="col-8">
                    <input class="form-control" name="password" id="password" type="password"
                        autocomplete="new-password">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="password_confirmation" class="col-3 col-form-label">تأكيد كلمة المرور :</label>
                <div class="col-8">
                    <input class="form-control" name="password_confirmation" id="password_confirmation" type="password"
                        autocomplete="new-password">
                </div>
            </div>
         <br>
            <div class="form-group row">
                <label for="adderss" class="col-3 col-form-label">العنوان :</label>
                <div class="col-8">
                    <input class="form-control" name="adderss" id="adderss" type="text" autocomplete="off">
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="image" class="col-3 col-form-label">الصورة :</label>
                <div class="col-8">
                    <input class="form-control" name="image" id="image" type="file">
                </div>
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

<script>
    PageLoadMethods();
</script>

<script>
$(document).ready(function() {

    /*
    ================================
    تغيير الدور (role)
    ================================
    */
    $(document).on('change','#role',function(){

        var role = $(this).val();

        // تفريغ الكونتينر
        $('#doners_container').html('');

        /*
        ================================
        donor
        ================================
        */
        if(role === 'doner'){

            $.ajax({
                url:'/dashboard/admins/get_doners',
                method:'GET',

                success:function(response){

                    let options = `<option value="">-- اختر المتبرع --</option>`;

                    $.each(response,function(i,doner){
                        options += `<option value="${doner.id}">${doner.name}</option>`;
                    });

                    let html = `
                        <div class="form-group row">
                            <label class="col-3 col-form-label">المتبرع :</label>
                            <div class="col-8">
                                <select class="form-control" name="donor_id">
                                    ${options}
                                </select>
                            </div>
                        </div>
                    `;

                    $('#doners_container').html(html);
                }
            });
        }

        /*
        ================================
        field_staff OR camp_manager
        ================================
        */
        if(role === 'field_staff' || role === 'camp_manager'){

            $.ajax({
                url:'/dashboard/admins/get_camps',
                method:'GET',

                success:function(response){

                    let options = `<option value="">-- اختر المخيم --</option>`;

                    $.each(response,function(i,camp){
                        options += `<option value="${camp.id}">${camp.name}</option>`;
                    });

                    let html = `
                        <div class="form-group row">
                            <label class="col-3 col-form-label">المخيم :</label>
                            <div class="col-8">
                                <select class="form-control" name="camp_id" required>
                                    ${options}
                                </select>
                            </div>
                        </div>
                    `;

                    $('#doners_container').html(html);
                }
            });
        }

    });

    /*
    ================================
    ارسال الفورم (FIX النهائي)
    ================================
    */
    $(document).on('submit','.ajaxForm', function(e) {
        e.preventDefault();

        let form = $(this);
        let formData = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,

            success: function(response) {
                console.log(response);

                // ممكن تضيف alert نجاح
                // alert(response.msg);
            },

            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    });

});
</script>
@include('layouts.image_preview')
