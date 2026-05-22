<div class="p-3">

    <!-- Header -->
    <div class="text-center mb-4">
        <h5 class="fw-bold">تفاصيل العملية</h5>
    </div>

  <div class="text-center mb-3">
    @if ($transaction->type == 'IN')
        <span class="badge bg-success px-4 py-2 fs-6">
            {{ $typeText }}
        </span>
    @else
        <span class="badge bg-warning text-dark px-4 py-2 fs-6">
            {{ $typeText }}
        </span>
    @endif
</div>

    <!-- الكمية -->
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between">
            <span class="text-muted">الكمية</span>
            <strong>{{ $transaction->quantity }}</strong>
        </div>
    </div>

    <!-- المستخدم -->
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between">
            <span class="text-muted">المستخدم</span>
            <strong>{{ optional($transaction->admin)->name ?? '-' }}</strong>
        </div>
    </div>

    <!-- التاريخ -->
    <div class="card border-0 shadow-sm mb-2">
        <div class="card-body d-flex justify-content-between">
            <span class="text-muted">التاريخ</span>
            <strong>
                {{ \Carbon\Carbon::parse($transaction->created_at)->format('d-m-Y | h:i A') }}
            </strong>
        </div>
    </div>

    <div class="bg-light border rounded p-3 mt-1" style="min-height:70px">
        @if ($transaction->type == 'IN')
            {{ optional($transaction->giving)->notes ?? '-' }}
        @elseif($transaction->type == 'OUT' && $transaction->reference_type == 'campaign')
            {{ optional($transaction->campaign)->description ?? ($transaction->notes ?? '-') }}
        @else
            {{ $transaction->notes ?? '-' }}
        @endif

    </div>

</div>
