<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{ route('campaigns.store') }}" class="ajaxForm">
            {{ csrf_field() }}
            <div class="form-group row">
                <label for="title" class="col-3 col-form-label">اسم الحملة:</label>
                <div class="col-8">
                    <input class="form-control" id="title" name="title" type="text" autocomplete="off">
                </div>
            </div>
            <br>

            <div class="form-group row">
                <label for="camp_id" class="col-3 col-form-label">المخيم:</label>
                <div class="col-8">
                    <select class="form-control" id="camp_id" name="camp_id">
                        <option disabled selected>المخيم</option>
                        @foreach ($camps as $camp)
                            <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-12" id="familiy_quantity_container">
                    <!-- القيمة رح تنعرض هنا -->
                </div>
            </div>

            <br>



            <div class="form-group row">
                <label for="category_id" class="col-3 col-form-label">الفئة:</label>
                <div class="col-8">
                    <select class="form-control" id="category_id" name="category_id">
                        <option disabled selected>اختيار الفئة المراد توزيعها</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <br>

            <div id="category_quantity_container"></div>

            <div class="form-group row">
                <label for="giving_id" class="col-3 col-form-label">الفئة:</label>

                <div class="col-8">

                    <select name="giving_id" id="giving_id" class="form-control">
                        <option value="">-- اختر مصدر العطاء --</option>
                    </select>
                </div>
            </div>

            <br>

            <div class="form-group row">
                <div class="col-12" id="category_quantity_container">
                    <!-- القيمة رح تنعرض هنا -->
                </div>
            </div>
            <br>
            <div class="form-group row">
                <label for="title" class="col-3 col-form-label">الكمية:</label>
                <div class="col-8">
                    <input class="form-control" id="quantity" name="quantity" type="number" autocomplete="off">
                </div>
            </div>


            <br>

            <div class="form-group row">
                <label for="description" class="col-3 col-form-label">الوصف:</label>
                <div class="col-8">
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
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

        // 🔥 preview الصور
        $(document).on('change', '#imagesInput', function() {

            let preview = $('#preview');
            preview.html('');

            let files = this.files;

            if (files.length > 10) {
                toastr.error('مسموح فقط 10 صور');
                this.value = '';
                return;
            }

            $.each(files, function(i, file) {

                let reader = new FileReader();

                reader.onload = function(e) {
                    preview.append(`
            <div class="col-md-3 mb-2">
              <img src="${e.target.result}"
                   class="w-100 rounded"
                   style="height:100px; object-fit:cover;">
            </div>
          `);
                };

                reader.readAsDataURL(file);
            });

        });

        // 🔥 رفع الصور (نفس أسلوب مشروعك)
        $(document).on('submit', '#uploadForm', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('document_delevery.store') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function(response) {

                    if (response.status == 1) {
                        toastr.success(response.msg);

                        $('#uploadModal').modal('hide');

                        // تحديث الصفحة
                        setTimeout(function() {
                            location.reload();
                        }, 800);

                    } else {
                        toastr.error(response.msg);
                    }
                },

                error: function(xhr) {
                    toastr.error('خطأ بالسيرفر');
                }
            });
        });

    });
</script>
