@extends('layouts.app')

@section('bar-title', 'تعديل أسرة')
@section('page-title', 'تعديل أسرة')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid">
        <div class="container-fluid px-1">
            <div class="card card-custom gutter-b">

                {{-- Header --}}
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            تعديل بيانات الأسرة
                            <span class="d-block text-muted pt-2 font-size-sm">
                                تحديث وتعديل بيانات الأسرة
                            </span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <a href="{{ route('families.index') }}" class="btn btn-light-primary">رجوع</a>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body">
                    <form method="post" action="{{ route('families.update', $family->id) }}" enctype="multipart/form-data"
                        class="ajaxForm" data-no-reset="true">
                        @csrf

                        {{-- <input type="hidden" name="_method" value="PUT"> --}}

                        {{-- ===== بيانات رب الأسرة ===== --}}
                        <h5 class="mb-4 text-primary">بيانات رب الأسرة</h5>
                        <div class="alert alert-light-warning">
                            ⚠️ ملاحظة: لا يمكن تعديل عدد الزوجات أو الأبناء من هذه الشاشة.
                        </div>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">الاسم</label>
                            <div class="col-lg-6">
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $family->name) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">رقم الهاتف</label>
                            <div class="col-lg-6">
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $family->phone) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">رقم الهوية</label>
                            <div class="col-lg-6">
                                <input type="text" name="id_number" class="form-control"
                                    value="{{ old('id_number', $family->id_number) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">عدد أفراد الأسرة</label>
                            <div class="col-lg-3">
                                <input type="number" name="family_member" class="form-control" readonly
                                    value="{{ $family->family_member }}">
                            </div>
                        </div>

                        <div class="separator my-6"></div>

                        {{-- ===== الحالة الإنسانية ===== --}}
                        <h5 class="mb-4 text-primary">الحالة الإنسانية</h5>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">نوع الحالة</label>
                            <div class="col-lg-6">
                                <select name="humanitarian_status" class="form-control">
                                    @foreach (['displaced' => 'نازحة', 'partially_damaged' => 'متضررة جزئيًا', 'fully_damaged' => 'متضررة كليًا', 'martyrs_family' => 'أسرة شهداء', 'lost_breadwinner' => 'فقدان معيل'] as $k => $v)
                                        <option value="{{ $k }}" @selected(old('humanitarian_status', $family->humanitarian_status) === $k)>
                                            {{ $v }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">درجة الاحتياج</label>
                            <div class="col-lg-3">
                                <select name="need_level" class="form-control">
                                    @foreach (['high' => 'عالية', 'medium' => 'متوسطة', 'low' => 'منخفضة'] as $k => $v)
                                        <option value="{{ $k }}" @selected(old('need_level', $family->need_level) === $k)>
                                            {{ $v }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="separator my-6"></div>

                        {{-- ===== السكن ===== --}}
                        <h5 class="mb-4 text-primary">السكن والنزوح</h5>

                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label">العنوان السابق</label>
                            <div class="col-lg-6">
                                <input type="text" name="previous_address" class="form-control"
                                    value="{{ old('previous_address', $family->previous_address) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">العنوان الحالي</label>
                            <div class="col-lg-6">
                                <input type="text" name="current_address" class="form-control"
                                    value="{{ old('current_address', $family->current_address) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">نوع السكن</label>
                            <div class="col-lg-6">
                                <select name="housing_type" class="form-control">
                                    @foreach (['tent' => 'خيمة', 'apartment' => 'شقة', 'barracks' => 'بركس', 'farm_room' => 'غرفة/حمام زراعي'] as $k => $v)
                                        <option value="{{ $k }}" @selected(old('housing_type', $family->housing_type) === $k)>
                                            {{ $v }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">حالة السكن</label>
                            <div class="col-lg-6">
                                <select name="housing_status" class="form-control">
                                    @foreach (['good' => 'جيد', 'medium' => 'متوسط', 'poor' => 'سيئ', 'uninhabitable' => 'غير صالح'] as $k => $v)
                                        <option value="{{ $k }}" @selected(old('housing_status', $family->housing_status) === $k)>
                                            {{ $v }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">عدد مرات النزوح</label>
                            <div class="col-lg-3">
                                <input type="number" name="displacement_count" class="form-control"
                                    value="{{ old('displacement_count', $family->displacement_count) }}">
                            </div>
                        </div>

                        <div class="form-group row mt-3">
                            <label class="col-lg-3 col-form-label">المخيم</label>
                            <div class="col-lg-6">
                                <select name="camp_id" class="form-control">
                                    @foreach ($camps as $camp)
                                        <option value="{{ $camp->id }}" @selected(old('camp_id', $family->camp_id) == $camp->id)>
                                            {{ $camp->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="separator my-6"></div>

                        {{-- ===== الصورة ===== --}}
                        <h5 class="mb-4 text-primary">صورة رب الأسرة</h5>

                        @if ($family->image)
                            <div class="mb-3">
                                <img src="{{ asset('images/admin/families/' . $family->image) }}" class="img-thumbnail"
                                    style="width:140px;height:auto">
                            </div>
                        @endif

                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">في حال عدم اختيار صورة، سيتم الاحتفاظ بالصورة الحالية</small>


                        <div class="separator my-6"></div>

                        {{-- ===== الملاحظات ===== --}}
                        <h5 class="mb-4 text-primary">ملاحظات</h5>

                        <textarea name="notes" class="form-control" rows="4">
{{ old('notes', $family->notes) }}
                    </textarea>

                        {{-- ===== Actions ===== --}}
                        <div class="card-footer text-end mt-6">
                            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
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
        PageLoadMethods();
    </script>
@endsection
