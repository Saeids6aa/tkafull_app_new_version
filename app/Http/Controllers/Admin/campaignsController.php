<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Camp;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Doner;
use App\Models\Item;
use App\Services\CampaignTargetEngine;
use App\Services\CampaignTargetService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class campaignsController extends Controller
{
    public function index()
    {
        return view('dashboard.campaigns.index');
    }

    public function AjaxDT(Request $request)
    {
        if (request()->ajax()) {

            $campaigns = DB::table('campaigns')
                ->join('categories', 'categories.id', '=', 'campaigns.category_id')
                ->join('admins', 'admins.id', '=', 'campaigns.admin_id')

                ->leftJoin('campaign_camp', 'campaign_camp.campaign_id', '=', 'campaigns.id')

                // 🔥 القديم (ما حذفناه)
                ->leftJoin('inventory_reservations as r', 'r.campaign_id', '=', 'campaigns.id')

                // 🔥🔥 الجديد (المصدر الحقيقي)
                ->leftJoin('inventory_transactions as it', function ($join) {
                    $join->on('it.reference_id', '=', 'campaigns.id')
                        ->where('it.reference_type', 'camp_delivery')
                        ->where('it.type', 'OUT');
                });


            if (!empty($request->status)) {
                $campaigns->where('campaigns.status', $request->status);
            }

            if (!empty($request->category_id)) {
                $campaigns->where('campaigns.category_id', 'like', '%' . $request->category_id . '%');
            }

            $campaigns->select(
                'campaigns.id',
                'campaigns.title',
                'campaigns.quantity',
                'campaigns.status',
                'campaigns.created_at',

                'categories.name as categoryName',
                'admins.name as adminName',

                DB::raw("DATE_FORMAT(campaigns.created_at,'%Y-%m-%d') as Date"),

                // ================================
                // 🔥 القديم (تركناه)
                // ================================
                DB::raw("COALESCE(SUM(r.quantity),0) as reserved_old"),
                DB::raw("COALESCE(SUM(r.used_quantity),0) as used_old"),

                // ================================
                // 🔥🔥 الجديد (الصح)
                // ================================
                DB::raw("
                COALESCE(SUM(it.quantity),0)
                as used
            "),

                DB::raw("
                campaigns.quantity - COALESCE(SUM(it.quantity),0)
                as remaining
            ")
            )
                ->orderBy('campaigns.id', 'desc')
                ->where('campaigns.isDelete', 0)
                ->groupBy(
                    'campaigns.id',
                    'campaigns.title',
                    'campaigns.quantity',
                    'campaigns.status',
                    'campaigns.created_at',
                    'categories.name',
                    'admins.name'
                );
            // 🔍 فلتر الحالة
            if (!empty($request->status)) {
                $campaigns->where('campaigns.status', $request->status);
            }

            // 🔍 فلتر المخيم
            if (!empty($request->camp_id)) {
                $campaigns->where('campaign_camp.camp_id', $request->camp_id);
            }

            // 🔍 فلتر الفئة
            if (!empty($request->category_id)) {
                $campaigns->where('campaigns.category_id', $request->category_id);
            }

            // 🔍 فلتر الشهر
            if (!empty($request->month)) {
                $month = \Carbon\Carbon::parse($request->month);

                $start = $month->copy()->startOfMonth();
                $end   = $month->copy()->endOfMonth();

                $campaigns->whereBetween('campaigns.created_at', [$start, $end]);
            }
            return DataTables::of($campaigns)

                ->addColumn('actions', function ($row) {
                    return '
                <a href="/dashboard/campaigns/edit/' . $row->id . '"
                   data-id="' . $row->id . '"
                   class="Popup">
                    <i class="la la-edit icon-xl" style="color:blue;padding:4px"></i>
                </a>

                <a href="/dashboard/campaigns/delete/' . $row->id . '"
                   data-id="' . $row->id . '"
                   data-name="' . htmlspecialchars($row->title) . '"
                   class="ConfirmLink">
                    <i class="fa fa-trash-alt icon-md" style="color:red"></i>
                </a>
                ';
                })

                ->editColumn('adminName', function ($row) {
                    return "<span class='badge badge-info'>$row->adminName</span>";
                })

                // ================================
                // 🔥 العرض النهائي (من الجديد)
                // ================================
                ->editColumn('reserved', fn($row) => $row->reserved_old ?? 0) // القديم بس تركناه
                ->editColumn('used', fn($row) => $row->used ?? 0) // الجديد
                ->editColumn('remaining', fn($row) => $row->remaining ?? 0) // الجديد

                // 🔥 الحالة
                ->editColumn('status', function ($row) {

                    if ($row->status == 'Finished') {
                        return '<span class="badge bg-success">مكتملة</span>';
                    }

                    if ($row->used > 0) {
                        return '<span class="badge bg-warning text-dark">جزئي</span>';
                    }

                    return '<span class="badge bg-primary">قيد العمل</span>';
                })

                ->rawColumns(['actions', 'adminName', 'status'])
                ->make(true);
        }
    }


    public function create()
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $camps     = Camp::select('id', 'name')->orderBy('name')->get();
        $doners     = Doner::select('id', 'name')->orderBy('name')->get();

        $items = DB::table('items as i')
            ->leftJoin('inventory_transactions as t', 't.item_id', '=', 'i.id')
            ->select(
                'i.id',
                'i.name',
                DB::raw("
                (
                    COALESCE(SUM(CASE WHEN t.type='IN' THEN t.quantity ELSE 0 END),0)
                    -
                    COALESCE(SUM(CASE WHEN t.type='OUT' THEN t.quantity ELSE 0 END),0)
                )
                -
                COALESCE((
                    SELECT SUM(quantity - used_quantity)
                    FROM inventory_reservations
                    WHERE item_id = i.id
                    AND status = 'active'
                ),0)
                as stock
            ")
            )
            ->groupBy('i.id', 'i.name')
            ->having('stock', '>', 0)
            ->orderBy('i.name')
            ->get();

        return view('dashboard.campaigns.create', compact('categories', 'camps', 'doners', 'items'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {

            /*
        ----------------------------------
        1. Validation
        ----------------------------------
        */
            $request->validate([
                'title'    => 'required|string|min:3|max:255',
                'item_id'  => 'required|exists:items,id',
                'quantity' => 'required|integer|min:1',
                'doner_id' => 'nullable|exists:doners,id',
            ]);

            $admin_id = auth()->guard('admin')->id();
            $now = now();

            /*
        ----------------------------------
        2. جلب المادة
        ----------------------------------
        */
            $item = DB::table('items')->where('id', $request->item_id)->first();

            if (!$item) {
                return response()->json([
                    'status' => 0,
                    'msg'    => 'المادة غير موجودة'
                ]);
            }

            /*
        ----------------------------------
        3. حساب المخزون الحقيقي (IN - OUT)
        ----------------------------------
        */
            $stock = DB::table('inventory_transactions')
                ->where('item_id', $request->item_id)
                ->selectRaw("
                COALESCE(SUM(CASE WHEN type='IN' THEN quantity ELSE 0 END),0)
                -
                COALESCE(SUM(CASE WHEN type='OUT' THEN quantity ELSE 0 END),0)
                as stock
            ")
                ->value('stock');

            /*
        ----------------------------------
        4. حساب المحجوز في الحملات
        ----------------------------------
        */
            $reserved = DB::table('inventory_reservations')
                ->where('item_id', $request->item_id)
                ->where('status', 'active')
                ->sum(DB::raw('quantity - used_quantity'));

            /*
        ----------------------------------
        5. المتاح الحقيقي
        ----------------------------------
        */
            $available = $stock - $reserved;

            if ($available < $request->quantity) {
                DB::rollBack();

                return response()->json([
                    'status' => 0,
                    'msg'    => 'الكمية غير متوفرة (المتاح: ' . $available . ')'
                ]);
            }

            /*
        ----------------------------------
        6. إنشاء الحملة
        ----------------------------------
        */
            $campaign_id = DB::table('campaigns')->insertGetId([
                'title'       => $request->title,
                'description' => $request->description,

                'item_id'     => $request->item_id,
                'category_id' => $item->category_id,

                'admin_id'    => $admin_id,
                'quantity'    => $request->quantity,

                'need_level'          => $request->need_level,
                'has_income'          => $request->has_income,
                'humanitarian_status' => $request->humanitarian_status,
                'special_need_type'   => $request->special_need_type,

                'child_age_from' => $request->child_age_from,
                'child_age_to'   => $request->child_age_to,

                'status' => 'family_distribution',

                'doner_id' => $request->doner_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('inventory_reservations')->insert([
                'item_id'     => $request->item_id,
                'campaign_id' => $campaign_id,
                'quantity'    => $request->quantity,
                'status'      => 'active',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);


            /*
        ----------------------------------
        7. حفظ المخيمات
        ----------------------------------
        */
            if ($request->camps) {

                $campRows = [];

                foreach ($request->camps as $camp_id) {
                    $campRows[] = [
                        'campaign_id' => $campaign_id,
                        'camp_id'     => $camp_id
                    ];
                }

                DB::table('campaign_camp')->insert($campRows);
            }

            /*
        ----------------------------------
        8. جلب الأسر
        ----------------------------------
        */
            $families = app(CampaignTargetEngine::class)
                ->getFamiliesFromRequest($request)
                ->pluck('id')
                ->toArray();

            /*
        ----------------------------------
        9. أخذ أول N
        ----------------------------------
        */
            $families = array_slice($families, 0, $request->quantity);

            /*
        ----------------------------------
        10. تخزين في campaign_deliveries
        ----------------------------------
        */
            $rows = [];

            foreach ($families as $family_id) {

                $rows[] = [
                    'campaign_id' => $campaign_id,
                    'family_id'   => $family_id,
                    'admin_id'    => $admin_id,

                    'status' => 'pending',
                    'delivered_at' => null,

                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            DB::table('campaign_deliveries')->insert($rows);

            DB::commit();

            return response()->json([
                'status'   => 1,
                'msg'      => 'تم إنشاء الحملة وتحديد الأسر بنجاح',
                'redirect' => route('campaigns.index')
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg'    => 'خطأ أثناء إنشاء الحملة',
                'error'  => $e->getMessage()
            ]);
        }
    }


    public function edit($id)
    {
        $campaign = Campaign::with(['givings.doner'])->findOrFail($id);
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $camps      = Camp::select('id', 'name')->orderBy('name')->get();

        $approvedFamiliesCount = DB::table('families')
            ->where('camp_id', $campaign->camp_id)
            ->where('status', 'approved')
            ->count();

        $total = DB::table('givings')
            ->where('category_id', $campaign->category_id)
            ->sum('quantity');

        return view('dashboard.campaigns.edit', compact(
            'campaign',
            'camps',
            'categories',
            'approvedFamiliesCount',
            'total'
        ));
    }



    public function update(Request $request, $id)
    {
        $request->validate([
            'title'       => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:5000',
            'camp_id'     => 'nullable|exists:camps,id',

            'quantity'    => 'nullable|integer|min:1',
        ], [
            'title.required'       => 'العنوان مطلوب',
            // 'category_id.required' => 'الفئة مطلوبة',
            // 'camp_id.required'     => 'المخيم مطلوب',
        ]);

        $campaign = Campaign::findOrFail($id);

        $campId = $request->camp_id ?? $campaign->camp_id;
        $addQty = (int) ($request->quantity ?? 0);
        $now    = now();
        $admin_id = auth()->id();

        $approvedFamiliesCount = DB::table('families')
            ->where('camp_id', $campId)
            ->where('status', 'approved')
            ->count();

        // عدد الأسر المرتبطة فعليًا بهذه الحملة
        $currentAssigned = DB::table('campaign_deliveries')
            ->where('campaign_id', $campaign->id)
            ->count();

        // المتبقي المتاح للإضافة
        $remaining = max(0, $approvedFamiliesCount - $currentAssigned);

        // تحقق: لا نسمح بإضافة أكثر من المتبقي
        if ($addQty > 0 && $addQty > $remaining) {
            return response()->json([
                'status' => 0,
                'msg'    => "لا يمكن إضافة {$addQty}. المتاح للإضافة حالياً هو {$remaining} فقط (أسر معتمدة: {$approvedFamiliesCount}، مرتبطة بالحملة: {$currentAssigned})."
            ]);
        }

        // تحديث بيانات الحملة الأساسية
        $campaign->update([
            'title'       => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'camp_id'     => $campId,
            'updated_at'  => $now,
        ]);

        // لو ما في إضافة كمية جديدة، خلّص
        if ($addQty <= 0) {
            return response()->json([
                'status' => 1,
                'msg'    => 'تم تحديث بيانات الحملة بنجاح.'
            ]);
        }

        // التأكد من العطاء وكميته لنفس الفئة
        $giving = DB::table('givings')
            ->where('id', $request->giving_id)
            ->where('category_id', $request->category_id)
            ->where('isDelete', 0)
            ->first();

        if (!$giving || (int)$giving->quantity < $addQty) {
            return response()->json([
                'status' => 0,
                'msg'    => 'الكمية المطلوبة أكبر من المتاح من هذا العطاء.'
            ]);
        }

        $alreadyAssignedFamilyIds = DB::table('campaign_deliveries')
            ->where('campaign_id', $campaign->id)
            ->pluck('family_id')
            ->toArray();

        $familiesToAdd = DB::table('families')
            ->where('camp_id', $campId)
            ->where('status', 'approved')
            ->when(!empty($alreadyAssignedFamilyIds), fn($q) => $q->whereNotIn('id', $alreadyAssignedFamilyIds))
            ->orderBy('id')
            ->limit($addQty)
            ->pluck('id');

        if ($familiesToAdd->count() < $addQty) {
            return response()->json([
                'status' => 0,
                'msg'    => 'لم يتبقَّ عدد كافٍ من الأسر المعتمدة غير المضافة لهذه الحملة.'
            ]);
        }

        DB::beginTransaction();
        try {
            DB::table('givings')->where('id', $giving->id)->update([
                'quantity'   => DB::raw('quantity - ' . $addQty),
                'isDelete'   => (($giving->quantity - $addQty) <= 0) ? 1 : 0,
                'updated_at' => $now,
            ]);

            DB::table('campaign_giving')->insert([
                'campaign_id' => $campaign->id,
                'giving_id'   => $giving->id,
                'quantity'    => $addQty,
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);

            $rows = $familiesToAdd->map(fn($fid) => [
                'campaign_id' => $campaign->id,
                'family_id'  => $fid,
                'admin_id'    => $admin_id,
                'status'      => 'inProgress',
                'image'       => null,
                'description' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ])->toArray();

            DB::table('campaign_deliveries')->insert($rows);

            DB::table('campaigns')->where('id', $campaign->id)->update([
                'quantity'   => DB::raw('quantity + ' . $addQty),
                'updated_at' => $now,
            ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg'    => 'تم تحديث الحملة وإضافة الكمية وإنشاء سجلات التسليم بنجاح.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 0,
                'msg'    => 'حدث خطأ أثناء تحديث الحملة.'
            ], 500);
        }
    }


    public function delete($id)
    {

        $campaign = DB::table('campaigns')->where('id', $id)->first();
        if ($campaign->quantity > 0) {
            return response()->json(['status' => 0, 'msg' => 'لا يمكن حذف الحملة لطفآ التاكد من االمخزون !!']);
        } else {
            DB::table('campaigns')->where('id', $id)->update(['isDelete' => 1]);
            return response()->json(['status' => 1, 'msg' => 'تم حذف الحملة بنجاح']);
        }
    }


    public function category_quantity($id)
    {
        $total = DB::table('givings')
            ->where('category_id', $id)
            ->sum('quantity');

        return response()->json([
            'status' => $total > 0,
            'total'  => (int) $total,
        ]);
    }

    public function byCategory($category_id)
    {
        return DB::table('givings')
            ->join('doners', 'doners.id', '=', 'givings.doner_id')
            ->where('givings.category_id', $category_id)
            ->where('givings.isDelete', 0)
            ->where('givings.quantity', '>', 0)
            ->select('givings.id', 'doners.name as donor', 'givings.quantity')
            ->orderBy('givings.quantity', 'desc')
            ->get();
    }


    public function familiy_quantity($id)
    {
        $total = DB::table('families')
            ->where('camp_id', $id)
            ->where('status', 'approved')
            ->count();


        return json_encode([
            'status' => $total > 0,
            'total'  => (int) $total,
        ]);
    }

    public function previewTargetCount(Request $request)
    {
        $query = DB::table('families')
            ->where('status', 'approved');

        if (!empty($request->camps)) {
            $query->whereIn('camp_id', $request->camps);
        }

        if (!empty($request->need_level)) {
            $query->where('need_level', $request->need_level);
        }

        if ($request->has_income !== null && $request->has_income !== '') {
            $query->where('has_income', $request->has_income);
        }

        if (!empty($request->humanitarian_status)) {
            $query->where('humanitarian_status', $request->humanitarian_status);
        }

        /*
    |-----------------------------
    | فلترة الأطفال
    |-----------------------------
    */

        if ($request->child_age_from || $request->child_age_to) {

            $query->whereExists(function ($q) use ($request) {

                $q->select(DB::raw(1))
                    ->from('family_childrens')
                    ->whereColumn('family_childrens.family_id', 'families.id');

                if ($request->child_age_from) {
                    $q->whereRaw(
                        'TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) >= ?',
                        [$request->child_age_from]
                    );
                }

                if ($request->child_age_to) {
                    $q->whereRaw(
                        'TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) <= ?',
                        [$request->child_age_to]
                    );
                }
            });
        }


        return response()->json([
            'count' => $query->count()
        ]);
    }

    public function preview(Request $request)
    {
        $count = app(CampaignTargetEngine::class)
            ->countFromRequest($request);

        return response()->json(['count' => $count]);
    }


    private function storeRules(int $campaignId, Request $request): void
    {
        $rules = [];

        if ($request->filled('camps')) {
            $rules[] = [
                'campaign_id' => $campaignId,
                'field'       => 'camp_id',
                'operator'    => 'IN',
                'value'       => json_encode($request->camps),
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        if ($request->filled('need_level')) {
            $rules[] = [
                'campaign_id' => $campaignId,
                'field'       => 'need_level',
                'operator'    => '=',
                'value'       => $request->need_level,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        if ($request->filled('has_income')) {
            $rules[] = [
                'campaign_id' => $campaignId,
                'field'       => 'has_income',
                'operator'    => '=',
                'value'       => $request->has_income,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        if ($request->filled('humanitarian_status')) {
            $rules[] = [
                'campaign_id' => $campaignId,
                'field'       => 'humanitarian_status',
                'operator'    => '=',
                'value'       => $request->humanitarian_status,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        if ($request->filled('special_need_type')) {
            $rules[] = [
                'campaign_id' => $campaignId,
                'field'       => 'special_need_type',
                'operator'    => '=',
                'value'       => $request->special_need_type,
                'created_at'  => now(),
                'updated_at'  => now(),
            ];
        }

        if (!empty($rules)) {
            DB::table('campaign_targets')->insert($rules);
        }
    }


    public function checkCampaign(Request $request)
    {
        if ($request->ajax()) {
            // dd($request->quantity);

            // 🔥 1. Base Query (أساس)
            $baseQuery = DB::table('families')
                ->join('camps', 'camps.id', '=', 'families.camp_id')
                ->leftJoin('family_distributions as fd', function ($join) use ($request) {
                    $join->on('fd.family_id', '=', 'families.id')
                        ->where('fd.category_id', '=', $request->category_id);
                })
                ->where('families.status', 'approved');

            // 🔹 الفلاتر
            if (!empty($request->camps)) {
                $baseQuery->whereIn('families.camp_id', $request->camps);
            }

            if (!empty($request->need_level)) {
                $baseQuery->where('families.need_level', $request->need_level);
            }

            if ($request->has_income !== null && $request->has_income !== '') {
                $baseQuery->where('families.has_income', $request->has_income);
            }

            if (!empty($request->humanitarian_status)) {
                $baseQuery->where('families.humanitarian_status', $request->humanitarian_status);
            }

            // 🔥 2. اختيار المستفيدين (أهم جزء)
            $selectedIds = (clone $baseQuery)
                ->select(
                    'families.id',
                    DB::raw('MAX(fd.delivered_at) as last_received_at')
                )
                ->groupBy('families.id')
                ->orderByRaw("CASE WHEN MAX(fd.delivered_at) IS NULL THEN 0 ELSE 1 END ASC")
                ->orderByRaw("FIELD(families.need_level, 'high','medium','low')")
                ->orderByRaw("MAX(fd.delivered_at) ASC")
                ->limit($request->quantity)
                ->pluck('families.id')
                ->toArray();

            // 🔥 3. Query العرض (DataTable)
            $families = (clone $baseQuery)
                ->select(
                    'families.id',
                    'families.name',
                    'families.id_number',
                    'families.family_member',
                    'camps.name as camp_name',
                    DB::raw('MAX(fd.delivered_at) as last_received_at')
                )
                ->groupBy(
                    'families.id',
                    'families.name',
                    'families.id_number',
                    'families.family_member',
                    'camps.name'
                )
                ->orderByRaw("CASE WHEN MAX(fd.delivered_at) IS NULL THEN 0 ELSE 1 END ASC")
                ->orderByRaw("FIELD(families.need_level, 'high','medium','low')")
                ->orderByRaw("MAX(fd.delivered_at) ASC");

            return DataTables::of($families)

                ->addIndexColumn()

                ->editColumn('family_member', function ($row) {
                    return $row->family_member ?? '-';
                })

                ->addColumn('last_received_debug', function ($row) {
                    return $row->last_received_at
                        ? date('Y-m-d', strtotime($row->last_received_at))
                        : 'لم تستلم';
                })

                // ✅ الحالة الصح
                ->addColumn('is_selected', function ($row) use ($selectedIds) {
                    if (in_array($row->id, $selectedIds)) {
                        return '<span class="badge badge-success">✔ مستفيد</span>';
                    }
                    return '<span class="badge badge-light">غير مستفيد ف الحملة الحالية</span>';
                })

                ->rawColumns(['is_selected'])

                ->with([
                    'campIds' => (clone $baseQuery)
                        ->distinct()
                        ->pluck('families.camp_id')
                        ->values(),

                    'count' => (clone $baseQuery)->count()
                ])

                ->make(true);
        }

        return view('dashboard.campaigns.preview_camp', [
            'requestData' => $request->all()
        ]);
    }





    private function allocateFromBatches($campaign_id, $item_id, $requiredQty, $doner_id = null)
    {
        $remaining = $requiredQty;
        $admin_id = auth()->guard('admin')->id();

        $query = DB::table('givings')
            ->where('item_id', $item_id)
            ->where('quantity', '>', 0)
            ->where('isDelete', 0);

        // 🔥 إذا حملة ممولة
        if ($doner_id) {
            $query->where('doner_id', $doner_id);
        }

        $givings = $query
            ->orderBy('created_at', 'asc')
            ->lockForUpdate()
            ->get();

        if ($givings->isEmpty()) {
            throw new \Exception('لا يوجد مخزون متاح لهذه الجهة');
        }

        foreach ($givings as $giving) {

            if ($remaining <= 0) break;

            $take = min($giving->quantity, $remaining);

            $updated = DB::table('givings')
                ->where('id', $giving->id)
                ->where('quantity', '>=', $take)
                ->update([
                    'quantity' => DB::raw('quantity - ' . $take)
                ]);

            if ($updated === 0) {
                throw new \Exception('فشل في خصم الكمية');
            }

            DB::table('campaign_giving')->insert([
                'campaign_id' => $campaign_id,
                'giving_id'   => $giving->id,
                // 'item_id'     => $item_id,
                'quantity'    => $take,
                'created_at'  => now(),
                'updated_at'  => now()
            ]);

            DB::table('inventory_transactions')->insert([
                'item_id'        => $item_id,
                'giving_id'      => $giving->id,
                'type'           => 'OUT',
                'quantity'       => $take,
                'reference_type' => 'campaign',
                'reference_id'   => $campaign_id,
                'admin_id'       => $admin_id,
                'notes'          => 'صرف لحملة رقم ' . $campaign_id,
                'created_at'     => now(),
                'updated_at'     => now()
            ]);

            $remaining -= $take;
        }

        if ($remaining > 0) {
            throw new \Exception('المخزون غير كافي لهذه الجهة');
        }
    }


    public function getItemsByCategory(Request $request)
    {
        $items = DB::table('items as i')
            ->leftJoin('inventory_transactions as t', 't.item_id', '=', 'i.id')
            ->where('i.category_id', $request->category_id)
            ->select(
                'i.id',
                'i.name',
                DB::raw("
                (
                    COALESCE(SUM(CASE WHEN t.type='IN' THEN t.quantity ELSE 0 END),0)
                    -
                    COALESCE(SUM(CASE WHEN t.type='OUT' THEN t.quantity ELSE 0 END),0)
                )
                -
                COALESCE((
                    SELECT SUM(quantity - used_quantity)
                    FROM inventory_reservations
                    WHERE item_id = i.id
                    AND status = 'active'
                ),0)
                as total_quantity
            ")
            )
            ->groupBy('i.id', 'i.name')
            ->having('total_quantity', '>', 0)
            ->get();

        return response()->json($items);
    }
}
