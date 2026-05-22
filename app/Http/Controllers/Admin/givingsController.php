<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Doner;
use App\Models\Giving;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Mpdf\Mpdf;

class givingsController extends Controller
{
    public function index()
    {
        $doners = Doner::select('id', 'name')->get();
        $items  = DB::table('items')->select('id', 'name')->get();

        // 🔥 إحصائيات
        $totalStock = DB::table('givings')->where('isDelete', 0)->sum('quantity');
        $totalItems = DB::table('items')->count();
        $totalBatches = DB::table('givings')->where('isDelete', 0)->count();

        return view('dashboard.givings.index', compact(
            'doners',
            'items',
            'totalStock',
            'totalItems',
            'totalBatches'
        ));
    }


    public function AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $givings = DB::table('givings')
                ->leftJoin('items', 'items.id', '=', 'givings.item_id')
                ->leftJoin('doners', 'doners.id', '=', 'givings.doner_id');

            // 🔍 فلترة
            if (!empty($request->item_id)) {
                $givings->where('givings.item_id', $request->item_id);
            }

            if (!empty($request->doner_id)) {
                $givings->where('givings.doner_id', $request->doner_id);
            }

            if (!empty($request->month)) {
                $month = Carbon::parse($request->month);
                $start = $month->copy()->startOfMonth()->startOfDay();
                $end   = $month->copy()->endOfMonth()->endOfDay();
                $givings->whereBetween('givings.created_at', [$start, $end]);
            }

            $givings = $givings->select(
                'givings.id',

                // 🔥 الأصلي من المخزون
                DB::raw('(SELECT COALESCE(SUM(quantity),0)
                      FROM inventory_transactions
                      WHERE giving_id = givings.id AND type = "IN") as original_quantity'),

                // 🔥 المتبقي = IN - OUT
                DB::raw('(
                (SELECT COALESCE(SUM(quantity),0) FROM inventory_transactions WHERE giving_id = givings.id AND type = "IN")
                -
                (SELECT COALESCE(SUM(quantity),0) FROM inventory_transactions WHERE giving_id = givings.id AND type = "OUT")
            ) as quantity'),

                DB::raw("DATE_FORMAT(givings.created_at,'%Y-%m-%d') as Date"),

                'items.name as item_name',
                'doners.name as doner_name'
            )
                ->where('givings.isDelete', 0)
                ->orderBy('givings.id', 'desc')
                ->get();

            return DataTables::of($givings)

                ->addColumn('actions', function ($g) {
                    return '
                <a href="/dashboard/givings/edit/' . $g->id . '" class="Popup">
                    <i class="la la-edit icon-xl text-primary"></i>
                </a>
                <a href="/dashboard/givings/delete/' . $g->id . '"
                   data-name="' . htmlspecialchars($g->item_name) . '"
                   class="ConfirmLink">
                    <i class="fa fa-trash-alt icon-md text-danger"></i>
                </a>
                <a href="/dashboard/givings/show/' . $g->id . '">
                    <i class="la la-eye icon-xl text-success px-1"></i>
                </a>
                ';
                })

                ->editColumn('item_name', function ($g) {
                    return "<span class='badge bg-primary'>$g->item_name</span>";
                })

                ->editColumn('doner_name', function ($g) {
                    return $g->doner_name
                        ? "<span>$g->doner_name</span>"
                        : "<span class='text-muted'>لا يوجد</span>";
                })

                ->editColumn('original_quantity', function ($g) {
                    return "<span class='badge bg-info'>$g->original_quantity</span>";
                })

                ->editColumn('quantity', function ($g) {
                    return "<span class='badge bg-success'>$g->quantity</span>";
                })

                ->addColumn('status', function ($g) {

                    if ($g->quantity == 0) {
                        return "<span class='badge bg-danger'>منتهي</span>";
                    } elseif ($g->quantity < $g->original_quantity) {
                        return "<span class='badge bg-warning'>جزئي</span>";
                    } else {
                        return "<span class='badge bg-success'>متوفر</span>";
                    }
                })

                ->rawColumns([
                    'actions',
                    'item_name',
                    'doner_name',
                    'original_quantity',
                    'quantity',
                    'status'
                ])

