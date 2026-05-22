@extends('layouts.app')

@section('page-title', 'الملف الشخصي')

@section('content')
    <div class="d-flex justify-content-center align-items-center bg-light" style="min-height: 70vh;">
        <div class="card shadow-sm border-0 rounded-3 w-100" style="max-width: 800px;">

            <!-- العنوان -->
            <div class="card-header bg-white border-0 text-center">
                <h4 class="fw-bold text-dark m-8">الملف الشخصي</h4>
            </div>

            <div class="card-body p-5">
                <form method="POST" action="{{ route('profile.update', $admin->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- الصورة + الأزرار -->
                        <div class="col-md-4 text-center border-end d-flex flex-column align-items-center">
                            <img src="{{ $admin->image
                                ? asset('images/admin/admin_image/' . $admin->image)
                                : asset('backend/assets/media/avatars/blank.png') }}"
                                alt="صورة المستخدم" class="rounded-circle shadow-sm border mb-3" width="140"
                                height="140">

                            <input type="file" name="image" id="image" class="form-control mb-3">
                            <small class="text-muted d-block mb-3">الصيغ المسموحة: png, jpg, jpeg</small>
                            <div id="imagePreviewWrap" class="mt-3 d-none">
                                <img id="imagePreview" alt="معاينة الصورة" class="preview-img" />
                            </div>

                            <!-- الأزرار هنا -->
                            <div class="d-flex gap-2 ">
                                <button type="reset" class="btn btn-light border">إلغاء</button>
                                <button type="submit" class="btn btn-primary px-4"> حفظ</button>
                            </div>
                        </div>

                        <!-- البيانات -->
                        <div class="col-md-8">
                            <!-- الاسم -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">الاسم</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $admin->name) }}">
                            </div>

                            <!-- الهاتف -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">الهاتف</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $admin->phone) }}">
                            </div>

                            <!-- رقم الهوية -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">رقم الهوية</label>
                                <input type="text" name="id_number" class="form-control"
                                    value="{{ old('id_number', $admin->id_number) }}">
                            </div>

                               <div class="form-group mb-3">
                                <label class="form-label fw-bold">العنوان</label>
                                <input type="text" name="adderss" class="form-control"
                                    value="{{ old('adderss', $admin->adderss) }}">
                            </div>

                            <hr>

                            <!-- كلمة المرور الجديدة -->
                            <div class="form-group mb-3">
                                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="اتركه فارغاً إذا لا تريد تغييره">
                            </div>

                            <!-- تأكيد كلمة المرور -->
                            <div class="form-group mb-4">
                                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @include('layouts.image_preview')
<style>
    .preview-img {
  width: 140px;
  height: 140px;
  object-fit: cover;
  border-radius: 50%;   /* دائرة مثل صورة البروفايل */
  border: 3px solid #ddd;
  box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
}

#imagePreviewWrap {
  display: flex;
  justify-content: center;
  margin-top: 10px;
}

</style>
@endsection

