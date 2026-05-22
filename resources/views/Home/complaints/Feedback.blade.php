@php
  $img = $Complaint->image
      ? asset('images/complaints/complaint_image/'.$Complaint->image) 
      : asset('backend/assets/media/avatars/150-25.png');
@endphp

<div class="modal-body">

  <div class="row gy-2 mb-3">
    <div class="col-md-6"><strong>الاسم:</strong> {{ $Complaint->person_name }}</div>
    <div class="col-md-6"><strong>رقم الهاتف:</strong> {{ $Complaint->phone }}</div>
  </div>

  <div class="mb-4">
    <div class="text-muted mb-2">الصورة المرفقة</div>
    <img src="{{ $img }}" alt="المرفقات"
         class="d-block mx-auto img-thumbnail"
         style="width:160px;height:120px;border-radius:12px;object-fit:cover;box-shadow:0 6px 16px rgba(0,0,0,.08)">
  </div>

  <div class="mb-4">
    <div class="text-muted mb-1">الوصف</div>
    <div class="border rounded-3 p-3 bg-light">
      {!! nl2br(e($Complaint->description)) !!}
    </div>
  </div>

  <div class="row gy-2 mb-3">
    <div class="col-md-6">
      <div class="text-muted mb-1">تاريخ الإرسال</div>
      <div>{{ $Complaint->created_at?->format('Y-m-d') }}</div>
    </div>
    <div class="col-md-6">
      <div class="text-muted mb-1">حالة المراجعة</div>
      <div id="reviewStatusBadge">
        @if($Complaint->review_status === 'Reviewed')
          <span class="badge bg-success">تمّت المراجعة</span>
        @else
          <span class="badge bg-warning text-dark">قيد المراجعة</span>
        @endif
      </div>
    </div>
  </div>

س  <hr class="my-3">

<form method="POST" action="{{ route('complaints.updateFeedback', $Complaint->id) }}" class="ajaxForm">
    @csrf
    <input type="hidden" id="complaintId" value="{{ $Complaint->id }}">

    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label fw-bold">حالة المراجعة</label>
  <select id="fbStatus" class="form-select" required>
  <option value="" disabled {{ $Complaint->review_status ? '' : 'selected' }}>— اختر الحالة —</option>
  <option value="UnderReview" {{ $Complaint->review_status === 'UnderReview' ? 'selected' : '' }}>قيد المراجعة</option>
  <option value="Reviewed"    {{ $Complaint->review_status === 'Reviewed' ? 'selected' : '' }}>تمت المراجعة</option>
</select>

      </div>
      <div class="col-md-8">
        <label class="form-label fw-bold">تغذية راجعة</label>
        <textarea id="fbText" class="form-control" rows="4" maxlength="5000" placeholder="اكتب ملاحظة...">{{ old('feedback', $Complaint->feedback) }}</textarea>
      </div>
    </div>

    <div class="text-end mt-3">
      <button type="button" class="btn btn-primary" id="btnSaveInlineFeedback">حفظ المراجعة</button>
    </div>
  </form>

</div> 

<div class="modal-footer">
  <button type="button" class="btn btn-dark" data-bs-dismiss="modal">إغلاق</button>
</div>
<script>
  $(document).on('click', '#btnSaveInlineFeedback', function (e) {
    e.preventDefault();

    const $form = $('.ajaxForm');
    const url   = $form.attr('action');       
    const note  = $('#fbText').val();
    const status= $('#fbStatus').val();

    if (!status) {
      toastr.error('الرجاء اختيار حالة المراجعة.');
      return;
    }

    $.ajax({
      url: url,
      type: 'POST',
      data: {
        _token: '{{ csrf_token() }}',
        feedback: note,
        review_status: status,
      },
     success: function(res){
  toastr.success(res.msg || 'تم تحديث المراجعة بنجاح');

  const redirectUrl = '{{ url('/dashboard/complaints') }}';
  setTimeout(function () {
    window.location.href = redirectUrl;
  }, );
},
      error: function(xhr){
        if (xhr.status === 422 && xhr.responseJSON?.errors) {
          const firstKey = Object.keys(xhr.responseJSON.errors)[0];
          toastr.error(xhr.responseJSON.errors[firstKey][0]);
        } else if (xhr.status === 419) {
          toastr.error('انتهت صلاحية الجلسة (CSRF). حدّث الصفحة.');
        } else {
          toastr.error('تعذّر حفظ التحديث');
        }
        console.error(xhr.responseText);
      }
    });
  });
</script>
