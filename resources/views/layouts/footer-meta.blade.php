<script>
    var hostUrl = "assets/";
</script>

<script src="{{ asset('backend/assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('backend/assets/js/scripts.bundle.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>

<script src="{{ asset('backend/assets/js/jquery/jquery.form.min.js') }}"></script>
<script src="{{ asset('backend/assets/plugins/nprogress-master/nprogress.js') }}"></script>

<!-- أهم ملف Select2 -->
<script src="{{ asset('backend/assets/plugins/select2/js/select2.min.js') }}"></script>

<!--==========================================================
=   Select2 + Modal + Ajax System (مثل المشروع القديم)       =
===========================================================-->
<script>
    $(function() {
        $('.select2').select2()

        $(document).on("click", ".ConfirmLink", function() {
            var id = $(this).attr("data-id");
            var name = $(this).attr("data-name");
            var item = this;
            Swal.fire({
                title: 'هل انت متأكد ؟',
                text: "هل انت متاكد من الحذف " + name + " ؟",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonText: 'الغاء',
                cancelButtonColor: '#d33',
                confirmButtonText: 'نعم , احذف'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: $(item).attr('href'),
                        method: 'get',
                        success: function(response) {
                            if (response.status == 1) {
                                ShowMessage(response.msg, "success", "تكافل");
                            } else {
                                ShowMessage(response.msg, "error", "تكافل");
                            }
                            BindDataTable?.();
                        }
                    })
                }
            });
            return false;
        });
    });

    /******************************
        Loader (مثل القديم)
    *******************************/
    NProgress.start();
    window.addEventListener('load', () => NProgress.done());
    $(document).ajaxStart(() => NProgress.start());
    $(document).ajaxStop(() => NProgress.done());
    $(document).ajaxError(() => NProgress.done());


    /******************************
         Select2 System
    *******************************/
    function InitSelect2(parent = null) {
        $('.select2').select2({
            width: '100%',
            dir: 'rtl',
            placeholder: "اختر",
            dropdownParent: parent
        });
    }

    $(document).ready(function() {
        InitSelect2();
    });

    $(document).on('shown.bs.modal', '#Popup', function() {
        InitSelect2($('#Popup'));
    });


    /******************************
      فتح Popup Ajax (مثل القديم)
    *******************************/
    $(document).on("click", ".Popup", function(e) {
        e.preventDefault();

        $("#Popup .modal-title").text($(this).attr("title"));
        $("#Popup .modal-body").html("<h2 class='text-center p-5'><i class='fa fa-spinner fa-spin'></i></h2>");
        $("#Popup .modal-body").load($(this).attr("href"), function() {
            InitSelect2(); // تهيئة Select2 للمدخلات داخل المودال
        });

        $("#Popup").modal("show");
    });


    /******************************
        Ajax Form + Validation
    *******************************/
    function PageLoadMethods() {
        handleAjaxForm(".ajaxForm");
        handleAjaxForm(".ajaxFormss");

        function handleAjaxForm(selector) {

            $(selector).ajaxForm({
                beforeSubmit() {
                    $(`${selector} :submit`).prop("disabled", true)
                },

                success(json) {
                    NProgress.done(); // 🔥 حل المشكلة
                    $('#globalLoader').fadeOut(100); // 🔥 مهم

                    $(`${selector} :submit`).prop("disabled", false);

                    if (json.status == 1) {

                        ShowMessage(json.msg, "success", "تكافل");

                        // ❌ لا تعمل reset في التعديل
                        if (!$(selector).data('no-reset')) {
                            $(selector).resetForm();
                        }

                        if (json.redirect) setTimeout(() => window.location = json.redirect, 800);
                        if (json.close) $("#Popup").modal("hide");

                        if ($(`${selector} :submit`).data("refresh")) {
                            $("#Popup").modal("hide");
                            BindDataTable?.();
                            RefreshStats?.(); // 🔥 الكاردات

                        }

                    } else {
                        ShowMessage(json.msg, "error", "تكافل");
                    }
                },


                error(xhr) {
                    NProgress.done(); // 🔥 مهم
                    $('#globalLoader').fadeOut(100); // 🔥 مهم

                    $(`${selector} :submit`).prop("disabled", false);
                    let errors = "<ul>";
                    if (xhr.status == 422 && xhr.responseJSON?.errors)
                        $.each(xhr.responseJSON.errors, (k, v) => errors += `<li>${v[0]}</li>`);
                    else errors += "<li>حدث خطأ غير متوقع</li>";
                    errors += "</ul>";
                    ShowMessage(errors, "error", "تكافل");
                }
            });

        }
    }



    /******************************
        Notifications (Toastr)
    *******************************/
    function ShowMessage(msg, type = "success", title = "") {
        toastr[type](msg, title);
    }

    toastr.options = {
        positionClass: "toast-bottom-right",
        progressBar: true,
        closeButton: true,
        timeOut: 5000
    };


    /******************************
        App Theme Settings (لا تغير)
    *******************************/
    var KTAppSettings = {
        "breakpoints": {
            "sm": 576,
            "md": 768,
            "lg": 992,
            "xl": 1200,
            "xxl": 1200
        },
        "colors": {
            "theme": {
                "base": {
                    "primary": "#3699FF",
                    "success": "#1BC5BD",
                    "warning": "#FFA800",
                    "danger": "#F64E60"
                }
            },
            "gray": {
                "gray-100": "#F3F6F9",
                "gray-900": "#212121"
            }
        }
    };

    let loaderTimeout;

    $(document).ajaxStart(function() {
        loaderTimeout = setTimeout(function() {
            $('#globalLoader').fadeIn(100);
        }, 150);
    });

    $(document).ajaxStop(function() {
        clearTimeout(loaderTimeout);
        $('#globalLoader').fadeOut(100);
    });
</script>


<!--========  Modal Container  ========-->
<div id="Popup" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog w-20" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div class="row col-12 modal-title h3 fw-bold"></div>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<div id="globalLoader">
    <div class="loader-circle"></div>
</div>



@yield('script')
