<div class="row">
    <div class="col-sm-12">
        <form method="post" action="{{route("campaign_deliveries.store", $campaign->id)}}" class="ajaxForm"
            enctype="multipart/form-data">
            {{ csrf_field() }}
           <div class="row g-4">
            <input type="hidden" name="family_id" value="{{$family->id}}">
            <input type="hidden" name="campaign_id" value="{{$campaign->id}}">

                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">أسم العائلة</div>
                        <div class="fs-6">{{ $family->name }}</div>

                    </div>
                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">العنوان</div>
                        <div class="fs-6">{{ $camp->name }}</div>

                    </div>

                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">الهاتف</div>
                        <div class="fs-6">{{ $family->phone }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">رقم الهوية</div>
                        <div class="fs-6">{{ $family->id_number }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">عدد أفراد الأسرة</div>
                        <div class="fs-6">{{ $family->family_member }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="fw-semibold text-gray-600 mb-1">العنوان</div>
                        <div class="fs-6">{{ $family->address }}</div>
                    </div>

                </div>
                <div class="separator my-3"></div>

            <div class="form-group row">
                <label for="status" class="col-3 col-form-label">حالة التسليم:</label>
                <div class="col-8">
                    <select class="form-control" id="status" name="status">
                        <option disabled selected>الحالة</option>
                        <option value="completed">تم التسليم</option>
                        <option value="incomplete">لم يتم التسليم</option>
                    </select>
                </div>
            </div>

            <br>
            <div class="form-group row">
                <label for="description" class="col-3 col-form-label">الوصف:</label>
                <div class="col-8">
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
            </div>


            <br>
            <div class="form-group row">
                <label for="image" class="col-3 col-form-label">توثيق الإستلام:</label>
                <div class="col-8">
                    <input class="form-control" name="image" id="image" type="file">
                </div>
            </div>

            <div id="imagePreviewWrap" class="mt-3 d-none">
                <img id="imagePreview" alt="معاينة الصورة" class="preview-img" />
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
</script>



@include('layouts.image_preview')

