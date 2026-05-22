@extends('layouts.app')

@section('content')
    <div class="container">

        <div class="card">
            <div class="card-header">
                <h4>توثيقات الحملات</h4>
            </div>

            <div class="card-body">
                <table class="table text-center">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الحملة</th>
                            <th>عدد الصور</th>
                            <th>إجراء</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($campaigns as $campaign)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $campaign->title }}</td>
                                <td>{{ $campaign->documents_count }}</td>

                                <td>
                                    <a href="{{ route('document_delevery.show', $campaign->id) }}"
                                        class="btn btn-sm btn-primary">
                                        عرض التوثيق
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

    </div>
@endsection
