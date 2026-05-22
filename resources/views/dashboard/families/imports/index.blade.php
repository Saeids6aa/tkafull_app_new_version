@extends('layouts.app')

@section('bar-title', 'استيراد الأسر')
@section('page-title', 'استيراد الأسر من Excel')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid">
        <div class="container-fluid px-1">

            <div class="card card-custom gutter-b">

                {{-- Header --}}
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            استيراد بيانات الأسر
                            <span class="d-block text-muted pt-2 font-size-sm">
                                رفع ملف Excel واستيراد البيانات إلى النظام
                            </span>
                        </h3>
                    </div>
                </div>

                {{-- Body --}}
                <div class="card-body">

                    {{-- STEP 1: تحميل القالب --}}
                    {{-- <div class="card mb-7 border border-primary">
                        <div class="card-body d-flex align-items-center justify-content-between">

                            <div>
                                <h5 class="fw-bold text-primary mb-1">
                                    ① تحميل قالب Excel المعتمد
                                </h5>
                                <p class="text-muted mb-0">
                                    يجب استخدام هذا القالب فقط لضمان نجاح عملية الاستيراد
                                </p>
                            </div>

                            <a href="{{ route('families.import.template') }}" class="btn btn-outline-primary btn-lg">
                                <i class="la la-file-excel me-1"></i>
                                تحميل قالب Excel
                            </a>


                        </div>
                    </div> --}}

                    {{-- STEP 2: رفع الملف --}}
                    <div class="card">
                        <div class="card-body">

                            <h5 class="fw-bold mb-4">
                                ② رفع ملف Excel
                            </h5>

                          <form action="{{ route('families.import.upload') }}" method="POST"
    enctype="multipart/form-data" class="ajaxForm" data-no-reset="true">

    @csrf

    <!-- 🔥 اختيار المخيم -->
    <div class="form-group row mb-4">
        <label class="col-lg-3 col-form-label">
            المخيم
        </label>
        <div class="col-lg-6">
            <select name="camp_id" class="form-control" required>
                <option value="">-- اختر المخيم --</option>

                @foreach($camps as $camp)
                    <option value="{{ $camp->id }}">
                        {{ $camp->name }}
                    </option>
                @endforeach

            </select>

            <small class="form-text text-muted">
                يجب اختيار المخيم قبل رفع الملف
            </small>
        </div>
    </div>

    <!-- 📂 رفع الملف -->
    <div class="form-group row mb-4">
        <label class="col-lg-3 col-form-label">
            ملف Excel
        </label>
        <div class="col-lg-6">
            <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>

            <small class="form-text text-muted">
                الصيغ المدعومة: xlsx, xls
            </small>
        </div>
    </div>

    <!-- 🚀 زر الرفع -->
    <div class="mt-6">
        <button type="submit" class="btn btn-success btn-lg" id="uploadBtn">
            <i class="la la-upload me-1"></i>
            رفع الملف
        </button>
    </div>

</form>
                            <div class="alert alert-light mt-6 mb-0">
                                <i class="la la-info-circle text-primary"></i>
                                سيتم إنشاء تقرير مفصل بعد الاستيراد يوضح:
                                عدد السجلات المستوردة، المرفوضة، وأسباب الرفض
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection

@section('script')
    <script>
        PageLoadMethods();

        // UX صغير: تعطيل زر الرفع إذا ما في ملف
        const fileInput = document.querySelector('input[type="file"]');
        const uploadBtn = document.getElementById('uploadBtn');

        if (uploadBtn) uploadBtn.disabled = true;

        fileInput?.addEventListener('change', function() {
            uploadBtn.disabled = !this.value;
        });
    </script>
@endsection