                ->make(true);
        }
    }


    public function create()
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $doners     = Doner::select('id', 'name')->orderBy('name')->get();
        $items    = Item::select('id', 'name')->orderBy('name')->get();
        return view('dashboard.givings.create', compact('categories', 'doners', 'items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id'   => 'required|exists:items,id',
            'quantity'  => 'required|integer|min:1',
            'doner_id'  => 'nullable|exists:doners,id',
            'notes'     => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {

            // 🔹 إنشاء الدفعة (Batch)
            $giving = Giving::create([
                'item_id'           => $request->item_id,
                'doner_id'          => $request->doner_id,
                'quantity'          => $request->quantity,
                'original_quantity' => $request->quantity,
                'notes' => $request->notes,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            // 🔹 تسجيل حركة المخزون (IN)
            DB::table('inventory_transactions')->insert([
                'item_id'        => $request->item_id, // 🔥 مهم
                'giving_id'      => $giving->id,
                'type'           => 'IN',
                'quantity'       => $request->quantity,
                'reference_type' => 'giving',
                'reference_id'   => $giving->id,
                'admin_id'       => auth()->guard('admin')->id(),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg'    => 'تمت إضافة العطاء بنجاح'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg'    => 'حدث خطأ أثناء إضافة العطاء',
                'error'  => $e->getMessage()
            ], 500);
        }
    }


    public function edit($id)
    {
        $giving     = Giving::findOrFail($id);
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $doners     = Doner::select('id', 'name')->orderBy('name')->get();

        return view('dashboard.givings.edit', compact('giving', 'categories', 'doners'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'name'        => 'required|string|min:2|max:255',
                'quantity'    => 'required|integer|min:1',
                'category_id' => 'required|exists:categories,id',
                'doner_id'    => 'required|exists:doners,id',
                'notes'     => 'nullable|string|max:1000',

            ],
            [
                'name.required' => 'الاسم مطلوب',
                'name.string' => 'الاسم يجب ان يكون نص',
                'name.min' => 'الاسم يجب ان يكون علي الاقل 2 احرف',
                'name.max' => 'الاسم يجب ان لا يتعدي 255 حرف',
                'quantity.required' => 'الكمية مطلوبة',
                'quantity.integer' => 'الكمية يجب ان تكون رقم',
                'quantity.min' => 'اقل كمية  يجب ان تكون 1',
                'category_id.required' => 'تحديد الفئة مطلوب',
                'doner_id.required' => 'تحديد الممول مطلوب',

            ]
        );

        $giving = Giving::findOrFail($id);
        $giving->update($request->only('name', 'quantity', 'category_id', 'doner_id'));

        return response()->json(['status' => 1, 'msg' => 'تم تحديث بيانات العطاء بنجاح']);
    }

    public function delete($id)
    {
        Giving::findOrFail($id)->delete();
        return response()->json(['status' => 1, 'msg' => 'تم حذف العطاء بنجاح']);
    }


   public function show($id)
{
    // 🔹 جلب بيانات العطاء (كما هي)
    $giving = DB::table('givings')
        ->join('items', 'items.id', '=', 'givings.item_id')
        ->leftJoin('doners', 'doners.id', '=', 'givings.doner_id')
        ->select(
            'givings.*',
            'items.name as item_name',
            'doners.name as donor_name'
        )
        ->where('givings.id', $id)
        ->first();

    // 🔹 سحب الحملات (كما هو)
    $campaigns = DB::table('campaign_giving')
        ->join('campaigns', 'campaigns.id', '=', 'campaign_giving.campaign_id')
        ->select(
            'campaigns.id',
            'campaigns.title',
            'campaign_giving.quantity',
            DB::raw("'campaign' as type"),
            DB::raw("DATE_FORMAT(campaigns.created_at,'%Y-%m-%d') as date")
        )
        ->where('campaign_giving.giving_id', $id);

    // 🔹 السحب اليدوي (كما هو)
    $manual = DB::table('inventory_transactions')
        ->select(
            DB::raw("NULL as id"),
            DB::raw("'سحب يدوي' as title"),
            'quantity',
            DB::raw("'manual' as type"),
            DB::raw("DATE_FORMAT(created_at,'%Y-%m-%d') as date")
        )
        ->where('giving_id', $id)
        ->where('type', 'OUT')
        ->where(function ($q) {
            $q->whereNull('reference_type')
                ->orWhere('reference_type', 'manual');
        });

    // 🔥 دمج النتائج (كما هو)
    $campaigns = $campaigns
        ->unionAll($manual)
        ->orderBy('date', 'desc')
        ->get();

    // ================================
    // 🔥🔥 التعديل الجديد (المهم)
    // ================================

    // ✅ الكمية الأصلية من المخزون (IN)
    $original = DB::table('inventory_transactions')
        ->where('giving_id', $id)
        ->where('type', 'IN')
        ->sum('quantity');

    // ✅ الكمية المصروفة (OUT)
    $used = DB::table('inventory_transactions')
        ->where('giving_id', $id)
        ->where('type', 'OUT')
        ->sum('quantity');

    // ✅ المتبقي الحقيقي
    $remaining = $original - $used;

    // ✅ النسبة
    $percentage = $original > 0
        ? round(($used / $original) * 100)
        : 0;

    // ================================
    // 🔥 نهاية التعديل
    // ================================

    return view('dashboard.givings.show', compact(
        'giving',
        'campaigns',
        'used',
        'percentage',
        'original',
        'remaining'
    ));
}

    public function AjaxDTShow(Request $request, $id)
{
    if ($request->ajax()) {

        $query = DB::table('inventory_transactions as it')
            ->leftJoin('campaigns as c', function ($join) {
                $join->on('it.reference_id', '=', 'c.id')
                     ->where('it.reference_type', 'camp_delivery');
            })

            // 🔥 نفس أسلوبك
            ->select(
                'it.id',
                'it.quantity',
                'it.type',
                'it.reference_type',
                'it.created_at',
                'c.title as campaign_name'
            )

            ->where('it.giving_id', $id)
            ->where('it.type', 'OUT'); // 🔥 فقط السحب

        return DataTables::of($query)

            ->addIndexColumn()

            // 🔹 نوع السحب
            ->addColumn('withdraw_type', function ($row) {

                if ($row->reference_type == 'camp_delivery') {
                    return '<span class="badge bg-primary">حملة</span>';
                }

                return '<span class="badge bg-secondary">يدوي</span>';
            })

            // 🔹 اسم الجهة
            ->addColumn('reference_name', function ($row) {

                if ($row->reference_type == 'camp_delivery') {
                    return $row->campaign_name ?? '-';
                }

                return 'سحب يدوي';
            })

            // 🔹 الكمية
            ->editColumn('quantity', function ($row) {
                return "<span class='badge bg-info'>{$row->quantity}</span>";
            })

            // 🔹 الحالة
            ->addColumn('status', function ($row) {
                return "<span class='badge bg-success'>تم السحب</span>";
            })

            // 🔹 التاريخ
            ->editColumn('created_at', function ($row) {
                return date('Y-m-d H:i', strtotime($row->created_at));
            })

            ->rawColumns([
                'withdraw_type',
                'reference_name',
                'quantity',
                'status'
            ])

            ->make(true);
    }
}



 public function exportPdf($id)
{
    $giving = DB::table('givings')
        ->join('items', 'items.id', '=', 'givings.item_id')
        ->leftJoin('doners', 'doners.id', '=', 'givings.doner_id')
        ->select(
            'givings.*',
            'items.name as item_name',
            'doners.name as donor_name'
        )
        ->where('givings.id', $id)
        ->first();

    // ================================
    // 🔥🔥 السحب الموحد (حملات + يدوي)
    // ================================
    $withdrawals = DB::table('inventory_transactions as it')
        ->leftJoin('campaigns as c', function ($join) {
            $join->on('it.reference_id', '=', 'c.id')
                 ->where('it.reference_type', 'camp_delivery');
        })
        ->select(
            'it.quantity',
            'it.reference_type',
            DB::raw("DATE_FORMAT(it.created_at,'%Y-%m-%d') as date"),
            'c.title as campaign_name'
        )
        ->where('it.giving_id', $id)
        ->where('it.type', 'OUT')
        ->orderBy('it.created_at', 'desc')
        ->get();

    // ================================
    // 🔥 الحسابات من المخزون
    // ================================

    // ✅ الأصلي (IN)
    $original = DB::table('inventory_transactions')
        ->where('giving_id', $id)
        ->where('type', 'IN')
        ->sum('quantity');

    // ✅ المصروف (OUT)
    $used = DB::table('inventory_transactions')
        ->where('giving_id', $id)
        ->where('type', 'OUT')
        ->sum('quantity');

    // ✅ المتبقي
    $remaining = $original - $used;

    // ✅ النسبة
    $percentage = $original > 0
        ? round(($used / $original) * 100)
        : 0;

    // ================================

    $html = view('dashboard.givings.pdf', compact(
        'giving',
        'withdrawals',
        'used',
        'percentage',
        'original',
        'remaining'
    ))->render();

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'default_font' => 'Cairo',
    ]);

    $mpdf->WriteHTML($html);

    $fileName = 'تقرير عطاء ' . trim($giving->item_name) . '.pdf';

    return response()->streamDownload(function () use ($mpdf) {
        echo $mpdf->Output('', 'S');
    }, $fileName);
}
}
