@extends('layouts.app')

@section('bar-title')
    توثيقات الحملة
@endsection

@section('page-title')
    توثيقات الحملة
@endsection

@section('content')
    <br>

    <div class="container">

        {{-- ✅ رفع --}}
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">

                    <h5>📸 التوثيقات</h5>

                    <button class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#uploadBox">
                        رفع توثيق
                    </button>

                </div>
                <div id="uploadBox" class="collapse show">
                    <div class="card mb-4">
                        <div class="card-body"></div>
                        <form action="{{ route('document_delevery.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

                            <div class="row">
                                <div class="col-md-4">
                                    <input type="file" name="images[]" class="form-control" multiple required>
                                </div>

                                <div class="col-md-6">
                                    <textarea name="description" class="form-control" placeholder="وصف"></textarea>
                                </div>

                                <div class="col-md-2">
                                    <button class="btn btn-success w-100">رفع</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ عرض --}}
    <div class="row g-4">

        @forelse ($documents as $doc)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm position-relative">

                    <img src="{{ asset('images/campaigns/document/' . $doc->image) }}" class="w-100"
                        style="height:220px; object-fit:cover; cursor:pointer;" onclick="window.open(this.src)">

                    <div class="card-body text-center">

                        <h6 class="fw-bold">
                            {{ $doc->campaign->title ?? '-' }}
                        </h6>

                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">
                            {{ $doc->created_at->format('Y-m-d') }}
                        </span>

                        <p class="text-muted">
                            {{ $doc->description ?? 'لا يوجد وصف' }}
                        </p>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">
                    لا يوجد توثيقات
                </div>
            </div>
        @endforelse

    </div>
    </div>
@endsection
