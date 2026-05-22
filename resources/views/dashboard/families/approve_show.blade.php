<div class="modal-body p-4">

    {{-- ===== Header (الزر يسار + الاسم + الصورة) ===== --}}
   <div class="d-flex align-items-center">

    {{-- الاسم + الحالة (كما هي عندك) --}}
    <div>
        <h4 class="fw-bold mb-0">{{ $family->name }}</h4>
        {{-- badges --}}
    </div>



    </div>
</div>



    {{-- ===== Header (الصورة + الاسم + الحالة) ===== --}}
    <div class="d-flex align-items-center mb-4">

        {{-- صورة رب الأسرة --}}
        <div class="me-4">
            @if ($family->image)
                <img src="{{ asset('images/admin/families/' . $family->image) }}" alt="صورة رب الأسرة" class="rounded"
                    style="width:90px;height:90px;object-fit:cover;">
            @else
                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                    style="width:70px;height:70px;">
                    <i class="la la-user fs-2 text-muted"></i>
                </div>
            @endif
        </div>

        {{-- الاسم + الحالة --}}
        <div>
            <h4 class="fw-bold mb-1">{{ $family->name }}</h4>

            @if ($family->status === 'approved')
                <span class="badge badge-light-success">معتمدة</span>
            @elseif($family->status === 'rejected')
                <span class="badge badge-light-danger">مرفوضة</span>
            @else
                <span class="badge badge-light-info">قيد المعالجة</span>
            @endif
        </div>

    </div>

    <div class="separator my-4"></div>

    {{-- ===== البيانات الأساسية ===== --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="text-muted">رقم الهاتف</div>
            <div class="fw-semibold">{{ $family->phone }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">رقم الهوية</div>
            <div class="fw-semibold">{{ $family->id_number }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">عدد أفراد الأسرة</div>
            <div class="fw-semibold">{{ $family->family_member }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">المخيم</div>
            <div class="fw-semibold">{{ $family->camp?->name ?? '-' }}</div>
        </div>
    </div>

    <div class="separator my-4"></div>

    {{-- ===== الحالة الإنسانية ===== --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="text-muted">الحالة الإنسانية</div>
            <div class="fw-semibold">
                {{ ucfirst(str_replace('_', ' ', $family->humanitarian_status)) }}
            </div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">درجة الاحتياج</div>
            <div class="fw-semibold">{{ ucfirst($family->need_level) }}</div>
        </div>
    </div>

    <div class="separator my-4"></div>

    {{-- ===== السكن والنزوح ===== --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="text-muted">العنوان السابق</div>
            <div class="fw-semibold">{{ $family->previous_address ?? '-' }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">العنوان الحالي</div>
            <div class="fw-semibold">{{ $family->current_address ?? '-' }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">نوع السكن</div>
            <div class="fw-semibold">{{ $family->housing_type ?? '-' }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">حالة السكن</div>
            <div class="fw-semibold">{{ $family->housing_status ?? '-' }}</div>
        </div>

        <div class="col-md-6">
            <div class="text-muted">عدد مرات النزوح</div>
            <div class="fw-semibold">{{ $family->displacement_count }}</div>
        </div>
    </div>

    <div class="separator my-4"></div>

    {{-- ===== الدخل ===== --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="text-muted">هل يوجد دخل؟</div>
            <div class="fw-semibold">{{ $family->has_income ? 'نعم' : 'لا' }}</div>
        </div>

        @if ($family->has_income)
            <div class="col-md-6">
                <div class="text-muted">قيمة الدخل</div>
                <div class="fw-semibold">{{ $family->income_amount }}</div>
            </div>
        @endif
    </div>

    {{-- ===== الزوجات ===== --}}
    @if ($family->wives->count())
        <div class="separator my-4"></div>
        <h6 class="fw-bold mb-3">الزوجات</h6>

        <div class="row">
            @foreach ($family->wives as $index => $wife)
                <div class="col-md-6 mb-4">
                    <div class="border rounded p-3 h-100">
                        <div class="fw-bold mb-2">زوجة {{ $index + 1 }}</div>

                        <div><span class="text-muted">الاسم:</span> {{ $wife->name }}</div>
                        <div><span class="text-muted">رقم الهوية:</span> {{ $wife->id_number ?? 'غير متوفر' }}</div>
                        <div>
                            <span class="text-muted">العمر:</span>
                            {{ $wife->birth_date ? \Carbon\Carbon::parse($wife->birth_date)->age . ' سنة' : 'غير محدد' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ===== الأبناء ===== --}}
    @if ($family->children->count())
        <div class="separator my-4"></div>
        <h6 class="fw-bold mb-3">الأبناء</h6>

        <div class="row">
            @foreach ($family->children as $index => $child)
                <div class="col-md-6 mb-4">
                    <div class="border rounded p-3 h-100">
                        <div class="fw-bold mb-2">ابن {{ $index + 1 }}</div>

                        <div><span class="text-muted">الاسم:</span> {{ $child->name }}</div>
                        <div><span class="text-muted">رقم الهوية:</span> {{ $child->id_number ?? 'غير متوفر' }}</div>
                        <div><span class="text-muted">الجنس:</span> {{ $child->gender === 'male' ? 'ذكر' : 'أنثى' }}
                        </div>
                        <div>
                            <span class="text-muted">العمر:</span>
                            {{ $child->birth_date ? \Carbon\Carbon::parse($child->birth_date)->age . ' سنة' : 'غير محدد' }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ===== الأفراد الإضافيون ===== --}}
    @if ($family->extraMembers->count())
        <div class="separator my-4"></div>
        <h6 class="fw-bold mb-3">أفراد إضافيون</h6>

        <div class="row">
            @foreach ($family->extraMembers as $index => $member)
                <div class="col-md-6 mb-4">
                    <div class="border rounded p-3 h-100">
                        <div class="fw-bold mb-2">فرد إضافي {{ $index + 1 }}</div>

                        <div><span class="text-muted">الاسم:</span> {{ $member->name }}</div>
                        <div><span class="text-muted">رقم الهوية:</span> {{ $member->id_number ?? 'غير متوفر' }}</div>
                        <div>
                            <span class="text-muted">العمر:</span>
                            {{ $member->birth_date ? \Carbon\Carbon::parse($member->birth_date)->age . ' سنة' : 'غير محدد' }}
                        </div>
                        <div>
                            <span class="text-muted">سبب الإقامة:</span>
                            {{ $member->reason === 'orphan' ? 'يتيم' : ($member->reason === 'relative' ? 'قريب' : 'أخرى') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ===== الاحتياجات الخاصة ===== --}}
    @if ($family->specialNeeds->count())
        <div class="separator my-4"></div>
        <h6 class="fw-bold mb-2">الاحتياجات الخاصة</h6>
        @foreach ($family->specialNeeds as $need)
            <span class="badge badge-light-warning me-2">
                {{ ucfirst(str_replace('_', ' ', $need->type)) }}
            </span>
        @endforeach
    @endif

    {{-- ===== الملاحظات ===== --}}
    @if ($family->notes)
        <div class="separator my-4"></div>
        <h6 class="fw-bold mb-2">ملاحظات</h6>
        <div class="text-muted">{{ $family->notes }}</div>
    @endif

</div>
