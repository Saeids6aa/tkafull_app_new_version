@extends('layouts.app')

@section('content')
    <div class="card">

        <div class="card-header">
            <h3>تسليم حصة المخيم</h3>
        </div>

        <div class="card-body">

            <form method="post" action="{{ route('warehouse.deliver.store') }}" class="ajaxForm">

                @csrf

                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                <input type="hidden" name="camp_id" value="{{ $camp->id }}">
                <input type="hidden" name="quantity" value="{{ $familiesCount }}">

                <div class="row mb-4">

                    <div class="col-md-6">
                        <label class="text-muted">الحملة</label>
                        <div class="fw-bold fs-5">
                            {{ $campaign->title }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">المخيم</label>
                        <div class="fw-bold fs-5">
                            {{ $camp->name }}
                        </div>
                    </div>

                </div>


                <div class="row mb-4">

                    <div class="col-md-6">
                        <label class="text-muted">عدد الطرود</label>
                        <div class="fw-bold fs-5 text-success">
                            {{ $familiesCount }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">المُسلِّم</label>
                        <div class="fw-bold fs-5 text-primary">
                            {{ auth()->guard('admin')->user()->name }}
                        </div>
                    </div>

                </div>


                <div class="mb-4">

                    <label class="text-muted mb-2">المستلم</label>

                    <select name="received_by" class="form-select">

                        @foreach ($receivers as $admin)
                            <option value="{{ $admin->id }}">
                                {{ $admin->name }} ({{ $admin->role }})
                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="text-end">

                    <button type="submit" class="btn btn-success px-5">
                        تأكيد التسليم
                    </button>

                </div>

            </form>

        </div>

    </div>
@endsection


@section('script')
    <script>
        PageLoadMethods();
    </script>
@endsection
