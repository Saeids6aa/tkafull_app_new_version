@extends('layouts.app')

@section('title', 'No Permission')

@section('content')
<div class="d-flex flex-column flex-column-fluid">
    <div class="d-flex flex-center flex-column flex-column-fluid p-10">
        <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 600px;">
            <!-- الهيدر -->
            <div class="card-header bg-danger py-5 text-center rounded-top-4">
                <h2 class="fw-bolder text-white mb-0">
                    <i class="fas fa-ban fs-2x me-2"></i> وصول غير مصرح به
                </h2>
            </div>

            <!-- البودي -->
            <div class="card-body text-center p-10">
                <img src="{{ asset('backend/505.png') }}" alt="No Permission"
                     class="mb-5 img-fluid"
                     style="max-height: 220px; object-fit: contain;">

                <h3 class="fw-bold text-dark mb-3">عذرًا، ليست لديك الصلاحية</h3>
                <p class="fs-6 text-gray-600 mb-7">الرجاء التواصل مع الإدارة للحصول على الصلاحيات المناسبة.</p>

              
            </div>

            <!-- الفوتر -->
            <div class="card-footer text-center py-4 bg-light rounded-bottom-4">
                <span class="text-muted fs-7">© {{ date('Y') }} تطبيق تكافل</span>
            </div>
        </div>
    </div>
</div>
@endsection
