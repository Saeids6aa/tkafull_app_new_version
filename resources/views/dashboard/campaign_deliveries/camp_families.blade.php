@extends('layouts.app')

@section('bar-title')
{{ $campaign->title }} - {{ $camp->name }}
@endsection

@section('page-title')
{{ $campaign->title }} - {{ $camp->name }}
@endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid">

<div class="container-fluid">

<div class="card">
<div class="card-header align-items-center">

    <div class="card-title">

        <h3 class="card-label">

            {{ $campaign->title }}

            <span class="badge badge-light-primary">

                {{ $camp->name }}

            </span>

        </h3>

    </div>

    <div class="card-toolbar">

        <a href="{{ route('campaign_deliveries.show', $campaign->id) }}"
           class="btn btn-light">

            <i class="la la-arrow-right"></i>

            رجوع للحملة

        </a>

    </div>

</div>

<div class="card-body">

<table class="table table-row-bordered text-center" id="tblAjax">

<thead class="bg-dark text-white">

<tr>

<th>#</th>
<th>اسم الأسرة</th>
<th>المخيم</th>
<th>الهاتف</th>
<th>عدد الأفراد</th>
<th>رقم الهوية</th>
<th>الحالة</th>
<th>الإجراءات</th>

</tr>

</thead>

</table>

</div>

</div>

</div>

</div>

@endsection


@section('script')

<script>

$(document).ready(function(){

BindDataTable();

});
function BindDataTable(){

if ($.fn.DataTable.isDataTable('#tblAjax')) {
$('#tblAjax').DataTable().destroy();
}

$('#tblAjax').DataTable({

processing:true,
serverSide:true,
searching:false,

ajax:{
url:"{{ route('campaign_deliveries.camp.familiesAjax',[$campaign->id,$camp->id]) }}",
type:"POST",
data:{
_token:"{{ csrf_token() }}"
}
},

columns:[
{data:'id'},
{data:'name'},
{data:'campName'},
{data:'phone'},
{data:'family_member'},
{data:'id_number'},
{data:'delivery_status'},
{data:'actions'}
]

});

}

</script>

@endsection
