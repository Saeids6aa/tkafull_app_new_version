<link rel="stylesheet" href="{{ asset('backend/assets/plugins/global/plugins.bundle.rtl.css') }}" />
<link rel="stylesheet" href="{{ asset('backend/assets/css/style.bundle.rtl.css') }}" />

<link href="{{ asset('backend/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet" />
<link href="{{ asset('backend/assets/plugins/select2/css/select2-bootstrap.min.css') }}" rel="stylesheet" />

<title>
@yield('bar-title')

</title>
<style>
    body, html {
        font-family: 'Tajawal', sans-serif !important;
    }

.select2-container .select2-selection--multiple {
    min-height: 40px !important;
    border-radius: 0.475rem !important;
    border: 1px solid #CED4DA !important;
    padding: 6px 8px !important;
}

  /* .dataTables_wrapper {
            min-height: 400px;
        } */

        .dataTables_processing {
           top: 50% !important;
    transform: translateY(-50%);
        }

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #E4E6EF !important;
    border: none !important;
    color: #3F4254 !important;
    border-radius: .475rem !important;
    padding: 4px 8px !important;
    margin-top: 4px !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    margin-left: 8px !important;
    color: #3F4254 !important;
}

.select2-container--default .select2-search--inline .select2-search__field {
    height: 24px !important;
    margin-top: 4px;
}

/* خلي placeholder وكلام Select2 يطلع يمين وبس */
.select2-selection__rendered {
    text-align: right !important;
}


/* استهداف عنصر عرض النص/Placeholder في الـ Single Select */
#Popup .select2-container--default .select2-selection--single .select2-selection__rendered {
    /* 🛑 الحل الأساسي: محاذاة لليمين وتجاهل التباعد الافتراضي */
    text-align: right !important;
    padding-right: 1.5rem !important; /* لترك مسافة جيدة من حدود اليمين */
    padding-left: 0.5rem !important; /* مسافة بسيطة من اليسار */
}

/* استهداف البحث داخل الـ Dropdown */
.select2-search__field {
    text-align: right !important;
}

/* 💡 ملاحظة: بالنسبة للـ Multiple Select، العناصر المختارة (الفقاعات) تظهر الآن على اليمين بشكل جيد. */
#globalLoader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;

    display: none;
    background: rgba(255,255,255,0.4);
    z-index: 99999;
}

.loader-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);

    width: 40px;
    height: 40px;

    border: 3px solid #e5e7eb;
    border-top: 3px solid #3b82f6;

    border-radius: 50%;
    animation: spin 0.7s linear infinite;
}

@keyframes spin {
    0% { transform: translate(-50%, -50%) rotate(0deg); }
    100% { transform: translate(-50%, -50%) rotate(360deg); }
}
.dataTables_wrapper .row {
    margin-bottom: 0 !important;
}

.dataTables_wrapper {
    margin-bottom: 0 !important;
}
</style>


