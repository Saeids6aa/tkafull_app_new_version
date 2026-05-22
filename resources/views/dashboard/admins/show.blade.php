<?php
$img = $admin->image ? asset('images/admin/admin_image/' . $admin->image) : asset('backend/assets/media/avatars/150-25.png');
?>

<div class="modal-body">

    <div class="d-flex align-items-center mb-4">

        <img src="{{ $img }}"
            style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin-left:15px;">

        <div>

            <h5 class="mb-1 fw-bold">{{ $admin->name }}</h5>

            <span
                class="badge
@if ($admin->role == 'super_admin') bg-success
@elseif($admin->role == 'camp_manager') bg-warning
@elseif($admin->role == 'field_staff') bg-info
@elseif($admin->role == 'doner') bg-primary @endif">

                @if ($admin->role == 'super_admin')
                    المدير العام
                @elseif($admin->role == 'camp_manager')
                    مدير مخيم
                @elseif($admin->role == 'field_staff')
                    موظف ميداني
                @elseif($admin->role == 'doner')
                    مانح
                @endif

            </span>

            <div class="text-muted mt-1">
                <i class="fas fa-map-marker-alt me-1"></i>
                {{ $admin->adderss }}
            </div>

        </div>

    </div>


    <hr>


    <div class="row text-center gy-3">

        <div class="col-md-4">

            <div class="p-3 border rounded">

                <i class="fas fa-phone fa-lg text-primary mb-2"></i>

                <div class="text-muted">رقم الهاتف</div>

                <div class="fw-bold">
                    {{ $admin->phone }}
                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="p-3 border rounded">

                <i class="fas fa-id-card fa-lg text-success mb-2"></i>

                <div class="text-muted">رقم الهوية</div>

                <div class="fw-bold">
                    {{ $admin->id_number }}
                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="p-3 border rounded">

                <i class="fas fa-calendar fa-lg text-warning mb-2"></i>

                <div class="text-muted">تاريخ الإنشاء</div>

                <div class="fw-bold">
                    {{ $admin->created_at->format('Y-m-d') }}
                </div>

            </div>

        </div>

    </div>


    {{-- مخيم الموظف الميداني --}}
    @if ($admin->role == 'field_staff')
        <hr class="my-4">

        <div class="text-center">

            <i class="fas fa-campground fa-lg text-info mb-2"></i>

            <div class="text-muted">المخيم</div>

            <div class="fw-bold fs-5">
                {{ $admin->camp->name ?? 'غير مرتبط بمخيم' }}
            </div>

        </div>
    @endif
    <br>
    <div class="col-md-3">
        <div class="p-3 border rounded">

            <i class="fab fa-whatsapp fa-lg text-success mb-2"></i>

            <div class="text-muted">واتساب</div>

            <div class="fw-bold">

                @if($admin->whatsupp_number)
                    <a href="https://wa.me/{{ $admin->whatsupp_number }}" target="_blank"
                       class="text-success">

                        {{ $admin->whatsupp_number }}

                    </a>
                @else
                    <span class="text-muted">غير متوفر</span>
                @endif

            </div>

        </div>
    </div>


    {{-- مخيم المدير --}}
    @if ($admin->role == 'camp_manager')
        <hr class="my-4">

        <div class="text-center">

            <i class="fas fa-campground fa-lg text-warning mb-2"></i>

            <div class="text-muted">المخيم الذي يديره</div>

            <div class="fw-bold fs-5">

                {{ $admin->camp->name ?? 'لا يدير مخيم' }}
            </div>

        </div>
    @endif


</div>

<div class="modal-footer">

    <button class="btn btn-dark" data-bs-dismiss="modal">
        <i class="fas fa-times"></i> إغلاق
    </button>

</div>
