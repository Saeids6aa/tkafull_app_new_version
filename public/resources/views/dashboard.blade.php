@extends('layouts.app')

@section('content')
    <div class="row gy-5 g-xl-8 m-1">

        {{-- 📊 الكاونترات --}}
        <div class="row g-5 g-xl-8 mb-5">
            {{-- عدد المخيمات --}}
            <div class="col-md-4 col-xl-3">

                <div class="card bg-light-primary hoverable card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-6">
                        <div class="fs-2x fw-bolder text-primary mb-2">{{ $camps_count }}</div>
                        <div class="fw-semibold text-gray-700">عدد المخيمات</div>
                    </div>
                </div>
            </div>

            {{-- عدد الأسر --}}
            <div class="col-md-4 col-xl-3">
                <div class="card bg-light-success hoverable card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-6">
                        <div class="fs-2x fw-bolder text-success mb-2">{{ $families_count }}</div>
                        <div class="fw-semibold text-gray-700">عدد الأسر المعتمدة </div>
                    </div>
                </div>
            </div>

            {{-- عدد الطرود --}}
            <div class="col-md-4 col-xl-3">
                <div class="card bg-light-info hoverable card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-6">
                        <div class="fs-2x fw-bolder text-info mb-2">{{ $deliveries_count }}</div>
                        <div class="fw-semibold text-gray-700">عدد الطرود المسلمة</div>
                    </div>
                </div>
            </div>

            {{-- عدد الحملات --}}
            <div class="col-md-4 col-xl-3">

                <div class="card bg-light-danger hoverable card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-6">
                        <div class="fs-2x fw-bolder text-danger mb-2">{{ $Campaign_count }}</div>
                        <div class="fw-semibold text-gray-700"> عدد الحملات المكتملة</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-5 g-xl-8">

            <div class="col-xl-4">
                <div class="card card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-header border-0">
                        <h3 class="card-title fw-bolder text-dark">أخر تسليمات</h3>
                    </div>
                    <div class="card-body pt-2">
                        @foreach ($campaign_deliveries as $delivery)
                            <div class="d-flex align-items-center mb-7">
                                <div class="symbol symbol-50px me-5">
                                    <img src="{{ $delivery->image
                                        ? asset('images/campaigns/campaign_delevery/' . $delivery->image)
                                        : asset('backend/assets/media/avatars/blank.png') }}"
                                        alt="">
                                </div>
                                <div class="flex-grow-1">
                                    <span class="text-muted d-block">العائلة : {{ $delivery->family->name ?? '-' }}</span>
                                    <span class="text-muted d-block">الحملة : {{ $delivery->campaign->title ?? '-' }}</span>
                                    <span class="text-muted d-block">تاريخ التسليم :
                                        {{ optional($delivery->updated_at)->format('d-m-Y') ?? '-' }}</span>
                                    <span class="text-success fw-bold d-block">تم التسليم</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card card-xl-stretch mb-xl-8 shadow-sm">
                    <div class="card-header border-0">
                        <h3 class="card-title fw-bolder text-dark">أخر الحملات</h3>

                    </div>
                    <div class="card-body pt-0">
                        <?php $colors = ['primary', 'success', 'info', 'danger', 'warning']; ?>
                        @foreach ($complanints as $index => $campaign)
                            <?php $random = $colors[$index % count($colors)]; ?>
                            <div class="d-flex align-items-center bg-light-{{ $random }} rounded p-5 mb-7">
                                <span class="svg-icon svg-icon-{{ $random }} me-5">
                                    <span class="svg-icon svg-icon-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3"
                                                d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525Z"
                                                fill="black" />
                                            <path
                                                d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                </span>
                                <div class="flex-grow-1 me-2">
                                    @if (auth()->guard('admin')->user()->role == 'doner')
                                        <span class="fw-bolder text-gray-800 fs-6">
                                            {{ $campaign->title }}
                                        </span>
                                    @else
                                        @if ($campaign->status === 'Finished')
                                            <a href="{{ route('document_delevery.show', $campaign->id) }}"
                                                class="fw-bolder text-gray-800 text-hover-primary fs-6">
                                                {{ $campaign->title }}
                                            </a>
                                        @else
                                            <a href="{{ route('campaign_deliveries.show', $campaign->id) }}"
                                                class="fw-bolder text-gray-800 text-hover-primary fs-6">
                                                {{ $campaign->title }}
                                            </a>
                                        @endif
                                    @endif
                                    <span class="text-muted fw-bold d-block">{{ $campaign->camp->name }}</span>
                                </div>
                                <span class="fw-bolder text-{{ $random }} py-1">{{ $campaign->status }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card card-xl-stretch mb-5 mb-xl-8 shadow-sm">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder text-dark">Trends</span>
                        </h3>
                    </div>
                    <div class="card-body pt-5">
                        {{--خخخخخخخخخخخخخخخخخخخخخخخخ--}}
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
