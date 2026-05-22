<div class="row">
    <div class="col-sm-12">

        <form method="post"
              action="{{ route('families.wives.store', $family->id) }}"
              class="ajaxForm">

            @csrf

            {{-- ===== العنوان ===== --}}
            <div class="mb-4">
                <h5 class="fw-bold text-primary">إضافة زوجة جديد</h5>
                <p class="text-muted mb-0">إدخال بيانات الزوجة وإضافته للأسرة</p>
            </div>

            {{-- ===== الاسم ===== --}}
            <div class="form-group row mb-3">
                <label class="col-4 col-form-label">اسم الزوجة</label>
                <div class="col-8">
                    <input type="text"
                           name="name"
                           class="form-control"
                           placeholder="اسم الزوجة"
                           autocomplete="off"
                           >
                </div>
            </div>

            {{-- ===== رقم الهوية ===== --}}
            <div class="form-group row mb-3">
                <label class="col-4 col-form-label">رقم الهوية</label>
                <div class="col-8">
                    <input type="text"
                           name="id_number"
                           class="form-control"
                           placeholder="رقم الهوية"
                           maxlength="9">
                    <small class="text-muted">اختياري – 9 أرقام</small>
                </div>
            </div>

            {{-- ===== تاريخ الميلاد ===== --}}
            <div class="form-group row mb-3">
                <label class="col-4 col-form-label">تاريخ الميلاد</label>
                <div class="col-8">
                    <input type="date"
                           name="birth_date"
                           class="form-control"
                           >
                </div>
            </div>

            {{-- ===== الأزرار ===== --}}
            <div class="text-end pt-3 border-top">
                <button type="submit"
                        class="btn btn-primary"
                        data-refresh="true">
                    حفظ
                </button>

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                    إلغاء
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    PageLoadMethods();
</script>
