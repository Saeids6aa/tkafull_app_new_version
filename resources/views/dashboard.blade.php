@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4">

        {{-- ================= KPI CARDS ================= --}}
        <div class="row g-4 mb-5">

            {{-- الأسر --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted">الأسر المعتمدة</div>
                                <div class="fs-1 fw-bold">{{ $families_count }}</div>
                                <div class="text-success small">
                                    <i class="fas fa-arrow-up"></i> استقرار جيد
                                </div>
                            </div>

                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-3">
                                <i class="fas fa-users fs-2"></i>
                            </div>
                        </div>

                        <div class="progress mt-4" style="height:6px;">
                            <div class="progress-bar bg-success" style="width: 75%"></div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- المخيمات --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted">المخيمات</div>
                                <div class="fs-1 fw-bold">{{ $camps_count }}</div>
                                <div class="text-primary small">
                                    توزيع جغرافي
                                </div>
                            </div>

                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3">
                                <i class="fas fa-map-marker-alt fs-2"></i>
                            </div>
                        </div>

                        <div class="progress mt-4" style="height:6px;">
                            <div class="progress-bar bg-primary" style="width: 60%"></div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- الطرود --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted">الطرود المسلمة</div>
                                <div class="fs-1 fw-bold">{{ $deliveries_count }}</div>
                                <div class="text-info small">
                                    عمليات نشطة
                                </div>
                            </div>

                            <div class="bg-info bg-opacity-10 text-info rounded-circle p-3">
                                <i class="fas fa-box fs-2"></i>
                            </div>
                        </div>

                        <div class="progress mt-4" style="height:6px;">
                            <div class="progress-bar bg-info" style="width: 80%"></div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- الحملات --}}
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-lg h-100">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted">الحملات</div>
                                <div class="fs-1 fw-bold">{{ $Campaign_count }}</div>
                                <div class="text-danger small">
                                    نشاط عالي
                                </div>
                            </div>

                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3">
                                <i class="fas fa-bullhorn fs-2"></i>
                            </div>
                        </div>

                        <div class="progress mt-4" style="height:6px;">
                            <div class="progress-bar bg-danger" style="width: 50%"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- ================= CHART + DATA ================= --}}
        <div class="row g-4 mb-5">

            {{-- Chart --}}
            <div class="col-xl-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-header text-center mt-4">

                        <h5 class="fw-bold text-primary">توزيع الأسر</h5>
                    </div>

                    <div class="card-body">
                        <canvas id="familiesChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- توزيع المخيمات --}}
            <div class="col-xl-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-header text-center ">
                        <h5 class="fw-bold text-primary">توزيع الأسر حسب المخيم</h5>
                    </div>

                    <div class="card-body">

                        @foreach ($camps_stats as $camp)
                            <div class="mb-4">

                                <div class="d-flex justify-content-between mb-1">
                                    <span>{{ $camp->name }}</span>
                                    <span>{{ $camp->families_count }} ({{ $camp->percentage }}%)</span>
                                </div>

                                <div class="progress" style="height:6px;">
                                    <div class="progress-bar bg-primary" style="width: {{ $camp->percentage }}%"></div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>

        {{-- ================= LISTS ================= --}}
        <div class="row g-4">

            {{-- آخر التسليمات --}}
            <div class="col-xl-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-header text-center">
                        <h5 class="fw-bold text-success">آخر التسليمات</h5>
                    </div>

                    <div class="card-body">

                        @foreach ($campaign_deliveries as $delivery)
                            <div class="card mb-3 border-0 shadow-sm">
                                <div class="card-body d-flex align-items-center">

                                    <img width="50" class="rounded me-3"
                                        src="{{ $delivery->image ? asset('images/campaigns/campaign_delevery/' . $delivery->image) : asset('backend/assets/media/avatars/blank.png') }}">

                                    <div class="flex-grow-1">
                                        <div class="fw-bold">
                                            {{ $delivery->family->name ?? '-' }}
                                        </div>

                                        <div class="text-muted small">
                                            {{ $delivery->campaign->title ?? '-' }}
                                        </div>
                                    </div>

                                    <span class="badge bg-success">تم</span>

                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- آخر الحملات --}}
            <div class="col-xl-6">
                <div class="card shadow-lg border-0 h-100">
                    <div class="card-header text-center">
                        <h5 class="fw-bold text-danger">آخر الحملات</h5>
                    </div>

                    <div class="card-body">

                        @foreach ($complanints as $campaign)
                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div>
                                    <div class="fw-bold">{{ $campaign->title }}</div>
                                    <div class="text-muted small">
                                        {{ $campaign->camps->pluck('name')->join(', ') }}
                                    </div>
                                </div>

                                <span class="badge bg-primary">{{ $campaign->status }}</span>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

{{-- ================= SCRIPTS ================= --}}
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        var ctx = document.getElementById('familiesChart').getContext('2d');

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($camps_stats->pluck('name')) !!},
                datasets: [{
                    data: {!! json_encode($camps_stats->pluck('families_count')) !!},
                }]
            },
        });
    </script>
@endsection
