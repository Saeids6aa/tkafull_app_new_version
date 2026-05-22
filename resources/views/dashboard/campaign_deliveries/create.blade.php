<div class="modal fade" id="deliveryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    تسليم الطرد
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>


            <div class="modal-body">

                <div class="row">
                    <div class="col-sm-12">

                        <form method="post" action="{{ route('family.distribution.store') }}" class="ajaxForm"
                            enctype="multipart/form-data">

                            {{ csrf_field() }}

                            <input type="hidden" name="family_id" value="{{ $family->id }}">
                            <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

                            <div class="row g-4">

                                <div class="col-md-6">
                                    <div class="fw-semibold text-gray-600 mb-1">اسم العائلة</div>
                                    <div class="fs-6">{{ $family->name }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="fw-semibold text-gray-600 mb-1">المخيم</div>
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
                                    <div class="fs-6">{{ $family->current_address }}</div>
                                </div>

                            </div>

                            <div class="separator my-3"></div>

                            <div class="form-group row">
                                <label class="col-3 col-form-label">حالة التسليم:</label>
                                <div class="col-8">
                                    <select class="form-control" name="status">
                                        <option disabled selected>الحالة</option>
                                        <option value="completed">تم التسليم</option>
                                        <option value="incomplete">لم يتم التسليم</option>
                                    </select>
                                </div>
                            </div>

                            <br>

                            <div class="form-group row">
                                <label class="col-3 col-form-label">الوصف:</label>
                                <div class="col-8">
                                    <textarea class="form-control" name="description" rows="3"></textarea>
                                </div>
                            </div>

                            <br>

                            <div class="form-group row">
                                <label class="col-3 col-form-label">توثيق الاستلام:</label>
                                <div class="col-8">
                                    <input class="form-control" name="image" type="file">
                                </div>
                            </div>

                            <div id="imagePreviewWrap" class="mt-3 d-none">
                                <img id="imagePreview" class="preview-img" />
                            </div>

                    </div>
                </div>

            </div>


            <div class="modal-footer">

                <button type="submit" class="btn btn-primary">
                    حفظ
                </button>

                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    إلغاء
                </button>

            </div>

            </form>

        </div>
    </div>
</div>
