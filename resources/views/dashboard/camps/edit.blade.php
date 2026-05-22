<div class="row">
  <div class="col-sm-12">

    <form method="post" action="{{ route('camps.update', $camp->id) }}" class="ajaxForm">
      @csrf

      <br>

      {{-- الاسم --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">الاسم :</label>
        <div class="col-8">
          <input class="form-control" name="name" type="text"
                 value="{{ $camp->name }}" required>
        </div>
      </div>

      <br>

      {{-- العنوان --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">العنوان :</label>
        <div class="col-8">
          <input class="form-control" name="address" type="text"
                 value="{{ $camp->address }}" required>
        </div>
      </div>

      <br>

      {{-- نوع المخيم --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">نوع المخيم :</label>
        <div class="col-8">
          <select name="type" class="form-control" required>
            <option value="">-- اختر النوع --</option>

            <option value="tents" {{ $camp->type == 'tents' ? 'selected' : '' }}>خيام</option>
            <option value="shader" {{ $camp->type == 'shader' ? 'selected' : '' }}>شوادر</option>
            <option value="shelter_center" {{ $camp->type == 'shelter_center' ? 'selected' : '' }}>
              مركز إيواء (مدرسة)
            </option>
            <option value="zingo" {{ $camp->type == 'zingo' ? 'selected' : '' }}>زينجو</option>
            <option value="other" {{ $camp->type == 'other' ? 'selected' : '' }}>أخرى</option>

          </select>
        </div>
      </div>

      <br>

      {{-- المدينة --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">المدينة :</label>
        <div class="col-8">
          <input class="form-control" name="city" type="text"
                 value="{{ $camp->city }}" required>
        </div>
      </div>

      <br>

      {{-- الموقع الجغرافي --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">الموقع الجغرافي :</label>
        <div class="col-8">
          <input class="form-control" name="geo_address" type="text"
                 value="{{ $camp->geo_address }}"
                 placeholder="اختياري">
        </div>
      </div>

      <br>

      {{-- المدير الحالي --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">مدير المخيم الحالي :</label>
        <div class="col-8">

          <input class="form-control"
                 value="{{ $camp->manager->name ?? 'لا يوجد مدير' }}"
                 readonly>

        </div>
      </div>

      <br>

      {{-- رقم الهاتف --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">رقم الهاتف :</label>
        <div class="col-8">

          <input class="form-control"
                 id="manager_phone"
                 value="{{ $camp->manager->phone ?? '-' }}"
                 readonly>

        </div>
      </div>

      <br>

      {{-- تغيير المدير --}}
      <div class="form-group row">
        <label class="col-3 col-form-label">تغيير المدير :</label>
        <div class="col-8">

          <select name="manager_id" id="manager_id" class="form-control">

            <option value="">-- بدون مدير --</option>

            @foreach($admins as $admin)

              <option value="{{ $admin->id }}"
                      data-phone="{{ $admin->phone }}"
                      {{ $camp->manager_id == $admin->id ? 'selected' : '' }}>

                {{ $admin->name }} - {{ $admin->phone }}

              </option>

            @endforeach

          </select>

        </div>
      </div>

      <br>

      {{-- أزرار --}}
      <div class="col-sm-8 offset-sm-4 pt-4">
        <button type="submit" data-refresh="true" class="btn btn-primary">
          تحديث
        </button>
        <a class="btn btn-default" data-bs-dismiss="modal">إلغاء</a>
      </div>

    </form>

  </div>
</div>

<script>
PageLoadMethods();

// تحديث رقم الهاتف عند تغيير المدير
$('#manager_id').on('change', function(){

    let phone = $(this).find(':selected').data('phone');

    $('#manager_phone').val(phone ? phone : '-');

});
</script>
