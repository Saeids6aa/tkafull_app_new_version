@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>{{ $campaign->title }}</h4>

            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#uploadModal">
                + رفع صور
            </button>
        </div>

        <!-- Stats -->
        <div class="alert alert-info">
            عدد الصور: {{ $documents->count() }} / 10
        </div>

        <!-- Gallery -->
        <div class="row">
            @forelse($documents as $doc)
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm">

                        <img src="{{ asset('images/campaigns/document/' . $doc->image) }}" class="card-img-top"
                            style="height:180px;object-fit:cover">

                        <div class="card-body text-center">

                            <small class="text-muted">
                                {{ $doc->created_at->format('Y-m-d') }}
                            </small>

                            <p class="small mt-1">
                                {{ $doc->description ?? '-' }}
                            </p>

                            <button class="btn btn-danger btn-sm deleteDoc" data-id="{{ $doc->id }}">
                                حذف
                            </button>

                        </div>

                    </div>
                </div>
            @empty
                <div class="text-center">
                    لا يوجد صور
                </div>
            @endforelse
        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="uploadModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <form class="ajaxForm" action="{{ route('document_delevery.store') }}" method="POST"
                    enctype="multipart/form-data">

                    @csrf
                    <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

                    <div class="modal-header">
                        <h5>رفع صور</h5>
                    </div>

                    <div class="modal-body">
                        <input type="file" name="images[]" multiple class="form-control mb-2">
                        <textarea name="description" class="form-control" placeholder="وصف"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">رفع</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
