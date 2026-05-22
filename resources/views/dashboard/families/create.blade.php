@extends('layouts.app')

@section('bar-title')
    إضافة أسرة
@endsection

@section('page-title')
    إضافة أسرة
@endsection

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="container-fluid px-1">
            <div class="card card-custom gutter-b">

                {{-- Header --}}
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            إضافة أسرة جديدة
                            <span class="d-block text-muted pt-2 font-size-sm">
                                إدخال وتوثيق بيانات الأسرة
                            </span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('families.index') }}" class="btn btn-light-primary">رجوع</a>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    <form method="post" action="{{ route('families.store') }}" class="ajaxForm"
                        enctype="multipart/form-data">
                        @csrf

                        {{-- رب الأسرة --}}
                        <h5 class="mb-3 text-primary">بيانات رب الأسرة</h5>

                        <div class="form-group row">
                            <div class="col-lg-4">
                                <input class="form-control" name="name" placeholder="اسم رب الأسرة الكامل">
                            </div>
                            <div class="col-lg-4">
                                <input class="form-control" name="phone" placeholder="590000000">
                            </div>
                            <div class="col-lg-4">
                                <input class="form-control" name="id_number" placeholder="رقم الهوية">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <div class="col-lg-3">
                                <input class="form-control" id="family_member" readonly name="family_member"
                                    placeholder="عدد أفراد الأسرة (يحسب تلقائيًا)">
                            </div>
                        </div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- الحالة الإنسانية --}}
                        <h5 class="mb-3 text-primary">الحالة الإنسانية</h5>

                        <div class="form-group row">
                            <label class="col-3 col-form-label">الحالة الإنسانية :</label>
                            <div class="col-8">
                                <select name="humanitarian_status" class="form-control">
                                    <option value="">غير محدد</option>
                                    <option value="displaced">نازح</option>
                                    <option value="partially_damaged">ضرر جزئي</option>
                                    <option value="fully_damaged">ضرر كلي</option>
                                    <option value="martyrs_family">أسرة شهيد</option>
                                    <option value="lost_breadwinner">فاقد معيل</option>
                                    <option value="other">أخرى</option>
                                </select>
                            </div>
                        </div>
                        <br>

                        <div class="form-group row">
                            <label class="col-3 col-form-label">درجة الاحتياج :</label>
                            <div class="col-8">
                                <select name="need_level" class="form-control">
                                    <option value="">غير محدد</option>
                                    <option value="high">عالي</option>
                                    <option value="medium">متوسط</option>
                                    <option value="low">منخفض</option>
                                </select>
                            </div>
                        </div>

                        {{-- </div> --}}

                        <div class="separator separator-dashed my-5"></div>

                        {{-- السكن --}}
                        <h5 class="mb-3 text-primary">السكن والنزوح</h5>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <input class="form-control" name="previous_address" placeholder="عنوان السكن السابق">
                            </div>
                            <div class="col-lg-6">
                                <input class="form-control" name="current_address" placeholder="عنوان السكن الحالي">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <div class="col-lg-4">
                                <select class="form-control" name="housing_type">
                                    <option disabled selected>نوع السكن</option>
                                    <option value="">غير محدد</option>
                                    <option value="tent">خيمة</option>
                                    <option value="apartment">شقة</option>
                                    <option value="barracks">بركس</option>
                                    <option value="farm_room">غرفة / حمام زراعي</option>
                                    <option value="other"> أخرى  </option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <select class="form-control" name="housing_status">
                                    <option disabled selected>حالة السكن</option>
                                    <option value="">غير محدد</option>
                                    <option value="good">جيد</option>
                                    <option value="medium">متوسط</option>
                                    <option value="poor">سيئ</option>
                                    <option value="uninhabitable">غير صالح للسكن</option>
                                </select>
                            </div>
                            <div class="col-lg-4">
                                <input class="form-control" name="displacement_count" type="number" min="0"
                                    placeholder="عدد مرات النزوح">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <div class="col-lg-6">
                                <select class="form-control" name="camp_id">
                                    <option value="">اختر المخيم</option>
                                    @foreach ($camps as $camp)
                                        <option value="{{ $camp->id }}">{{ $camp->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- الاحتياجات الخاصة --}}
                        <h5 class="mb-3 text-primary">الاحتياجات الخاصة</h5>

                        <div class="form-group row">
                            <div class="col-lg-3">
                                <select class="form-control" name="has_special_needs" id="has_special_needs">
                                    <option disabled selected>هل يوجد حالات خاصة؟</option>
                                    <option value="no">لا</option>
                                    <option value="yes">نعم</option>
                                </select>
                            </div>
                            <div class="col-lg-3" id="special_needs_section" style="display:none">
                                <input class="form-control" name="special_needs_count" id="special_needs_count"
                                    placeholder="عدد الحالات">
                            </div>
                        </div>

                        <div id="special_needs_container"></div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- الزوجات --}}
                        <h5 class="mb-3 text-primary">الزوجات</h5>

                        <div class="form-group row">
                            <div class="col-lg-3">
                                <input type="number" min="0" class="form-control" id="wives_count"
                                    placeholder="عدد الزوجات" max="4">
                            </div>
                        </div>

                        <div id="wives_container"></div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- الأبناء --}}
                        <h5 class="mb-3 text-primary">الأبناء</h5>

                        <div class="form-group row">
                            <div class="col-lg-3">
                                <input type="number" min="0" class="form-control" id="children_count"
                                    placeholder="عدد الأبناء">
                            </div>
                        </div>

                        <div id="children_container"></div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- أفراد إضافيون --}}
                        <h5 class="mb-3 text-primary">أفراد إضافيون</h5>

                        <div class="form-group row">
                            <div class="col-lg-3">
                                <input type="number" min="0" class="form-control" id="extra_members_count"
                                    placeholder="عدد الأفراد الإضافيين">
                            </div>
                        </div>

                        <div id="extra_members_container"></div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- الدخل --}}
                        <h5 class="mb-3 text-primary">الدخل</h5>

                        <div class="form-group row">
                            <div class="col-lg-3">
                                <select class="form-control" name="has_income" id="has_income">
                                    <option value="">غير محدد</option>
                                    <option value="no">لا</option>
                                    <option value="yes">نعم</option>
                                </select>
                            </div>
                            <div class="col-lg-3" id="income_amount_section" style="display:none">
                                <input type="number" name="income_amount" class="form-control"
                                    placeholder="قيمة الدخل">
                            </div>
                        </div>

                        <div class="separator separator-dashed my-5"></div>

                        {{-- ملاحظات --}}
                        <h5 class="mb-3 text-primary">ملاحظات</h5>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <textarea class="form-control" name="notes" rows="3" placeholder="أي ملاحظات إضافية عن الأسرة"></textarea>
                            </div>
                        </div>

                        <div class="separator separator-dashed my-5"></div>

                        <h5 class="mb-3 text-primary">صورة الهوية رب الاسرة</h5>

                        <div class="form-group row">
                            <div class="col-lg-6">
                                <input class="form-control" name="image" type="file">
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="card-footer text-end mt-5">
                            <button type="submit" class="btn btn-primary">حفظ البيانات</button>
                            <a href="{{ route('families.index') }}" class="btn btn-secondary">إلغاء</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        // الزوجات
        document.getElementById('wives_count').addEventListener('input', function() {

            if (this.value > 4) {
                this.value = 4;

                ShowMessage(
                    'الحد الأقصى لعدد الزوجات هو 4',
                    'warning',
                    'تنبيه'
                );
            }

            let count = parseInt(this.value) || 0;
            let container = document.getElementById('wives_container');
            container.innerHTML = '';

            for (let i = 1; i <= count; i++) {
                container.innerHTML += `
            <div class="border rounded p-3 mb-3">
                <h6 class="fw-bold">زوجة ${i}</h6>

                <input class="form-control mb-2"
                       name="wives[${i}][name]"
                       placeholder="اسم الزوجة">

                <input class="form-control mb-2"
                       name="wives[${i}][id_number]"
                       placeholder="رقم الهوية">

                <input class="form-control"
                       type="date"
                       name="wives[${i}][birth_date]">
            </div>
        `;
            }

        });


        // الأبناء
        document.getElementById('children_count').addEventListener('input', function() {
            let container = document.getElementById('children_container');
            container.innerHTML = '';
            for (let i = 1; i <= this.value; i++) {
                container.innerHTML += `
                <hr>
                <h6>بيانات الابن ${i}</h6>
                <input class="form-control mb-2" name="children[${i}][name]" placeholder="الاسم">
                <input class="form-control mb-2" name="children[${i}][id_number]" placeholder="رقم الهوية">
                <input class="form-control mb-2" type="date" name="children[${i}][birth_date]">
                <select class="form-control mb-2" name="children[${i}][gender]">
                    <option value="male">ذكر</option>
                    <option value="female">أنثى</option>
                </select>
            `;
            }
            updateFamilyMemberCount();
        });

        // أفراد إضافيون
        document.getElementById('extra_members_count').addEventListener('input', function() {
            let container = document.getElementById('extra_members_container');
            container.innerHTML = '';
            for (let i = 1; i <= this.value; i++) {
                container.innerHTML += `
                <hr>
                <h6>بيانات الفرد الإضافي ${i}</h6>
                <input class="form-control mb-2" name="extra_members[${i}][name]" placeholder="الاسم الكامل">
                <input class="form-control mb-2" name="extra_members[${i}][id_number]" placeholder="رقم الهوية">
                <input class="form-control mb-2" type="date" name="extra_members[${i}][birth_date]">
                <select class="form-control mb-2" name="extra_members[${i}][reason]">
                    <option value="orphan">يتيم</option>
                    <option value="relative">قريب</option>
                    <option value="other">أخرى</option>
                </select>
            `;
            }
            updateFamilyMemberCount();
        });

        // الدخل
        document.getElementById('has_income').addEventListener('change', function() {
            document.getElementById('income_amount_section').style.display =
                this.value === 'yes' ? 'flex' : 'none';
        });

        // حساب عدد أفراد الأسرة
        function updateFamilyMemberCount() {
            let total = 1;
            total += parseInt(document.getElementById('wives_count').value || 0);
            total += parseInt(document.getElementById('children_count').value || 0);
            total += parseInt(document.getElementById('extra_members_count').value || 0);
            document.getElementById('family_member').value = total;
        }
    </script>

    <script>
        document.getElementById('has_special_needs').addEventListener('change', function() {
            document.getElementById('special_needs_section').style.display =
                this.value === 'yes' ? 'block' : 'none';
        });

        document.getElementById('special_needs_count')?.addEventListener('input', function() {
            let container = document.getElementById('special_needs_container');
            container.innerHTML = '';

            for (let i = 1; i <= this.value; i++) {
                container.innerHTML += `
            <hr>
            <h6>حالة خاصة ${i}</h6>
            <select class="form-control mb-2" name="special_needs[${i}][type]">
                <option disabled selected>نوع الحالة</option>
                <option value="disability">إعاقة</option>
                <option value="chronic_disease">مرض مزمن</option>
                <option value="elderly">كبير سن</option>
                <option value="infant">طفل رضيع</option>
            </select>
        `;
            }
        });
    </script>

    <script>
        PageLoadMethods();
    </script>
@endsection
