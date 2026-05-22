<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <title>إرسال الشكاوى | تكافل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('backend/assets/plugins/global/plugins.bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.bundle.css') }}">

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
        }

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

        .btn {
            border-radius: 12px;
            font-weight: 800;
        }

        .btn-primary {
            background: var(--brand-primary);
            border-color: var(--brand-primary);
        }

        .btn-primary:hover {
            background: #16545D;
            border-color: #16545D;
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
                padding-block: .85rem;
            }

            .container-xxl {
                padding-inline: 1rem;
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

<body class="app-blank">

    {{-- شريط علوي --}}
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

    {{-- المحتوى --}}
    <main class="container-xxl ">
        <div class="form-container w-100">
            <div class="hero-bg p-3 p-md-5">
                <div class="card auth-card p-3 p-md-5">

                    <h3 class="fw-black mb-2 auth-title">إرسال شكوى</h3>
                    <p class="muted mb-4 mb-md-5">املأ البيانات التالية وسيتم التواصل معك عند المعالجة.</p>

                    <form id="complaintForm" method="POST" action="{{ route('complaints.store') }}"
                        enctype="multipart/form-data" novalidate>
                        @csrf

                        <div class="form-section">
                            <label for="person_name" class="form-label fw-bold">الاسم الكامل</label>
                            <input id="person_name" type="text" name="person_name" value="{{ old('person_name') }}"
                                class="form-control @error('person_name') is-invalid @enderror" required minlength="2"
                                maxlength="255" placeholder="اكتب اسمك هنا">
                            @error('person_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section">
                            <label for="phone" class="form-label fw-bold">رقم الهاتف</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="la la-phone"></i></span>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                    class="form-control @error('phone') is-invalid @enderror" required maxlength="20"
                                    inputmode="tel" placeholder="05xxxxxxxx">
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section">
                            <label for="title" class="form-label fw-bold">العنوان</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}"
                                class="form-control @error('title') is-invalid @enderror" required minlength="3"
                                maxlength="255" placeholder="عنوان موجز للطلب">
                            @error('title')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section">
                            <div class="d-flex align-items-center justify-content-between">
                                <label for="description" class="form-label fw-bold mb-0">الوصف</label>
                                <small class="muted"><span id="descCount">0</span>/5000</small>
                            </div>
                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" required
                                minlength="5" maxlength="5000" rows="6" placeholder="اشرح تفاصيل الطلب أو المشكلة...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-section mb-4">
                            <label for="image" class="form-label fw-bold">صورة مرفقة (اختياري)</label>
                            <input id="image" type="file" name="image"
                                class="form-control @error('image') is-invalid @enderror"
                                accept=".jpeg,.jpg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                الأنواع المسموحة: jpeg, png, jpg, gif, webp — الحجم الأقصى: 2MB.
                            </small>

                        </div>
<br>
                        <div id="imagePreviewWrap" class="mt-3">
                            <img id="imagePreview" alt="معاينة الصورة" class="preview-img">
                        </div>
<br>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">إرسال الطلب</button>
                    </form>

                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('backend/assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('backend/assets/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('backend/assets/plugins/nprogress-master/nprogress.js') }}"></script>

    <script>
        toastr.options = {
            closeButton: false,
            progressBar: true,
            positionClass: "toast-bottom-left",
            timeOut: 5000,
            preventDuplicates: true,
            newestOnTop: true,
            escapeHtml: false
        };
        @if (session('success'))
            toastr.success(@json(session('success')), "تكافل");
        @endif
        @if (session('error'))
            toastr.error(@json(session('error')), "تكافل");
        @endif
    </script>

    <script>
        (function() {
            // عداد الوصف
            const desc = document.getElementById('description');
            const counter = document.getElementById('descCount');
            const updateCounter = () => counter.textContent = (desc.value || '').length;
            if (desc && counter) {
                ['input', 'change'].forEach(ev => desc.addEventListener(ev, updateCounter));
                updateCounter();
            }

            // معاينة الصورة
            const fileInput = document.getElementById('image');
            const wrap = document.getElementById('imagePreviewWrap');
            const img = document.getElementById('imagePreview');
            const form = document.getElementById('complaintForm');

            const MAX = 2 * 1024 * 1024;
            const allowed = new Set(['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

            function clearPreview() {
                if (img) img.removeAttribute('src');
                if (wrap) wrap.classList.add('d-none');
            }

            if (fileInput && wrap && img) {
                fileInput.addEventListener('change', function() {
                    const f = this.files && this.files[0];
                    if (!f) {
                        clearPreview();
                        return;
                    }

                    if (!allowed.has(f.type)) {
                        toastr.error('نوع الملف غير مسموح. اختر JPEG/PNG/GIF/WEBP.', 'تكافل');
                        this.value = '';
                        clearPreview();
                        return;
                    }
                    if (f.size > MAX) {
                        toastr.error('حجم الصورة يتجاوز 2MB. اختر صورة أصغر.', 'تكافل');
                        this.value = '';
                        clearPreview();
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        img.src = e.target.result;
                        wrap.classList.remove('d-none');
                    };
                    reader.onerror = () => {
                        toastr.error('تعذّر قراءة الصورة.', 'تكافل');
                        this.value = '';
                        clearPreview();
                    };
                    reader.readAsDataURL(f);
                });
            }

            if (form) {
                form.addEventListener('reset', () => {
                    if (fileInput) fileInput.value = '';
                    clearPreview();
                });
            }

            // إرسال AJAX
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                form.querySelectorAll('.invalid-feedback.dynamic').forEach(el => el.remove());

                const btn = form.querySelector('[type="submit"]');
                btn.disabled = true;
                NProgress.start();

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: new FormData(form)
                    });

                    if (res.status === 422) {
                        const {
                            errors
                        } = await res.json();
                        toastr.error('تحقق من الحقول المدخلة', 'خطأ');
                        for (const name in errors) {
                            const input = form.querySelector(`[name="${name}"]`);
                            if (!input) continue;
                            input.classList.add('is-invalid');
                            let fb = document.createElement('div');
                            fb.className = 'invalid-feedback d-block dynamic';
                            fb.textContent = errors[name][0];
                            const wrap = input.closest('.form-section') || input.parentElement;
                            wrap.appendChild(fb);
                        }
                        return;
                    }

                    const data = await res.json();
                    if (data.status === 1) {
                        toastr.success(data.msg || 'تم إرسال الشكوى بنجاح', 'تكافل');
                        setTimeout(() => {
                            window.location.href = "{{ route('home') }}";
                        }, 1000);
                    } else {
                        toastr.error(data.msg || 'تعذر تنفيذ العملية', 'تكافل');
                    }
                } catch (err) {
                    toastr.error('تعذر الاتصال بالسيرفر حالياً', 'تكافل');
                } finally {
                    btn.disabled = false;
                    NProgress.done();
                }
            });
        })();
    </script>
</body>

</html>
