{{-- resources/views/layouts/partials/aside.blade.php --}}
{{-- تأكد أنك محمّل Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
 .menu-heading {
    color: rgba(255,255,255,0.7) !important;
    letter-spacing: 1px;
}
</style>
<div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside"
    data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true"
    data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start"
    data-kt-drawer-toggle="#kt_aside_mobile_toggle">

    {{-- Logo + Toggle --}}
    <div class="aside-logo flex-column-auto text-center py-2" id="kt_aside_logo">
        <a href="{{ route('dashboard') }}" class="d-flex justify-content-center align-items-center gap-2">
            <img alt="Logo" src="{{ asset('backend/assets/local_data/logo/Logo-tkafuul.png') }}"
                class="logo img-fluid" style="max-height:70px; object-fit:contain;" />

        </a>
        {{-- <span class="logo-title fw-bold fs-4 text-white">لوحة تكافل</span> --}}

        <div id="kt_aside_toggle" class="btn btn-icon w-auto px-0 btn-active-color-primary aside-toggle mt-3"
            data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body"
            data-kt-toggle-name="aside-minimize">
            <span class="svg-icon svg-icon-1 rotate-180">
                <!-- SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none">
                    <path opacity="0.5"
                        d="M14.2657 11.4343L18.45 7.25C18.8642 6.83579 18.8642 6.16421 18.45 5.75C18.0358 5.33579 17.3642 5.33579 16.95 5.75L11.4071 11.2929C11.0166 11.6834 11.0166 12.3166 11.4071 12.7071L16.95 18.25C17.3642 18.6642 18.0358 18.6642 18.45 18.25C18.8642 17.8358 18.8642 17.1642 18.45 16.75L14.2657 12.5657C13.9533 12.2533 13.9533 11.7467 14.2657 11.4343Z"
                        fill="black" />
                    <path
                        d="M8.2657 11.4343L12.45 7.25C12.8642 6.83579 12.8642 6.16421 12.45 5.75C12.0358 5.33579 11.3642 5.33579 10.95 5.75L5.40712 11.2929C5.01659 11.6834 5.01659 12.3166 5.40712 12.7071L10.95 18.25C11.3642 18.6642 12.0358 18.6642 12.45 18.25C12.8642 17.8358 12.8642 17.1642 12.45 16.75L8.2657 12.5657C7.95328 12.2533 7.95328 11.7467 8.2657 11.4343Z"
                        fill="black" />
                </svg>
            </span>
        </div>
    </div>

    {{-- Menu --}}
    <div class="aside-menu flex-column-fluid">
        <div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper" data-kt-scroll="true"
            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
            data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu"
            data-kt-scroll-offset="0">

            <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
                id="#kt_aside_menu" data-kt-menu="true">



                @if (auth('admin')->user()->role == 'doner')
                    {{-- Dashboard --}}
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <span class="menu-icon"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                            <span class="menu-title">لوحة التحكم</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('document_delevery.index') ? 'active' : '' }}"
                            href="{{ route('document_delevery.index') }}">
                            <span class="menu-icon"><i class="bi bi-file-earmark"></i>
                            </span>
                            <span class="menu-title">توثيقات التسليمات</span>
                        </a>
                    </div>
                @elseif(auth('admin')->user()->role == 'super_admin')
                    {{-- Dashboard
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <span class="menu-icon"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                            <span class="menu-title">لوحة التحكم</span>
                        </a>
                    </div>

                    {{-- باقي الروابط --}}
                    {{-- <div class="menu-item">
                        <div class="separator my-4"></div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                            href="{{ route('categories.index') }}">
                            <span class="menu-icon"><i class="bi bi-ui-checks-grid"></i></span>
                            <span class="menu-title">الفئات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('items.*') ? 'active' : '' }}"
                            href="{{ route('items.index') }}">
                            <span class="menu-icon"><i class="bi bi-box"></i></span> <span
                                class="menu-title">المواد</span>
                        </a>
                    </div>


                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('camps.*') ? 'active' : '' }}"
                            href="{{ route('camps.index') }}">
                            <span class="menu-icon"><i class="bi bi-geo-fill"></i></span>
                            <span class="menu-title">المخيمات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('admins.*') ? 'active' : '' }}"
                            href="{{ route('admins.index') }}">
                            <span class="menu-icon"><i class="bi bi-person-badge"></i></span>
                            <span class="menu-title">المشرفون</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('families.*') ? 'active' : '' }}"
                            href="{{ route('families.index') }}">
                            <span class="menu-icon"><i class="bi bi-people"></i></span>
                            <span class="menu-title">الأسر</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('donors.*') ? 'active' : '' }}"
                            href="{{ route('donors.index') }}">
                            <span class="menu-icon"><i class="bi bi-heart"></i></span>
                            <span class="menu-title">الممولون</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('givings.*') ? 'active' : '' }}"
                            href="{{ route('givings.index') }}">
                            <span class="menu-icon"><i class="bi bi-archive"></i></span>
                            <span class="menu-title">العطاءات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaigns.*') ? 'active' : '' }}"
                            href="{{ route('campaigns.index') }}">
                            <span class="menu-icon"><i class="bi bi-megaphone"></i></span>
                            <span class="menu-title">الحملات</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"
                            href="{{ route('inventory.index') }}">
                            <span class="menu-icon"><i class="bi bi-megaphone"></i></span>
                            <span class="menu-title">المخزون</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.*') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.index') }}">
                            <span class="menu-icon"><i class="bi bi-box-seam"></i></span>
                            <span class="menu-title">تسليم الطرود</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('distribution.*') ? 'active' : '' }}"
                            href="{{ route('distribution.index') }}">
                            <span class="menu-icon"><i class="bi bi-box-seam"></i></span>
                            <span class="menu-title">تسليم طرود المخيمات</span>
                        </a>
                    </div>

                    <div class="menu-item menu-accordion
    {{ request()->is('dashboard/reports*') ? 'here show' : '' }}"
                        data-kt-menu-trigger="click">

                        <!-- 🔹 العنوان الرئيسي -->
                        <span class="menu-link">
                            <span class="menu-icon">
                                <i class="bi bi-bar-chart-line"></i>
                            </span>
                            <span class="menu-title">التقارير</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <!-- 🔽 القائمة الفرعية -->
                        <div class="menu-sub menu-sub-accordion">

                            <!-- تقارير المتبرعين -->
                            <div class="menu-item">
                                <a class="menu-link
                {{ request()->routeIs('reports.donors') ? 'active' : '' }}"
                                    href="{{ route('reports.donors') }}">

                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>

                                    <span class="menu-title">تقارير المتبرعين</span>
                                </a>
                            </div>

                            <!-- تقارير الحملات -->
                            <div class="menu-item">
                                <a class="menu-link
                {{ request()->routeIs('reports.campaigns') ? 'active' : '' }}"
                                    href="{{ route('reports.campaigns') }}">

                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>

                                    <span class="menu-title">تقارير الحملات</span>
                                </a>
                            </div>

                            <!-- تقارير المخزون -->
                            <div class="menu-item">
                                <a class="menu-link
                {{ request()->routeIs('reports.inventory.movements') ? 'active' : '' }}"
                                    href="{{ route('reports.inventory.movements') }}">

                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>

                                    <span class="menu-title">تقارير المخزون</span>
                                </a>
                            </div>

                        </div>
                    </div>


                    <div class="menu-item">
                        <div class="separator my-4"></div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}"
                            href="{{ route('complaints.index') }}">
                            <span class="menu-icon"><i class="bi bi-exclamation-circle"></i></span>
                            <span class="menu-title">الشكاوى</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.Search') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.Search') }}">
                            <span class="menu-icon"><i class="bi bi-search"></i></span>
                            <span class="menu-title">استعلام استلام أسرة</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('aprrover-families.index') ? 'active' : '' }}"
                            href="{{ route('aprrover-families.index') }}">
                            <span class="menu-icon"><i class="bi bi-people-fill"></i></span>
                            <span class="menu-title">طلبات اعتماد الأسر</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('document_delevery.index') ? 'active' : '' }}"
                            href="{{ route('document_delevery.index') }}">
                            <span class="menu-icon"><i class="bi bi-file-earmark"></i>
                            </span>
                            <span class="menu-title">توثيقات التسليمات</span>
                        </a>
                    </div>  --}}
                    {{-- Dashboard --}}
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <span class="menu-icon"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                            <span class="menu-title">لوحة التحكم</span>
                        </a>
                    </div>

                    <div class="separator my-4"></div>

                    {{-- ================= إدارة البيانات ================= --}}
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7 text-white">إدارة البيانات</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                            href="{{ route('categories.index') }}">
                            <span class="menu-icon"><i class="bi bi-ui-checks-grid"></i></span>
                            <span class="menu-title">الفئات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('items.*') ? 'active' : '' }}"
                            href="{{ route('items.index') }}">
                            <span class="menu-icon"><i class="bi bi-box"></i></span>
                            <span class="menu-title">المواد</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('camps.*') ? 'active' : '' }}"
                            href="{{ route('camps.index') }}">
                            <span class="menu-icon"><i class="bi bi-geo-fill"></i></span>
                            <span class="menu-title">المخيمات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('families.*') ? 'active' : '' }}"
                            href="{{ route('families.index') }}">
                            <span class="menu-icon"><i class="bi bi-people"></i></span>
                            <span class="menu-title">الأسر</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('admins.*') ? 'active' : '' }}"
                            href="{{ route('admins.index') }}">
                            <span class="menu-icon"><i class="bi bi-person-badge"></i></span>
                            <span class="menu-title">المشرفون</span>
                        </a>
                    </div>

                    <div class="separator my-4"></div>

                    {{-- ================= التمويل ================= --}}
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">التمويل</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('donors.*') ? 'active' : '' }}"
                            href="{{ route('donors.index') }}">
                            <span class="menu-icon"><i class="bi bi-heart"></i></span>
                            <span class="menu-title">الممولون</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('givings.*') ? 'active' : '' }}"
                            href="{{ route('givings.index') }}">
                            <span class="menu-icon"><i class="bi bi-archive"></i></span>
                            <span class="menu-title">العطاءات</span>
                        </a>
                    </div>

                    <div class="separator my-4"></div>

                    {{-- ================= العمليات ================= --}}
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">العمليات</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaigns.*') ? 'active' : '' }}"
                            href="{{ route('campaigns.index') }}">
                            <span class="menu-icon"><i class="bi bi-megaphone"></i></span>
                            <span class="menu-title">الحملات</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('inventory.*') ? 'active' : '' }}"
                            href="{{ route('inventory.index') }}">
                            <span class="menu-icon"><i class="bi bi-boxes"></i></span>
                            <span class="menu-title">المخزون</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.*') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.index') }}">
                            <span class="menu-icon"><i class="bi bi-box-seam"></i></span>
                            <span class="menu-title">تسليم الطرود</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('distribution.*') ? 'active' : '' }}"
                            href="{{ route('distribution.index') }}">
                            <span class="menu-icon"><i class="bi bi-truck"></i></span>
                            <span class="menu-title">توزيع المخيمات</span>
                        </a>
                    </div>

                    <div class="separator my-4"></div>


                    {{-- ================= التقارير ================= --}}
                    <div class="menu-item menu-accordion {{ request()->is('dashboard/reports*') ? 'here show' : '' }}"
                        data-kt-menu-trigger="click">

                        <span class="menu-link">
                            <span class="menu-icon"><i class="bi bi-bar-chart-line"></i></span>
                            <span class="menu-title">التقارير</span>
                            <span class="menu-arrow"></span>
                        </span>

                        <div class="menu-sub menu-sub-accordion">

                            <div class="menu-item">
                                <a class="menu-link {{ request()->routeIs('reports.donors') ? 'active' : '' }}"
                                    href="{{ route('reports.donors') }}">
                                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                    <span class="menu-title">تقارير المتبرعين</span>
                                </a>
                            </div>

                            <div class="menu-item">
                                <a class="menu-link {{ request()->routeIs('reports.campaigns') ? 'active' : '' }}"
                                    href="{{ route('reports.campaigns') }}">
                                    <span class="menu-bullet"><span class="bullet bullet-dot"></span></span>
                                    <span class="menu-title">تقارير الحملات</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link
                {{ request()->routeIs('reports.inventory.movements') ? 'active' : '' }}"
                                    href="{{ route('reports.inventory.movements') }}">

                                    <span class="menu-bullet">
                                        <span class="bullet bullet-dot"></span>
                                    </span>

                                    <span class="menu-title">تقارير المخزون</span>
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="separator my-4"></div>

                    {{-- ================= خدمات ================= --}}
                    <div class="menu-item">
                        <div class="menu-content">
                            <span class="menu-heading fw-bold text-uppercase fs-7">الخدمات</span>
                        </div>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('complaints.*') ? 'active' : '' }}"
                            href="{{ route('complaints.index') }}">
                            <span class="menu-icon"><i class="bi bi-exclamation-circle"></i></span>
                            <span class="menu-title">الشكاوى</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.Search') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.Search') }}">
                            <span class="menu-icon"><i class="bi bi-search"></i></span>
                            <span class="menu-title">استعلام استلام أسرة</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('aprrover-families.index') ? 'active' : '' }}"
                            href="{{ route('aprrover-families.index') }}">
                            <span class="menu-icon"><i class="bi bi-people-fill"></i></span>
                            <span class="menu-title">طلبات اعتماد الأسر</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('document_delevery.index') ? 'active' : '' }}"
                            href="{{ route('document_delevery.index') }}">
                            <span class="menu-icon"><i class="bi bi-file-earmark"></i></span>
                            <span class="menu-title">توثيقات التسليمات</span>
                        </a>

                    </div>
                @elseif(auth('admin')->user()->role == 'field_staff')
                    {{-- Dashboard --}}
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            href="{{ route('dashboard') }}">
                            <span class="menu-icon"><i class="bi bi-grid-3x3-gap-fill"></i></span>
                            <span class="menu-title">لوحة التحكم</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('families.*') ? 'active' : '' }}"
                            href="{{ route('families.index') }}">
                            <span class="menu-icon"><i class="bi bi-people"></i></span>
                            <span class="menu-title">الأسر</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.Search') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.Search') }}">
                            <span class="menu-icon"><i class="bi bi-search"></i></span>
                            <span class="menu-title">استعلام استلام أسرة</span>
                        </a>
                    </div>


                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('campaign_deliveries.*') ? 'active' : '' }}"
                            href="{{ route('campaign_deliveries.index') }}">
                            <span class="menu-icon"><i class="bi bi-box-seam"></i></span>
                            <span class="menu-title">تسليم الطرود</span>
                        </a>
                    </div>

                    <div class="menu-item">
                        <a class="menu-link {{ request()->routeIs('document_delevery.index') ? 'active' : '' }}"
                            href="{{ route('document_delevery.index') }}">
                            <span class="menu-icon"><i class="bi bi-file-earmark"></i>
                            </span>
                            <span class="menu-title">توثيقات التسليمات</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Styles --}}
@push('styles')
    <style>
        /* عند التصغير: اخفي النص بس */
        body[data-kt-aside-minimize="on"] .aside-logo .logo-title {
            display: none !important;
        }

        /* خلي اللوجو أصغر وموسّط */
        body[data-kt-aside-minimize="on"] .aside-logo img.logo {
            max-height: 40px !important;
            transition: max-height 0.3s ease;
        }

        body[data-kt-aside-minimize="on"] .aside-logo a {
            justify-content: center !important;
        }
    </style>
@endpush
