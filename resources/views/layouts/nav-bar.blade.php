<div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
    <div class="d-flex align-items-stretch" id="kt_header_nav">
    </div>

    <div class="d-flex align-items-stretch flex-shrink-0 w-100 justify-content-between">

        <div class="d-flex align-items-center">
            <span class="fw-bolder fs-4 text-primary">تطبيق تكافل</span>
        </div>

        <div class="d-flex align-items-stretch flex-shrink-0">
            <div class="d-flex align-items-center ms-1 ms-lg-3" id="kt_header_user_menu_toggle">
                <div class="cursor-pointer symbol symbol-30px symbol-md-40px" data-kt-menu-trigger="click"
                    data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                    <img src="{{ auth('admin')->user()->image
                                        ? asset('images/admin/admin_image/' . auth('admin')->user()->image)
                                        : asset('backend/assets/media/avatars/blank.png') }}" alt="user" />
                </div>

                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-primary fw-bold py-4 fs-6 w-275px"
                    data-kt-menu="true">
                    <div class="menu-item px-3">
                        <div class="menu-content d-flex align-items-center px-3">

                            <div class="symbol symbol-50px me-5">

                                <img alt="Logo"
                                    src="{{ auth('admin')->user()->image
                                        ? asset('images/admin/admin_image/' . auth('admin')->user()->image)
                                        : asset('backend/assets/media/avatars/blank.png') }}"
                                    class="h-40px">
                            </div>

                            <div class="d-flex flex-column">
                                <div class="fw-bolder d-flex align-items-center fs-5">
                                    {{ auth()->guard('admin')->user()->name }}
                                    {{-- <span class="badge badge-light-success fw-bolder fs-8 px-2 py-1 ms-2">Pro</span> --}}
                                </div>
                                <a href="#"
                                    class="fw-bold text-muted text-hover-primary fs-7">{{ auth()->guard('admin')->user()->role }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="separator my-2"></div>
                    <div class="menu-item px-5">
                        <a href="{{ route('profile',auth()->guard('admin')->id()) }}" class="menu-link px-5">حسابي الشخصي</a>
                    </div>
                    <div class="menu-item px-5">
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="menu-link px-5 btn btn-link p-0 border-0 bg-transparent">
                                <i class="bi bi-box-arrow-right"></i> تسجيل الخروج
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
