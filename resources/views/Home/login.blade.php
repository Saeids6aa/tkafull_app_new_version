<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <title>تسجيل الدخول | تكافل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
<link rel="icon" type="image/png" href="{{ asset('backend/assets/local_data/logo/Logo-tkafuul.png') }}"/>

    <!-- Metronic / Bootstrap -->
    <link href="{{ asset('backend/assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('backend/assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

   <style>
    :root {
        --brand-primary: #1E6B77;
        --brand-primary-rgb: 30, 107, 119;
        --brand-success: #2E7D4F;
        --brand-warning: #F2A500;
        --brand-info: #2FA6B1;
        --brand-ink: #0E3742;
        --brand-muted: #6B7280;
        --brand-surface: #f5f8fa;
        --brand-hero: #eef7f9;
        --bs-primary: var(--brand-primary);
        --bs-primary-rgb: var(--brand-primary-rgb);
        --bs-body-color: var(--brand-ink);
        --bs-body-bg: var(--brand-surface);
    }

    body {
        background: var(--brand-surface);
        font-family: 'Tajawal', sans-serif;
        overflow-x: hidden;
    }

    /* Navbar */
    .brand-navbar {
        background: rgba(255, 255, 255, .92);
        backdrop-filter: blur(6px);
        border-bottom: 1px solid rgba(var(--brand-primary-rgb), .08);
    }
    .brand-navbar .app-name {
        font-weight: 900;
        color: var(--brand-primary);
    }
    .brand-logo {
        height: 44px;
        width: auto;
        object-fit: contain;
    }

    /* Login Card */
    .login-card {
        max-width: 460px;
        margin: auto;
        border-radius: 18px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .12);
        background: #fff;
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.8s ease forwards;
    }
    .login-card .card-body {
        padding: 2.5rem;
    }

    /* زر */
    .btn {
        border-radius: 12px;
        font-weight: 800;
    }
    .btn-primary {
        background: var(--brand-primary);
        border-color: var(--brand-primary);
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: #16545D;
        border-color: #16545D;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(22, 84, 93, 0.4);
    }

    /* Animations */
    .logo {
        animation: fadeIn 1.2s ease forwards, bounce 2s infinite 2s;
    }
    @keyframes fadeInUp {
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.8); }
        to   { opacity: 1; transform: scale(1); }
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    /* Footer Fade In */
    .footer {
        opacity: 0;
        animation: fadeIn 1.2s ease forwards 1s;
    }

    /* Hero Card (المساحة الكلية) */
    .hero-card {
        padding-top: 100px; /* مسافة تحت النافبار */
        padding-bottom: 40px; /* مسافة للزر تحت */
        min-height: calc(100vh - 120px);
    }

    /* Auth / Forms */
    .auth-wrap {
        min-height: calc(100vh - 74px);
        display: flex;
        align-items: center;
        padding-block: 2rem;
    }
    .form-container {
        width: 100%;
        max-width: 760px;
        margin-inline: auto;
        padding: 0 1rem;
    }
    .auth-card {
        background: #fff;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, .06);
    }
    .hero-bg {
        background: linear-gradient(135deg, var(--brand-hero) 0%, #eaf3f5 100%);
        border-radius: 22px;
        box-shadow: 0 18px 40px rgba(0, 0, 0, .06);
    }
    .muted {
        color: var(--brand-muted);
    }
    .form-control {
        padding: .95rem 1rem;
    }
    .input-group-text {
        padding-inline: .9rem;
    }
    .form-section {
        margin-bottom: 1.25rem;
    }
    .preview-img {
        width: 100%;
        max-width: 320px;
        height: auto;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
        border-radius: .75rem;
    }
    #imagePreviewWrap {
        display: flex;
        justify-content: center;
    }

    /* 📱 الموبايل */
    @media (max-width: 767.98px) {
        .form-container {
            max-width: 100%;
            padding: 0 0.75rem;
        }
        .auth-card,
        .hero-bg {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
        }
        .auth-card {
            padding: 1rem !important;
        }
        .brand-logo {
            height: 38px;
        }
        .auth-title {
            font-size: 1.25rem;
        }
        .muted {
            font-size: .95rem;
        }
        .form-control {
            min-height: 48px;
        }
        .btn-lg {
            min-height: 50px;
            font-size: 1rem;
            padding-block: .85rem;
        }
        .container-xxl {
            padding-inline: 1rem;
        }
        .login-card {
            margin-bottom: 2rem;
        }
    }

    /* 💻 التابلت */
    @media (min-width: 768px) and (max-width: 1199.98px) {
        .form-container {
            max-width: 90%;
        }
    }

    /* 🖥️ الديسكتوب */
    @media (min-width:1200px) {
        .auth-card {
            padding: 2.25rem !important;
        }
    }
</style>

</head>

<body>
<nav class="navbar brand-navbar">
    <div class="container-xxl d-flex align-items-center justify-content-between py-3">

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none">
                <img class="brand-logo" src="{{ asset('backend/assets/local_data/logo/Logo-tkafuul.png') }}" alt="Takaful App">
                <div class="d-flex flex-column">
                    <span class="app-name fs-4">تكافل</span>
                    <span class="muted">Takaful App</span>
                </div>
            </a>
        </div>

        <div class="d-none d-md-flex align-items-center gap-3">
            <a href="{{ route('home') }}" class="btn btn-light btn-sm">الصفحة الرئيسية</a>
        </div>
    </div>
</nav>

<div class="d-flex flex-column flex-root">
    <div class="d-flex flex-center flex-column flex-column-fluid p-10 hero-card">


        <!-- Card -->
        <div class="card login-card w-100">
            <div class="card-body">

                <!-- Logo -->
                <div class="mb-8 text-center">
                    <img alt="Logo" src="{{ asset('backend/assets/local_data/logo/Logo-tkafuul.png') }}"
                         class="h-90px logo" />
                    <h3 class="mt-4 fw-bolder text-primary">تطبيق تكافل</h3>
                </div>

                <!-- Form -->
                <form class="form w-100" method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-bold">رقم الهوية</label>
                        <input class="form-control form-control-lg" type="text" name="id_number" required autofocus />
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">كلمة المرور</label>
                        <input class="form-control form-control-lg" type="password" name="password" required />
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-lg btn-primary fw-bolder">تسجيل الدخول</button>
                    </div>
                </form>
            </div>


        </div>
@if ($errors->any())
    <div id="errorAlert" class="alert alert-danger d-flex align-items-س p-3 mb-4 rounded-3 shadow-sm w-100" style="max-width:460px;">
        <i class="bi bi-exclamation-triangle-fill fs-3 me-3"></i>
        <div>
            @foreach ($errors->all() as $error)
                <div class="fw-bold">{{ $error }}</div>
            @endforeach
        </div>
    </div>

    <script>
        setTimeout(() => {
            const alertBox = document.getElementById('errorAlert');
            if (alertBox) {
                alertBox.style.transition = 'opacity 0.6s ease';
                alertBox.style.opacity = '0';
                setTimeout(() => alertBox.remove(), 600);
            }
        }, 1000);
    </script>
@endif

        <!-- Footer -->
        <div class="mt-10 text-center text-muted fs-7 footer">
            © {{ date('Y') }} تكافل. جميع الحقوق محفوظة.
        </div>
    </div>
</div>

</body>
</html>
