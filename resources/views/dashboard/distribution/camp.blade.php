    <style>
        .info-card {
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #9ea4ad;
        }

        .info-card small {
            color: #64748b;
            font-size: 12px;
        }

        .info-card div {
            font-weight: 600;
        }
    </style>
    <div class="row justify-content-center">
        {{-- <div class="col-md-7"> --}}

        {{-- <div class="modal-content border-0" style="border-radius:12px; overflow:hidden;"> --}}

        {{-- HEADER --}}

        <div class="p-4">
            <div style="background:linear-gradient(45deg,#adbace,#bebebe); padding:18px 25px; color:#fff;">
                <h5 class="mb-0">تنفيذ عملية تسليم المخيم</h5>
            </div>
            <br>
            {{-- CARDS --}}
            <div class="row mb-4">

                {{-- الحملة --}}
                <div class="col-md-6 mb-3">
                    <div style="background:#f8fafc; padding:15px; border-radius:10px; border:1px solid #e2e8f0;">
                        <div style="font-size:12px; color:#64748b;">الحملة</div>
                        <div style="font-weight:700; font-size:15px;">
                            {{ $campaign->title }}
                        </div>
                    </div>
                </div>

                {{-- المخيم --}}
                <div class="col-md-6 mb-3">
                    <div style="background:#f8fafc; padding:15px; border-radius:10px; border:1px solid #e2e8f0;">
                        <div style="font-size:12px; color:#64748b;">المخيم</div>
                        <div style="font-weight:700; font-size:15px;">
                            {{ $camp->name }}
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="info-card" style="background:#ecfdf5; border:1px solid #10b981;">
                        <small>عدد الطرود</small>
                        <div style="font-weight:bold; color:#059669;">
                            {{ $quantity }}
                        </div>
                    </div>
                </div>
            </div>



            <form method="post" action="{{ route('distribution.camp.deliver') }}" class="ajaxForm">

                @csrf

                <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">
                <input type="hidden" name="camp_id" value="{{ $camp->id }}">


                <div class="mb-3">
                    <div style="background:#f1f5f9; padding:15px; border-radius:10px; border:1px solid #e2e8f0;">

                        <div style="font-size:12px; color:#64748b;">تم التسليم بواسطة</div>

                        <div style="font-weight:600; font-size:14px;">
                            {{ auth()->guard('admin')->user()->name }}
                        </div>

                    </div>
                </div>

                <div class="mb-4">
                    <div style="background:#ffffff; padding:15px; border-radius:10px; border:1px solid #e2e8f0;">

                        <div style="font-size:12px; color:#64748b;">المستلم</div>

                        <select name="received_by" class="form-control mt-2" style="height:45px; border-radius:8px;">

                            <option value="">اختر المستلم</option>

                            @foreach ($admins as $admin)
                                <option value="{{ $admin->id }}">
                                    {{ $admin->name }} - {{ $admin->phone }}
                                </option>
                            @endforeach

                        </select>

                    </div>
                </div>

                {{-- الملاحظات --}}
                <div class="mb-4">
                    <label class="form-label">ملاحظات (اختياري)</label>

                    <textarea name="notes" class="form-control" rows="3" placeholder="اكتب أي ملاحظات عن عملية التسليم..."></textarea>
                </div>

                {{-- ACTION BAR --}}

      <div class="col-sm-8 offset-sm-4 pt-4">
        <button type="submit" data-refresh="true" class="btn btn-info">تنفيذ التسليم</button>
        <a class="btn btn-default" data-bs-dismiss="modal">الغاء</a>
      </div>

            </form>

        </div>
        {{-- </div> --}}

        {{-- </div> --}}


    </div>

    <script>
        PageLoadMethods();


    </script>
