<div class="row">
    <div class="col-sm-12">

        <form method="post" action="{{ route('camps.store') }}" class="ajaxForm">
            @csrf
            <br>

            {{-- الاسم --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">الاسم :</label>
                <div class="col-8">
                    <input class="form-control" name="name" type="text" required>
                </div>
            </div>

            <br>

            {{-- العنوان --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">العنوان :</label>
                <div class="col-8">
                    <input class="form-control" name="address" type="text" required>
                </div>
            </div>

            <br>

            {{-- نوع المخيم --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">نوع المخيم :</label>
                <div class="col-8">
                    <select name="type" class="form-control" required>
                        <option value="">-- اختر النوع --</option>
                        <option value="tents">خيام</option>
                        <option value="shader">شوادر</option>
                        <option value="shelter_center">مركز إيواء (مدرسة)</option>
                        <option value="zingo">زينجو</option>
                        <option value="other">أخرى</option>
                    </select>
                </div>
            </div>

            <br>

            {{-- المدينة --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">المدينة :</label>
                <div class="col-8">
                    <input class="form-control" name="city" type="text" required>
                </div>
            </div>

            <br>

            {{-- الموقع الجغرافي --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">الموقع الجغرافي :</label>
                <div class="col-8">
                    <input class="form-control" name="geo_address" type="text" placeholder="اختياري">
                </div>
            </div>

            <br>

            {{-- مدير المخيم --}}
            <div class="form-group row">
                <label class="col-3 col-form-label">مدير المخيم :</label>
                <div class="col-8">

                    <select name="manager_id" class="form-control">
                        <option value="">-- اختر مدير المخيم --</option>

                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}">
                                {{ $admin->name }} - {{ $admin->phone }}
                            </option>
                        @endforeach

                    </select>

                </div>
            </div>

            <br>

            {{-- أزرار --}}
            <div class="col-sm-8 offset-sm-4 pt-4">
                <button type="submit" data-refresh="true" class="btn btn-primary">حفظ</button>
                <a class="btn btn-default" data-bs-dismiss="modal">الغاء</a>
            </div>

        </form>

    </div>
</div>

<script>
    PageLoadMethods();
</script>
