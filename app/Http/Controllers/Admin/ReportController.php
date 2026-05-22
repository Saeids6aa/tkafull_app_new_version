<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;


class ReportController extends Controller
{
    public function donors()
    {
        return view('dashboard.reports.donors');
    }
    public function donorsAjax(Request $request)
    {
        $query = DB::table('doners')
            ->leftJoin('givings', 'givings.doner_id', '=', 'doners.id')

            // 🔥 الجديد: ربط المخزون
            ->leftJoin('inventory_transactions as it', 'it.giving_id', '=', 'givings.id');


        // 🔹 فلترة المتبرع
        if (!empty($request->doner_id)) {
            $query->where('doners.id', $request->doner_id);
        }

        // 🔹 فلترة التاريخ (نبقي القديم + الجديد)
        if (!empty($request->from)) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('givings.created_at', '>=', $request->from)
                    ->orWhereDate('it.created_at', '>=', $request->from);
            });
        }

        if (!empty($request->to)) {
            $query->where(function ($q) use ($request) {
                $q->whereDate('givings.created_at', '<=', $request->to)
                    ->orWhereDate('it.created_at', '<=', $request->to);
            });
        }

        // ================================
        // 🔥 القديم (ما حذفناه)
        // ================================
        // original_quantity
        // quantity
        // ================================


        $query->select(
            'doners.id',
            'doners.name',

            // 🔹 القديم
            DB::raw('COUNT(givings.id) as total_givings'),

            // ================================
            // 🔥 الجديد (المخزون)
            // ================================

            // ✅ الأصلي من IN
            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
            as total_quantity
        "),

            // ✅ المستخدم من OUT
            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
            as used_quantity
        "),

            // ✅ المتبقي الحقيقي
            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
            -
            COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
            as remaining_quantity
        ")
        )
            ->groupBy('doners.id', 'doners.name');


        // ================================
        // 🔥 فلتر الحالة (معدل لكن نفس الفكرة)
        // ================================
        if (!empty($request->status)) {

            // 🟥 منتهي
            if ($request->status == 'finished') {
                $query->havingRaw('remaining_quantity = 0 AND total_quantity > 0');
            }

            // 🟨 نشط
            if ($request->status == 'active') {
                $query->havingRaw('used_quantity > 0 AND remaining_quantity > 0');
            }

            // 🟩 جديد
            if ($request->status == 'new') {
                $query->havingRaw('used_quantity = 0 AND total_quantity > 0');
            }

            // ⚪ بدون بيانات
            if ($request->status == 'empty') {
                $query->havingRaw('total_quantity = 0');
            }
        }


        return DataTables::of($query)

            ->addColumn('status', function ($row) {

                $total = $row->total_quantity;
                $remaining = $row->remaining_quantity;
                $used = $row->used_quantity;

                if ($total == 0) {
                    return '<span class="badge bg-secondary">لا يوجد</span>';
                }

                if ($remaining == 0) {
                    return '<span class="badge bg-danger">منتهي</span>';
                }

                if ($used > 0) {
                    return '<span class="badge bg-warning">نشط</span>';
                }

                return '<span class="badge bg-success">جديد</span>';
            })

            ->addColumn('actions', function ($row) {
                return '<a href="/dashboard/reports/donors/show/' . $row->id . '">
                        <i class="la la-eye icon-xl text-success px-1" title="عرض تفاصيل المتبرع"></i>
                    </a>';
            })

            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function donorDetails($id)
    {
        $donor = DB::table('doners')->where('id', $id)->first();

        // ================================
        // 🔥 القديم (ما حذفناه)
        // ================================
        $oldStats = DB::table('givings')
            ->where('doner_id', $id)
            ->select(
                DB::raw('COUNT(*) as total_givings'),
                DB::raw('COALESCE(SUM(original_quantity),0) as total'),
                DB::raw('COALESCE(SUM(original_quantity - quantity),0) as used'),
                DB::raw('COALESCE(SUM(quantity),0) as remaining')
            )
            ->first();

        // ================================
        // 🔥 الجديد (من المخزون)
        // ================================
        $stats = DB::table('givings')
            ->leftJoin('inventory_transactions as it', 'it.giving_id', '=', 'givings.id')
            ->where('givings.doner_id', $id)
            ->select(
                DB::raw('COUNT(DISTINCT givings.id) as total_givings'),

                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
                as total
            "),

                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
                as used
            "),

                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
                -
                COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
                as remaining
            ")
            )
            ->first();

        return view('dashboard.reports.donor_details', compact('donor', 'stats', 'id'));
    }

    public function donorDetailsAjax(Request $request)
    {
        $query = DB::table('givings')
            ->join('items', 'items.id', '=', 'givings.item_id')

            // 🔥 الجديد
            ->leftJoin('inventory_transactions as it', 'it.giving_id', '=', 'givings.id')

            ->where('givings.doner_id', $request->id);


        $query->select(
            'givings.id',
            'items.name as item_name',

            // ================================
            // 🔥 القديم (ما حذفناه)
            // ================================
            'givings.original_quantity',
            'givings.quantity',

            DB::raw("(givings.original_quantity - givings.quantity) as old_used"),

            // ================================
            // 🔥 الجديد (المخزون)
            // ================================

            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
            as total_quantity
        "),

            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
            as used
        "),

            DB::raw("
            COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
            -
            COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
            as remaining
        "),

            DB::raw("DATE_FORMAT(givings.created_at,'%Y-%m-%d') as date")
        )
            ->groupBy(
                'givings.id',
                'items.name',
                'givings.original_quantity',
                'givings.quantity',
                'givings.created_at'
            );


        return DataTables::of($query)

            ->addColumn('status', function ($row) {

                // 🔥 استخدم الجديد
                if ($row->remaining == 0 && $row->total_quantity > 0) {
                    return '<span class="badge bg-danger">منتهي</span>';
                }

                if ($row->used > 0) {
                    return '<span class="badge bg-warning">نشط</span>';
                }

                return '<span class="badge bg-success">جديد</span>';
            })

            ->addColumn('actions', function ($row) {
                return '<a href="/dashboard/givings/show/' . $row->id . '">
                        <i class="la la-eye icon-xl text-success px-1" title="عرض تفاصيل العطاء"></i>
                    </a>';
            })

            ->rawColumns(['status', 'actions'])
            ->make(true);
    }

    public function donorPdf($id)
    {
        $donor = DB::table('doners')->where('id', $id)->first();

        // ================================
        // 🔥 القديم (ما حذفناه)
        // ================================
        $oldGivings = DB::table('givings')
            ->join('items', 'items.id', '=', 'givings.item_id')
            ->where('givings.doner_id', $id)
            ->select(
                'givings.id',
                'items.name as item_name',
                'givings.original_quantity',
                'givings.quantity',
                DB::raw('(givings.original_quantity - givings.quantity) as old_used'),
                DB::raw("DATE_FORMAT(givings.created_at,'%Y-%m-%d') as date")
            )
            ->get();


        // ================================
        // 🔥 الجديد (المخزون)
        // ================================
        $givings = DB::table('givings')
            ->join('items', 'items.id', '=', 'givings.item_id')
            ->leftJoin('inventory_transactions as it', 'it.giving_id', '=', 'givings.id')
            ->where('givings.doner_id', $id)
            ->select(
                'givings.id',
                'items.name as item_name',

                // ✅ الأصلي من IN
                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
                as original_quantity
            "),

                // ✅ المستخدم من OUT
                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
                as used
            "),

                // ✅ المتبقي
                DB::raw("
                COALESCE(SUM(CASE WHEN it.type = 'IN' THEN it.quantity ELSE 0 END),0)
                -
                COALESCE(SUM(CASE WHEN it.type = 'OUT' THEN it.quantity ELSE 0 END),0)
                as quantity
            "),

                DB::raw("DATE_FORMAT(givings.created_at,'%Y-%m-%d') as date")
            )
            ->groupBy('givings.id', 'items.name', 'givings.created_at')
            ->get();


        // ================================
        // 🔥 الإحصائيات الجديدة
        // ================================
        $stats = (object)[
            'total_givings' => $givings->count(),
            'total' => $givings->sum('original_quantity'),
            'used' => $givings->sum('used'),
            'remaining' => $givings->sum('quantity'),
        ];


        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'dejavusans'
        ]);

        $html = view('dashboard.reports.donors_pdf', compact(
            'donor',
            'givings',
            'stats'
        ))->render();

        $mpdf->WriteHTML($html);

        return response()->streamDownload(function () use ($mpdf, $donor) {
            echo $mpdf->Output('', 'S');
        }, 'تقرير المتبرع ' . $donor->name . '.pdf');
    }


    public function donorDetailedPdf($id)
{
    $donor = DB::table('doners')->where('id', $id)->first();

    // =========================================
    // 🔥 1. جيب العطاءات
    // =========================================
    $givings = DB::table('givings')
        ->join('items', 'items.id', '=', 'givings.item_id')
        ->where('givings.doner_id', $id)
        ->select(
            'givings.id',
            'items.name as item_name'
        )
        ->get();

    $givingIds = $givings->pluck('id');

    // =========================================
    // 🔥 2. جيب كل الحركات (IN + OUT) مرة وحدة
    // =========================================
    $transactions = DB::table('inventory_transactions as it')
        ->leftJoin('campaigns', function ($join) {
            $join->on('campaigns.id', '=', 'it.reference_id')
                ->where('it.reference_type', '=', 'camp_delivery');
        })
        ->whereIn('it.giving_id', $givingIds)
        ->select(
            'it.giving_id',
            'it.type',
            'it.quantity',
            'it.reference_type',
            'campaigns.title',

            DB::raw("
                CASE
                    WHEN it.reference_type = 'camp_delivery' THEN campaigns.title
                    ELSE 'سحب يدوي'
                END as source_name
            "),

            DB::raw("
                CASE
                    WHEN it.type = 'OUT' AND it.reference_type = 'camp_delivery' THEN 'حملة'
                    WHEN it.type = 'OUT' THEN 'يدوي'
                    ELSE 'إدخال'
                END as type_label
            "),

            DB::raw("DATE_FORMAT(it.created_at,'%Y-%m-%d') as date")
        )
        ->orderBy('it.created_at', 'desc')
        ->get();

    // =========================================
    // 🔥 3. تجميع البيانات (بدون Queries إضافية)
    // =========================================
    $grouped = $transactions->groupBy('giving_id');

    foreach ($givings as $giving) {

        $rows = $grouped[$giving->id] ?? collect();

        // ✅ الأصلي
        $original = $rows->where('type', 'IN')->sum('quantity');

        // ✅ المستخدم
        $used = $rows->where('type', 'OUT')->sum('quantity');

        // ✅ المتبقي
        $remaining = $original - $used;

        // ✅ فقط السحب (OUT)
        $withdrawals = $rows->where('type', 'OUT')->values();

        $giving->original_quantity = $original;
        $giving->used = $used;
        $giving->quantity = $remaining;
        $giving->withdrawals = $withdrawals;
    }

    // =========================================
    // 🔥 4. stats
    // =========================================
    $stats = (object)[
        'total_givings' => $givings->count(),
        'total' => $givings->sum('original_quantity'),
        'used' => $givings->sum('used'),
        'remaining' => $givings->sum('quantity'),
    ];

    // =========================================
    // 🔥 5. PDF
    // =========================================
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'default_font' => 'dejavusans'
    ]);

    $html = view('dashboard.reports.donors_detailed_pdf', compact(
        'donor',
        'givings',
        'stats'
    ))->render();

    $mpdf->WriteHTML($html);

    return response()->streamDownload(function () use ($mpdf, $donor) {
        echo $mpdf->Output('', 'S');
    }, 'تقرير تفصيلي ' . $donor->name . '.pdf');
}



    public function inventory()
    {
        return view('dashboard.reports.inventory');
    }

    public function inventoryMovements()
    {
        $items = DB::table('items')->select('id', 'name')->get();
        $admins = DB::table('admins')->select('id', 'name')->get();
        $campaigns = DB::table('campaigns')
            ->select('id', 'title')
            ->orderBy('id', 'desc')
            ->get();

        $stats = DB::table('inventory_transactions')
            ->select(
                DB::raw("SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out"),
                DB::raw("COUNT(*) as total_operations")
            )
            ->first();


        $stats->net = $stats->total_in - $stats->total_out;
        return view('dashboard.reports.inventory_movements', compact(
            'items',
            'admins',
            'stats',
            'campaigns'
        ));
    }


    public function inventoryMovementsAjax(Request $request)
    {
        $query = DB::table('inventory_transactions as t')
            ->leftJoin('items as i', 'i.id', '=', 't.item_id')
            ->leftJoin('admins as a', 'a.id', '=', 't.admin_id')

            // 🔹 حملة
            ->leftJoin('campaigns as c', function ($join) {
                $join->on('c.id', '=', 't.reference_id')
                    ->where('t.reference_type', 'campaign');
            })

            // 🔹 تسليم مخيم (الربط الصحيح)
            ->leftJoin('campaign_camp_deliveries as ccd', function ($join) {
                $join->on('ccd.id', '=', 't.reference_id')
                    ->where('t.reference_type', 'camp_delivery');
            })

            ->leftJoin('camps as camp', 'camp.id', '=', 'ccd.camp_id')

            ->leftJoin('givings as g', 'g.id', '=', 't.giving_id')
            ->leftJoin('doners as d', 'd.id', '=', 'g.doner_id')
            ->leftJoin('categories as cat', 'cat.id', '=', 'i.category_id');

        // 🔹 فلاتر عادية
        if (!empty($request->item_id)) {
            $query->where('t.item_id', $request->item_id);
        }

        if (!empty($request->type)) {
            $query->where('t.type', $request->type);
        }

        if (!empty($request->reference_type)) {
            $query->where('t.reference_type', $request->reference_type);
        }

        if (!empty($request->admin_id)) {
            $query->where('t.admin_id', $request->admin_id);
        }

        if (!empty($request->from)) {
            $query->whereDate('t.created_at', '>=', $request->from);
        }

        if (!empty($request->to)) {
            $query->whereDate('t.created_at', '<=', $request->to);
        }

        if (!empty($request->campaign_id)) {

            $query->where(function ($q) use ($request) {

                // 🔹 حركة الحملة (زي ما هي)
                $q->where(function ($sub) use ($request) {
                    $sub->where('t.reference_type', 'campaign')
                        ->where('t.reference_id', $request->campaign_id);
                })

                    // 🔹 حركة تسليم المخيم (التعديل الوحيد)
                    ->orWhere(function ($sub) use ($request) {
                        $sub->where('t.reference_type', 'camp_delivery')
                            ->whereRaw("
                    t.reference_id IN (
                        SELECT id
                        FROM campaign_camp_deliveries
                        WHERE campaign_id = ?
                    )
                ", [$request->campaign_id]);
                    });
            });
        }

        $query->select(
            't.id',
            'i.name as item_name',
            't.type',
            't.quantity',
            't.reference_type',
            'c.title as campaign_name',
            'camp.name as camp_name',
            'a.name as admin_name',
            't.notes',
            'd.name as donor_name',
            'cat.name as category_name',
            DB::raw("DATE_FORMAT(t.created_at,'%Y-%m-%d') as date")
        );

        return DataTables::of($query)

            ->addColumn('type_badge', function ($row) {
                return $row->type == 'IN'
                    ? "<span class='badge bg-success'>إدخال</span>"
                    : "<span class='badge bg-danger'>سحب</span>";
            })

            ->addColumn('reference_badge', function ($row) {


                if ($row->type == 'IN') {
                    return "<span class='text-muted'>—</span>";
                }

                if ($row->reference_type == 'camp_delivery') {
                    return "<span class='badge bg-info'>مخيم</span>";
                }

                if ($row->reference_type == 'campaign') {
                    return "<span class='badge bg-primary'>حملة</span>";
                }

                if ($row->reference_type == 'giving') {
                    return "<span class='badge bg-success'>عطاء</span>";
                }

                return "<span class='badge bg-warning'>يدوي</span>";
            })

            ->addColumn('reference_name', function ($row) {

                if ($row->type == 'IN') {
                    return "
                <span class='text-success fw-bold'>عطاء</span>
                <small class='text-muted d-block'>إدخال للمخزن</small>
            ";
                }

                if ($row->reference_type == 'campaign') {
                    return "
                <span class='text-primary fw-bold'>" . ($row->campaign_name ?? '-') . "</span>
                <small class='text-muted d-block'>حملة</small>
            ";
                }

                if ($row->reference_type == 'camp_delivery') {
                    return "
                <span class='text-info fw-bold'>" . ($row->camp_name ?? 'مخيم') . "</span>
                <small class='text-muted d-block'>تسليم طرود</small>
            ";
                }

                return "
            <span class='text-dark fw-bold'>سحب يدوي</span>
            <small class='text-muted d-block'>من المخزن</small>
        ";
            })

            ->addColumn('source_name', function ($row) {

                if ($row->reference_type == 'camp_delivery') {
                    return "
                <span class='text-info fw-bold'>مخيم</span>
                <small class='text-muted d-block'>تسليم مباشر</small>
            ";
                }

                return "
            <span class='text-success fw-bold'>" . ($row->donor_name ?? 'غير محدد') . "</span>
            <small class='text-muted d-block'>ممـوّل</small>
        ";
            })

            ->editColumn('admin_name', function ($row) {
                return $row->admin_name ?? "<span class='text-muted'>-</span>";
            })

            ->editColumn('item_name', function ($row) {
                return "
            <span class='fw-bold text-dark'>{$row->item_name}</span>
            <small class='text-muted d-block'>" . ($row->category_name ?? '-') . "</small>
        ";
            })

            ->editColumn('quantity', function ($row) {
                return "<strong>{$row->quantity}</strong>";
            })

            ->rawColumns([
                'type_badge',
                'reference_badge',
                'reference_name',
                'quantity',
                'admin_name',
                'source_name',
                'item_name'
            ])

            ->make(true);
    }

    public function inventoryMovementsPdf(Request $request)
    {
        $query = DB::table('inventory_transactions as t')
            ->leftJoin('items as i', 'i.id', '=', 't.item_id')
            ->leftJoin('admins as a', 'a.id', '=', 't.admin_id')

            ->leftJoin('campaigns as c', function ($join) {
                $join->on('c.id', '=', 't.reference_id')
                    ->where('t.reference_type', 'campaign');
            })

            ->leftJoin('campaign_camp_deliveries as ccd', function ($join) {
                $join->on('ccd.id', '=', 't.reference_id')
                    ->where('t.reference_type', 'camp_delivery');
            })
            ->leftJoin('camps as camp', 'camp.id', '=', 'ccd.camp_id')

            ->leftJoin('givings as g', 'g.id', '=', 't.giving_id')
            ->leftJoin('doners as d', 'd.id', '=', 'g.doner_id')
            ->leftJoin('categories as cat', 'cat.id', '=', 'i.category_id');

        $query->where('t.reference_type', '!=', 'campaign');

        if ($request->filled('item_id')) {
            $query->where('t.item_id', $request->item_id);
        }

        if ($request->filled('type')) {
            $query->where('t.type', $request->type);
        }

        if ($request->filled('reference_type')) {
            $query->where('t.reference_type', $request->reference_type);
        }

        if ($request->filled('admin_id')) {
            $query->where('t.admin_id', $request->admin_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('t.created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('t.created_at', '<=', $request->to);
        }

        $data = $query->select(
            'i.name as item_name',
            't.type',
            't.quantity',
            't.reference_type',
            'c.title as campaign_name',
            'camp.name as camp_name', // 🔥 جديد
            'd.name as donor_name',
            'a.name as admin_name',
            'cat.name as category_name',
            DB::raw("DATE_FORMAT(t.created_at,'%Y-%m-%d') as date")
        )
            ->orderByDesc('t.id')
            ->get();

        // 🔥 stats (فقط الحركات الفعلية)
        $total_in = $data->where('type', 'IN')->sum('quantity');
        $total_out = $data->where('type', 'OUT')->sum('quantity');

        // 🔥 الرصيد الحقيقي (بدون الحجز)
        $real_in = DB::table('inventory_transactions')
            ->where('type', 'IN')
            ->sum('quantity');

        $real_out = DB::table('inventory_transactions')
            ->where('type', 'OUT')
            ->where('reference_type', '!=', 'campaign') // 🔥 مهم جداً
            ->sum('quantity');

        $real_balance = $real_in - $real_out;

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'dejavusans'
        ]);

        $itemName = null;

        if ($request->item_id) {
            $itemName = DB::table('items')
                ->where('id', $request->item_id)
                ->value('name');
        }

        $html = view('dashboard.reports.inventory_pdf', compact(
            'data',
            'request',
            'total_in',
            'total_out',
            'itemName',
            'real_balance'
        ))->render();

        $mpdf->WriteHTML($html);

        return response()->streamDownload(function () use ($mpdf) {
            echo $mpdf->Output('', 'S');
        }, 'تقرير_المخزن.pdf');
    }



    //تقارير الحملات
    public function campaigns()
    {
        // KPI (مثل ما عملنا)
        $totalCampaigns = DB::table('campaigns')->count();
        $totalQuantity = DB::table('campaigns')->sum('quantity');

        $completed = DB::table('campaign_deliveries')
            ->where('status', 'completed')
            ->count();

        $campsQuantity = DB::table('campaign_camp_deliveries')->sum('quantity');
        $remaining = $campsQuantity - $completed;

        // 🔥 هون الحل
        $camps = DB::table('camps')->select('id', 'name')->get();

        return view('dashboard.reports.campaigns', compact(
            'totalCampaigns',
            'totalQuantity',
            'completed',
            'remaining',
            'camps' // 🔥 مهم
        ));
    }

    public function campaignsAjax(Request $request)
    {

        $query = DB::table('campaigns as c')

            ->leftJoin('campaign_camp_deliveries as ccd', 'c.id', '=', 'ccd.campaign_id')

            ->select(
                'c.id',
                'c.title',
                'c.quantity',
                'c.status',
                DB::raw("DATE_FORMAT(c.created_at,'%Y-%m-%d') as date"),

                // 🔵 الأسر
                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries cd WHERE cd.campaign_id = c.id) as total_families"),

                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries cd WHERE cd.campaign_id = c.id AND cd.status = 'completed') as completed"),

                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries cd WHERE cd.campaign_id = c.id AND cd.status = 'inProgress') as inprogress"),

                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries cd WHERE cd.campaign_id = c.id AND cd.status = 'incomplete') as incomplete"),

                // 🟢 التسليم الفعلي (🔥 المهم)
                DB::raw("(SELECT COUNT(*) FROM family_distributions fd WHERE fd.campaign_id = c.id) as total_delivered"),

                // 🟣 المخيمات
                DB::raw("(SELECT COUNT(*) FROM campaign_camp_deliveries ccd WHERE ccd.campaign_id = c.id) as total_camps"),

                DB::raw("(SELECT COALESCE(SUM(ccd.quantity),0) FROM campaign_camp_deliveries ccd WHERE ccd.campaign_id = c.id) as camps_quantity")
            )

            ->groupBy(
                'c.id',
                'c.title',
                'c.quantity',
                'c.status',
                'c.created_at'
            );

        // 🔎 الفلاتر
        if (!empty($request->status)) {
            $query->where('c.status', $request->status);
        }

        if (!empty($request->camp_id)) {
            $query->whereExists(function ($q) use ($request) {
                $q->select(DB::raw(1))
                    ->from('campaign_camp_deliveries as ccd')
                    ->whereRaw('ccd.campaign_id = c.id')
                    ->where('ccd.camp_id', $request->camp_id);
            });
        }

        if (!empty($request->title)) {
            $query->where('c.title', 'like', '%' . $request->title . '%');
        }

        if (!empty($request->from_date)) {
            $query->whereDate('c.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $query->whereDate('c.created_at', '<=', $request->to_date);
        }

        return DataTables::of($query)

            // 🔥 الحالة الجديدة (المهم)
            ->editColumn('status', function ($row) {

                $delivered = $row->total_delivered;
                $total = $row->quantity;

                // 🟡 ولا تسليم
                if ($delivered == 0) {
                    return '<span class="badge bg-warning">قيد الانتظار</span>';
                }

                // 🟢 اكتملت الكمية (حتى لو في فشل سابق)
                if ($delivered >= $total) {
                    return '<span class="badge bg-success">مكتملة</span>';
                }

                // 🔵 لسا في توزيع
                return '<span class="badge bg-primary">قيد التنفيذ</span>';
            })

            ->addColumn('progress', function ($row) {

                if ($row->quantity == 0) {
                    return '0%';
                }

                $percent = round(($row->total_delivered / $row->quantity) * 100);

                return $percent . '%';
            })

            ->addColumn('family_stats', function ($row) {

                return "
                ✔ {$row->completed} |
                ⏳ {$row->inprogress} |
                ✖ {$row->incomplete}
            ";
            })

            ->addColumn('camp_stats', function ($row) {

                return "
                {$row->total_camps} مخيم<br>
                {$row->camps_quantity} طرد
            ";
            })

            ->addColumn('inventory', function ($row) {

                $remaining = $row->quantity - $row->total_delivered;

                return "
                تم التسليم: {$row->total_delivered}<br>
                المتبقي: {$remaining}
            ";
            })

            ->rawColumns(['status', 'progress', 'family_stats', 'camp_stats', 'inventory'])

            ->make(true);
    }


    public function campaignDetails($id)
    {
        // 🟢 الحملة
        $campaign = DB::table('campaigns')->where('id', $id)->first();

        if (!$campaign) {
            abort(404);
        }

        // 🟡 المخيمات (توزيع الحملة)
        $camps = DB::table('campaign_camp_deliveries as ccd')
            ->join('camps as c', 'c.id', '=', 'ccd.camp_id')
            ->select(
                'c.name',
                'ccd.quantity',
                DB::raw("
                CASE
                    WHEN {$campaign->quantity} > 0
                    THEN ROUND((ccd.quantity / {$campaign->quantity}) * 100)
                    ELSE 0
                END as percent
            ")
            )
            ->where('ccd.campaign_id', $id)
            ->get();

        // 🔵 الأسر (حالة التوزيع)
        $families = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->select(
                DB::raw("SUM(CASE WHEN status='completed' THEN 1 ELSE 0 END) as completed"),
                DB::raw("SUM(CASE WHEN status='inProgress' THEN 1 ELSE 0 END) as inProgress"),
                DB::raw("SUM(CASE WHEN status='incomplete' THEN 1 ELSE 0 END) as failed")
            )
            ->first();

        // 🟠 المخزون (كم انصرف لهذه الحملة فقط)
        $stock = DB::table('inventory_transactions')
            ->where('reference_type', 'camp_delivery')
            ->where('reference_id', $id) // 🔥 أهم تعديل
            ->sum('quantity');

        // 🟣 التمويل (من المخزون - النظام الجديد)
        $funding = DB::table('inventory_transactions as it')

            ->join('givings as g', 'g.id', '=', 'it.giving_id')
            ->join('doners as d', 'd.id', '=', 'g.doner_id')
            ->join('items as i', 'i.id', '=', 'g.item_id')

            ->select(
                'd.name as donor_name',
                'i.name as item_name',
                DB::raw('SUM(it.quantity) as quantity')
            )

            ->where('it.reference_type', 'camp_delivery')

            ->whereIn('it.reference_id', function ($q) use ($id) {
                $q->select('id')
                    ->from('campaign_camp_deliveries')
                    ->where('campaign_id', $id);
            })

            ->groupBy('d.name', 'i.name')
            ->get();
        // 🔥 نسبة الإنجاز
        $completed = $families->completed ?? 0;

        $progress = $campaign->quantity > 0
            ? round(($completed / $campaign->quantity) * 100)
            : 0;

        return view('dashboard.reports.campaign_details', compact(
            'campaign',
            'camps',
            'families',
            'stock',
            'funding',
            'progress'
        ));
    }

    public function campaignFamiliesPdf($campaign_id, $camp_id)
    {
        // 🟢 الحملة
        $campaign = DB::table('campaigns')->where('id', $campaign_id)->first();

        // 🟢 المخيم
        $camp = DB::table('camps')->where('id', $camp_id)->first();

        // 🔵 الأسر (نفس الجدول عندك)
        $families = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->select(
                'f.name',
                'f.id_number',
                'f.family_member as members_count',
                'cd.status'
            )
            ->where('cd.campaign_id', $campaign_id)
            ->orderBy('f.name')
            ->get();

        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'default_font' => 'dejavusans'
        ]);

        $html = view('dashboard.campaign_deliveries.campaign_pdf', compact(
            'campaign',
            'camp',
            'families'
        ))->render();

        $mpdf->WriteHTML($html);

        return response()->streamDownload(function () use ($mpdf) {
            echo $mpdf->Output('', 'S');
        }, 'تقرير_الحملة.pdf');
    }
}
