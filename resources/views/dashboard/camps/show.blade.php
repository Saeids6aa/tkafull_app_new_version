<div class="container">

    <h4 class="mb-4">بيانات المخيم</h4>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card text-center p-3">

                <i class="fas fa-campground fa-2x text-primary mb-2"></i>

                <div class="text-muted">اسم المخيم</div>

                <h5>{{ $camp->name }}</h5>

            </div>
        </div>


        <div class="col-md-3">
            <div class="text-center">

                <div class="text-muted mb-1">
                    العنوان التفصيلي
                </div>

                {{-- العنوان --}}
                <div class="fw-bold fs-6">
                    {{ $camp->address }}
                </div>

                {{-- المدينة --}}
                <div class="text-muted mb-2">
                    {{ $camp->city }}
                </div>


            </div>
        </div>
        <hr class="my-4">

        <div class="row text-center">

            <div class="col-md-4">
                <div class="mb-3">

                    <div class="text-muted mb-1">نوع المخيم</div>

                    @php
                        $types = [
                            'tents' => 'خيام',
                            'shader' => 'شوادر',
                            'shelter_center' => 'مركز إيواء',
                            'zingo' => 'زينجو',
                            'other' => 'أخرى',
                        ];
                    @endphp

                    <div class="fw-bold">
                        {{ $types[$camp->type] ?? '-' }}
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">

                    <div class="text-muted mb-1">المدينة</div>

                    <div class="fw-bold">
                        {{ $camp->city }}
                    </div>

                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">

                    <div class="text-muted mb-1">الموقع</div>

                    @if ($camp->geo_address)
                        <a href="{{ $camp->geo_address }}" target="_blank" rel="noopener" class="text-primary fw-bold">

                            اضغط هنا لعرض الموقع

                        </a>
                    @else
                        <div class="text-muted small">
                            لا يوجد موقع جغرافي
                        </div>
                    @endif

                </div>
            </div>

        </div>

        <div class="col-md-3">
            <div class="card text-center p-3">

                <i class="fas fa-users fa-2x text-success mb-2"></i>

                <div class="text-muted">عدد الأسر</div>

                <h4>{{ $families_count }}</h4>

            </div>
        </div>


        <div class="col-md-3">
            <div class="card text-center p-3">

                <i class="fas fa-user-friends fa-2x text-warning mb-2"></i>

                <div class="text-muted">عدد الأفراد</div>

                <h4>{{ $members_count }}</h4>

            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">

                <i class="fas fa-layer-group fa-2x text-info mb-2"></i>

                <div class="text-muted">نوع المخيم</div>

                @php
                    $types = [
                        'tents' => 'خيام',
                        'shader' => 'شوادر',
                        'shelter_center' => 'مركز إيواء',
                        'zingo' => 'زينجو',
                        'other' => 'أخرى',
                    ];
                @endphp

                <h6>{{ $types[$camp->type] ?? '-' }}</h6>

            </div>
        </div>
    </div>


    <hr class="my-4">


    <h5 class="mb-3">مدير المخيم</h5>

    @if ($camp->manager)
        <div class="card p-3">

            <div class="d-flex align-items-center">

                <i class="fas fa-user-tie fa-2x text-info me-3"></i>

                <div>

                    <strong>{{ $camp->manager->name }}</strong>

                    <div class="text-muted">

                        {{ $camp->manager->phone }}

                    </div>

                </div>

            </div>

        </div>
    @else
        <div class="alert alert-warning">
            لا يوجد مدير للمخيم
        </div>
    @endif


    <hr class="my-4">


    <h5 class="mb-3">الموظفون الميدانيون</h5>

    @if ($camp->fieldStaff->count())

        <div class="row">

            @foreach ($camp->fieldStaff as $staff)
                <div class="col-md-4">

                    <div class="card p-3 mb-3">

                        <div class="d-flex align-items-center">

                            <i class="fas fa-user fa-lg text-primary me-3"></i>

                            <div>

                                <strong>{{ $staff->name }}</strong>

                                <div class="text-muted">

                                    {{ $staff->phone }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>
    @else
        <div class="alert alert-info">

            لا يوجد موظفون ميدانيون في هذا المخيم

        </div>

    @endif


</div>
<div class="modal-footer mt-4 justify-content-center">

    <button type="button" class="btn btn-light-dark px-5" data-bs-dismiss="modal">

        <i class="fas fa-times-circle me-2"></i>

        إغلاق

    </button>

</div>
