<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory_transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class InventoryController extends Controller
{

    public function index()
    {
        $stats = DB::table('inventory_transactions')
            ->selectRaw("
            COUNT(DISTINCT item_id) as items,
            SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in,
            SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out
        ")
            ->first();


        $lowItems = DB::table('inventory_transactions')
            ->select(
                'item_id',
                DB::raw("SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out")
            )
            ->groupBy('item_id')
            ->get()
            ->filter(function ($item) {

                $total = $item->total_in ?? 0;
                $stock = ($item->total_in ?? 0) - ($item->total_out ?? 0);

                if ($total == 0 || $stock <= 0) return false;

                $percentage = ($stock / $total) * 100;

                return $percentage <= 30;
            })
            ->count();


        $latest = DB::table('inventory_transactions as t')
            ->join('items as i', 'i.id', '=', 't.item_id')
            ->select(
                'i.name as item_name',
                't.type',
                't.quantity',
                't.created_at',

                DB::raw("
                (
                    SELECT
                        SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END)
                        -
                        SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END)
                    FROM inventory_transactions
                    WHERE item_id = t.item_id
                ) as stock
            ")
            )
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.inventory.index', compact('stats', 'latest', 'lowItems'));
    }


    public function AjaxDT(Request $request)
    {
        $query = DB::table('items as i')
            ->Join('inventory_transactions as t', 't.item_id', '=', 'i.id')
            ->select(
                'i.id as item_id',
                'i.name as item_name',

                // 🔹 الداخل
                DB::raw("
                COALESCE(SUM(CASE WHEN t.type = 'IN' THEN t.quantity ELSE 0 END),0)
                as total_in
            "),

                // 🔹 الخارج
                DB::raw("
                COALESCE(SUM(CASE WHEN t.type = 'OUT' THEN t.quantity ELSE 0 END),0)
                as total_out
            "),

                // 🔹 الرصيد الحقيقي (محاسبي)
                DB::raw("
                COALESCE(SUM(CASE WHEN t.type = 'IN' THEN t.quantity ELSE 0 END),0)
                -
                COALESCE(SUM(CASE WHEN t.type = 'OUT' THEN t.quantity ELSE 0 END),0)
                as stock
            "),

                // 🔥 المحجوز
                DB::raw("
                COALESCE((
                    SELECT SUM(quantity)
                    FROM inventory_reservations
                    WHERE item_id = i.id
                    AND status = 'active'
                ),0)
                as reserved
            "),

                // 🔥 المتاح
                DB::raw("
                (
                    COALESCE(SUM(CASE WHEN t.type = 'IN' THEN t.quantity ELSE 0 END),0)
                    -
                    COALESCE(SUM(CASE WHEN t.type = 'OUT' THEN t.quantity ELSE 0 END),0)
                )
                -
                COALESCE((
                    SELECT SUM(quantity)
                    FROM inventory_reservations
                    WHERE item_id = i.id
                    AND status = 'active'
                ),0)
                as available
            ")
            )
            ->groupBy('i.id', 'i.name');

        return DataTables::of($query)

            ->editColumn('total_in', fn($row) => $row->total_in ?? 0)
            ->editColumn('total_out', fn($row) => $row->total_out ?? 0)
            ->editColumn('stock', fn($row) => $row->stock ?? 0)

            // 🔥 الجديد
            ->editColumn('reserved', fn($row) => $row->reserved ?? 0)
            ->editColumn('available', fn($row) => $row->available ?? 0)

            // 🔥 الحالة (صار يعتمد على المتاح)
            ->addColumn('status', function ($row) {

                $total = $row->total_in ?? 0;
                $available = $row->available ?? 0;

                if ($available <= 0) {
                    return '<span class="badge bg-danger"> محجوز بالكامل</span>';
                }

                if ($total == 0) {
                    return '<span class="badge bg-secondary">غير معروف</span>';
                }

                $percentage = ($available / $total) * 100;

                if ($percentage <= 10) {
                    return '<span class="badge bg-danger">قليل جداً</span>';
                }

                if ($percentage <= 30) {
                    return '<span class="badge bg-warning text-dark">منخفض</span>';
                }

                return '<span class="badge bg-success">متوفر</span>';
            })

            // 🔥 زر التفاصيل
            ->addColumn('actions', function ($row) {
                return '
                <a href="/dashboard/inventory/show/' . $row->item_id . '">
                    <i class="la la-eye icon-xl text-success px-1" title="عرض التفاصيل"></i>
                </a>
            ';
            })

            ->rawColumns(['status', 'actions'])
            ->make(true);
    }
    public function show($id)
    {
        $item = DB::table('items')->where('id', $id)->first();

        $stats = DB::table('inventory_transactions')
            ->where('item_id', $id)
            ->select(
                DB::raw("SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out")
            )
            ->first();

        $transactions = DB::table('inventory_transactions as t')
            ->leftJoin('admins as a', 'a.id', '=', 't.admin_id')
            ->select(
                't.*',
                'a.name as admin_name'
            )
            ->where('t.item_id', $id)
            ->orderByDesc('t.id')
            ->get();

        return view('dashboard.inventory.show', compact('item', 'stats', 'transactions'));
    }

    public function AjaxDTShow(Request $request, $id)
    {
        if ($request->ajax()) {

            $transactions = DB::table('inventory_transactions as t')
                ->leftJoin('admins as a', 'a.id', '=', 't.admin_id')
                ->select(
                    't.id',
                    't.type',
                    't.quantity',
                    'a.name as admin_name',
                    DB::raw("DATE_FORMAT(t.created_at,'%d-%m-%Y | %h:%i %p') as date")
                )
                ->where('t.item_id', $id)
                ->orderByDesc('t.id');

            return DataTables::of($transactions)

                ->addColumn('type_badge', function ($t) {
                    return $t->type == 'IN'
                        ? "<span class='badge bg-success'>إدخال</span>"
                        : "<span class='badge bg-danger'>سحب</span>";
                })

                ->editColumn('quantity', function ($t) {
                    return "<span class='fw-bold'>{$t->quantity}</span>";
                })

                ->editColumn('admin_name', function ($t) {
                    return $t->admin_name ?? "<span class='text-muted'>-</span>";
                })

                ->addColumn('actions', function ($t) {
                    return '
                    <a href="/dashboard/inventory/transaction/' . $t->id . '"
                       class="Popup" title="عرض">
                        <i class="la la-eye icon-xl text-success px-1"></i>
                    </a>
                ';
                })

                ->rawColumns([
                    'type_badge',
                    'quantity',
                    'admin_name',
                    'actions'
                ])

                ->make(true);
        }
    }

    public function create()
    {
        $items = DB::table('items as i')
            ->select(
                'i.id',
                'i.name',
                DB::raw("
                (
                    (SELECT COALESCE(SUM(
                        CASE WHEN type='IN' THEN quantity ELSE 0 END
                    ),0)
                    -
                    COALESCE(SUM(
                        CASE WHEN type='OUT' THEN quantity ELSE 0 END
                    ),0)
                    FROM inventory_transactions
                    WHERE item_id = i.id)
                )
                -
                (
                    SELECT COALESCE(SUM(quantity),0)
                    FROM inventory_reservations
                    WHERE item_id = i.id
                    AND status = 'active'
                )
            as stock
            ")
            )
            ->get()
            ->filter(function ($item) {
                return $item->stock > 0;
            })
            ->values();
        return view('dashboard.inventory.create_withdrow_inventory', compact('items'));
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'item_id'   => 'required|exists:items,id',
            'giving_id' => 'required|exists:givings,id',
            'quantity'  => 'required|integer|min:1',
            'notes'     => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {

            // 🔒 قفل العطاء
            $giving = DB::table('givings')
                ->where('id', $request->giving_id)
                ->lockForUpdate()
                ->first();

            if (!$giving) {
                DB::rollBack();
                // return response()->json(['message' => '❌ العطاء غير موجود'], 404);
                return response()->json(['status' => 0, 'msg' => 'العطاء غير موجود']);
            }

            // 🔥 تحقق من العطاء
            if ($request->quantity > $giving->quantity) {
                DB::rollBack();

                return response()->json(['status' => 0, 'msg' => '❌ الكمية أكبر من المتوفر في العطاء (' . $giving->quantity . ')']);
            }

            // 🔥 حساب المخزون الحقيقي
            $stock = DB::table('inventory_transactions')
                ->where('item_id', $request->item_id)
                ->selectRaw("
                COALESCE(SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END),0)
                -
                COALESCE(SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END),0)
            as stock
            ")
                ->first()->stock ?? 0;

            // 🔥 المحجوز
            $reserved = DB::table('inventory_reservations')
                ->where('item_id', $request->item_id)
                ->where('status', 'active')
                ->sum('quantity');

            $available = $stock - $reserved;

            // ❌ منع السحب
            if ($request->quantity > $available) {
                DB::rollBack();

                return response()->json(['status' => 0, 'msg' => '❌ الكمية أكبر من المتوفر في المخزن (' . $available . ')']);
            }

            // 🔥 خصم من العطاء
            DB::table('givings')
                ->where('id', $giving->id)
                ->update([
                    'quantity' => DB::raw('quantity - ' . $request->quantity)
                ]);

            // 🔥 تسجيل الحركة
            DB::table('inventory_transactions')->insert([
                'item_id'        => $request->item_id,
                'giving_id'      => $request->giving_id,
                'type'           => 'OUT',
                'quantity'       => $request->quantity,
                'reference_type' => 'manual',
                'reference_id'   => null,
                'admin_id'       => auth()->id(),
                'notes'          => $request->notes,
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg'    => '✅ تم السحب بنجاح'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => '❌ خطأ أثناء العملية',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getGivings(Request $request)
    {
        $givings = DB::table('givings')
            ->leftJoin('doners', 'doners.id', '=', 'givings.doner_id')
            ->where('givings.item_id', $request->item_id)
            ->where('givings.quantity', '>', 0)
            ->select(
                'givings.id',
                'givings.quantity',
                'doners.name as donor_name'
            )
            ->get();

        return response()->json($givings);
    }

    public function stats()
    {
        $stats = DB::table('inventory_transactions')
            ->selectRaw("
            COUNT(DISTINCT item_id) as items,
            SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in,
            SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out
        ")
            ->first();

        // 🔥 نحسب المواد منخفضة بطريقة أبسط
        $lowItems = DB::table('inventory_transactions')
            ->select(
                'item_id',
                DB::raw("SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) as total_in"),
                DB::raw("SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END) as total_out")
            )
            ->groupBy('item_id')
            ->havingRaw("
            (SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) -
             SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END)) > 0
        ")
            ->havingRaw("
            (SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) -
             SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END))
            <=
            (SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END) * 0.3)
        ")
            ->count();

        return response()->json([
            'items' => $stats->items ?? 0,
            'total_in' => $stats->total_in ?? 0,
            'total_out' => $stats->total_out ?? 0,
            'low' => $lowItems
        ]);
    }

  public function showTransaction($id)
{
    $transaction = Inventory_transaction::with(['campaign', 'giving', 'admin','campDelivery'])->findOrFail($id);

    $typeText = '';
    $description = '';

    // 🟢 إدخال
    if ($transaction->type == 'IN') {

        $typeText = 'إدخال';

        // إذا من عطاء
        if ($transaction->reference_type == 'giving') {
            $description = 'إدخال للمخزن (عطاء)';
        } else {
            $description = $transaction->notes ?? 'إدخال للمخزن';
        }
    }

    // 🔴 سحب
    else {

        // 🔹 سحب لمخيم (Camp Delivery)
        if ($transaction->reference_type == 'camp_delivery') {

            $typeText = 'سحب للمخيم';

            $campDelivery = DB::table('campaign_camp_deliveries')
                ->where('id', $transaction->reference_id)
                ->first();

            if ($campDelivery) {
                $description = "تسليم مخيم رقم {$campDelivery->camp_id} من حملة {$campDelivery->campaign_id}";
            } else {
                $description = $transaction->notes ?? 'سحب للمخيم';
            }
        }

        // 🔹 سحب لحملة مباشرة
        elseif ($transaction->reference_type == 'campaign') {

            $typeText = 'سحب لحملة';

            $description = optional($transaction->campaign)->title
                ? "حملة: " . $transaction->campaign->title
                : ($transaction->notes ?? 'سحب لحملة');
        }

        // 🔹 سحب من عطاء (نادر بس احتياط)
        elseif ($transaction->reference_type == 'giving') {

            $typeText = 'سحب من عطاء';

            $description = optional($transaction->giving)->id
                ? "عطاء رقم " . $transaction->giving->id
                : ($transaction->notes ?? 'سحب');
        }

        // 🔹 سحب يدوي
        else {

            $typeText = 'سحب يدوي';
            $description = $transaction->notes ?? 'سحب من المخزن';
        }
    }

    return view('dashboard.inventory.transaction_details', compact('transaction', 'typeText', 'description'));
}

    public function ledgerAjax(Request $request, $id)
    {
        if ($request->ajax()) {

            $data = DB::table('inventory_transactions as t')
                ->where('t.item_id', $id)
                ->orderBy('t.created_at', 'asc')
                ->select(
                    't.id',
                    't.type',
                    't.quantity',
                    't.reference_type',

                    DB::raw("DATE_FORMAT(t.created_at,'%Y-%m-%d') as date")
                )
                ->get();

            // 🔥 حساب الرصيد التراكمي
            $balance = 0;

            foreach ($data as $row) {

                if ($row->type == 'IN') {
                    $balance += $row->quantity;
                    $row->in = $row->quantity;
                    $row->out = '-';
                } else {
                    $balance -= $row->quantity;
                    $row->in = '-';
                    $row->out = $row->quantity;
                }

                $row->balance = $balance;
            }

            return DataTables::of($data)

                ->addColumn('type_badge', function ($row) {

                    if ($row->type == 'IN') {
                        return "<span class='badge bg-success'>إدخال</span>";
                    }

                    if ($row->reference_type == 'campaign') {
                        return "<span class='badge bg-primary'>صرف حملة</span>";
                    }

                    if ($row->reference_type == 'camp_delivery') {
                        return "<span class='badge bg-danger'>سحب</span>";
                    }

                    if ($row->reference_type == 'manual') {
                        return "<span class='badge bg-warning'>سحب يدوي</span>";
                    }

                    return "<span class='badge bg-secondary'>-</span>";
                })

                ->editColumn('in', function ($row) {
                    return $row->in == '-'
                        ? "<span class='text-muted'>-</span>"
                        : "<span class='text-success fw-bold'>{$row->in}</span>";
                })

                ->editColumn('out', function ($row) {
                    return $row->out == '-'
                        ? "<span class='text-muted'>-</span>"
                        : "<span class='text-danger fw-bold'>{$row->out}</span>";
                })

                ->editColumn('balance', function ($row) {
                    return "<strong>{$row->balance}</strong>";
                })

                ->rawColumns(['type_badge', 'in', 'out', 'balance'])

                ->make(true);
        }
    }
}
