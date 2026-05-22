<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class DistributionController extends Controller
{
    public function index()
    {
        // 🔥 عدد الحملات
        $campaignsCount = DB::table('campaigns')
            ->where('status', 'family_distribution')
            ->count();

        // 🔥 عدد الأسر (من جدول التوزيع)
        $familiesCount = DB::table('campaign_deliveries')
            ->count();

        // 🔥 تم التسليم
        $completed = DB::table('campaign_deliveries')
            ->where('status', 'delivered')
            ->count();

        // 🔥 قيد الانتظار
        $pending = DB::table('campaign_deliveries')
            ->where('status', 'pending')
            ->count();

        $stats = [
            'campaigns' => $campaignsCount,
            'families' => $familiesCount,
            'completed' => $completed,
            'pending' => $pending,
        ];

        return view('dashboard.distribution.index', compact('stats'));
    }


    public function AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $campaigns = DB::table('campaigns')
                ->where('status', 'family_distribution');

            return DataTables::of(
                $campaigns->select(
                    'campaigns.id',
                    'campaigns.title',
                    'campaigns.status'
                )
            )

                ->addIndexColumn()

                // 🔥 عدد الأسر (المصدر الحقيقي)
                ->addColumn('families_count', function ($row) {
                    return DB::table('campaign_deliveries')
                        ->where('campaign_id', $row->id)
                        ->count();
                })

                // 🔥 الكمية = عدد الأسر (🔥 التعديل المهم)
                ->addColumn('quantity', function ($row) {
                    return DB::table('campaign_deliveries')
                        ->where('campaign_id', $row->id)
                        ->count();
                })

                // 🔥 الحالة
                ->editColumn('status', function ($row) {

                    if ($row->status == 'family_distribution') {
                        return '<span class="badge badge-warning">جاهزة للتوزيع</span>';
                    }

                    if ($row->status == 'inProgress') {
                        return '<span class="badge badge-info">قيد التنفيذ</span>';
                    }

                    if ($row->status == 'Finished') {
                        return '<span class="badge badge-success">منتهية</span>';
                    }

                    return $row->status;
                })

                // 🔥 الأزرار
                ->addColumn('actions', function ($row) {
                    return '
                <a href="' . route('distribution.show', $row->id) . '"
                   class="btn btn-sm btn-primary">
                   دخول
                </a>
            ';
                })

                ->rawColumns(['status', 'actions'])
                ->make(true);
        }
    }


    public function show($id)
    {
        $campaign = DB::table('campaigns')->where('id', $id)->first();

        $camps = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->join('camps as c', 'c.id', '=', 'f.camp_id')

            ->leftJoin('campaign_camp_deliveries as ccd', function ($join) use ($id) {
                $join->on('ccd.camp_id', '=', 'c.id')
                    ->where('ccd.campaign_id', '=', $id);
            })

            ->where('cd.campaign_id', $id)

            ->select(
                'c.id',
                'c.name',
                DB::raw('COUNT(cd.id) as families_count'),
                DB::raw('CASE WHEN ccd.id IS NULL THEN 0 ELSE 1 END as is_delivered')
            )

            ->groupBy('c.id', 'c.name', 'ccd.id')
            ->get();

        $totalFamilies = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->count();

        $deliveredCamps = DB::table('campaign_camp_deliveries')
            ->where('campaign_id', $id)
            ->count();

        $remainingCamps = $camps->count() - $deliveredCamps;

        return view('dashboard.distribution.show', compact(
            'campaign',
            'camps',
            'totalFamilies',
            'deliveredCamps',
            'remainingCamps'
        ));
    }

    public function storeCampDelivery(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'camp_id' => 'required|exists:camps,id',
            'received_by' => 'required|exists:admins,id',
            'notes' => 'nullable|string'
        ]);

        DB::beginTransaction();

        try {

            $campaign = DB::table('campaigns')
                ->where('id', $request->campaign_id)
                ->first();

            // 🔒 تحقق إذا تم التسليم مسبقاً
            $exists = DB::table('campaign_camp_deliveries')
                ->where('campaign_id', $campaign->id)
                ->where('camp_id', $request->camp_id)
                ->exists();

            if ($exists) {
                return response()->json([
                    'status' => 0,
                    'msg' => 'تم تسليم هذا المخيم مسبقاً'
                ]);
            }

            // 🔢 حساب الكمية الفعلية
            $realQuantity = DB::table('campaign_deliveries as cd')
                ->join('families as f', 'f.id', '=', 'cd.family_id')
                ->where('cd.campaign_id', $campaign->id)
                ->where('f.camp_id', $request->camp_id)
                ->count();

            if ($realQuantity == 0) {
                return response()->json([
                    'status' => 0,
                    'msg' => 'لا يوجد طرود لهذا المخيم'
                ]);
            }

            // 🔥 تسجيل التسليم
            $deliveryId = DB::table('campaign_camp_deliveries')->insertGetId([
                'campaign_id'  => $campaign->id,
                'camp_id'      => $request->camp_id,
                'quantity'     => $realQuantity,
                'delivered_by' => auth()->guard('admin')->id(),
                'received_by'  => $request->received_by,
                'notes'        => $request->notes,
                'created_at'   => now(),
                'updated_at'   => now()
            ]);

            // =========================================
            // ✅ التعديل الجذري هنا (بدون خصم من المخزون)
            // =========================================

            $reservation = DB::table('inventory_reservations')
                ->where('campaign_id', $campaign->id)
                ->first();

            // 🔥 تسجيل الصرف الفعلي من المخزون
            // 🔍 نجيب مصدر العطاء (giving_id) من المخزون
            $giving = DB::table('inventory_transactions')
                ->where('item_id', $campaign->item_id)
                ->where('type', 'IN')
                ->whereNotNull('giving_id')
                ->orderBy('id', 'asc') // FIFO
                ->first();

            // ⚠️ حماية
            if (!$giving) {

                  return response()->json([
                'status' => 0,
                'msg' => 'لا يوجد تمويل مرتبط ب الحملة'
            ]);
            }

            // ✅ تسجيل السحب من المخزن مع ربط العطاء
            DB::table('inventory_transactions')->insert([
                'item_id' => $campaign->item_id,
                'giving_id' => $giving->giving_id, // 🔥 هون الحل
                'type' => 'OUT',
                'quantity' => $realQuantity,
                'reference_type' => 'camp_delivery',
                'reference_id' => $deliveryId,
                'admin_id' => auth()->guard('admin')->id(),
                'created_at' => now(),
                'updated_at' => now(),
                'notes' => 'تسليم مخيم رقم ' . $request->camp_id . ' من حملة ' . $campaign->id
            ]);

            if ($reservation) {

                $newQty = $reservation->quantity - $realQuantity;

                DB::table('inventory_reservations')
                    ->where('id', $reservation->id)
                    ->update([
                        'quantity' => max($newQty, 0),
                        'status' => $newQty <= 0 ? 'consumed' : 'active',
                        'updated_at' => now()
                    ]);
            }

            // =========================================
            // ❌ لا يوجد خصم من inventory_transactions
            // =========================================

            // 🔄 تحديث حالة الحملة
            $totalCamps = DB::table('campaign_deliveries as cd')
                ->join('families as f', 'f.id', '=', 'cd.family_id')
                ->where('cd.campaign_id', $campaign->id)
                ->distinct('f.camp_id')
                ->count('f.camp_id');

            $deliveredCamps = DB::table('campaign_camp_deliveries')
                ->where('campaign_id', $campaign->id)
                ->count();

            DB::table('campaigns')
                ->where('id', $campaign->id)
                ->update([
                    'status' => 'inProgress',
                    'updated_at' => now()
                ]);

            DB::table('campaign_deliveries')
                ->where('campaign_id', $campaign->id)
                ->whereIn('family_id', function ($q) use ($request) {
                    $q->select('id')
                        ->from('families')
                        ->where('camp_id', $request->camp_id);
                })
                ->where('status', 'pending')
                ->update([
                    'status' => 'inProgress',
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg' => 'تم التسليم بنجاح'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg' => 'خطأ',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function stats($campaignId)
    {
        // عدد الأسر
        $totalFamilies = DB::table('campaign_deliveries')
            ->where('campaign_id', $campaignId)
            ->count();

        // عدد المخيمات الكلي
        $totalCamps = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaignId)
            ->distinct('f.camp_id')
            ->count('f.camp_id');

        // المخيمات اللي استلمت
        $deliveredCamps = DB::table('campaign_camp_deliveries')
            ->where('campaign_id', $campaignId)
            ->count();

        return response()->json([
            'totalFamilies'   => $totalFamilies,
            'deliveredCamps'  => $deliveredCamps,
            'remainingCamps'  => $totalCamps - $deliveredCamps
        ]);
    }

    public function campsDT(Request $request, $id)
    {
        $camps = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->join('camps as c', 'c.id', '=', 'f.camp_id')

            ->leftJoin('campaign_camp_deliveries as ccd', function ($join) use ($id) {
                $join->on('ccd.camp_id', '=', 'c.id')
                    ->where('ccd.campaign_id', '=', $id);
            })

            ->where('cd.campaign_id', $id)

            ->select(
                'c.id',
                'c.name',
                DB::raw('COUNT(cd.id) as families_count'),
                DB::raw('COUNT(cd.id) as quantity'),
                DB::raw('CASE WHEN ccd.id IS NULL THEN 0 ELSE 1 END as is_delivered')
            )
            ->groupBy('c.id', 'c.name', 'ccd.id');

        return DataTables::of($camps)

            ->addColumn('status', function ($row) {
                return $row->is_delivered
                    ? '<span class="badge bg-success">تم</span>'
                    : '<span class="badge bg-warning">لم يتم</span>';
            })->addColumn('status', function ($row) {
                return $row->is_delivered
                    ? '<span class="badge bg-success">تم التسليم</span>'
                    : '<span class="badge bg-warning">قيد الانتظار</span>';
            })
            ->addColumn('action', function ($row) use ($id) {

                if ($row->is_delivered) {
                    return '<button class="btn btn-sm btn-secondary" disabled>تم الإستلام</button>';
                }

                return '<a href="' . route('distribution.camp', [$id, $row->id]) . '"
                class="btn btn-sm btn-success Popup"
                data-title="تسليم المخيم">
                تسليم
            </a>';
            })

            ->rawColumns(['status', 'action'])

            ->make(true);
    }


    public function camp($campaignId, $campId)
    {
        $campaign = DB::table('campaigns')->where('id', $campaignId)->first();
        $camp = DB::table('camps')->where('id', $campId)->first();

        $admins = DB::table('admins')
            ->where('camp_id', $campId)
            ->whereNotNull('camp_id')
            ->get();

        $isDelivered = DB::table('campaign_camp_deliveries')
            ->where('campaign_id', $campaignId)
            ->where('camp_id', $campId)
            ->exists();

        $quantity = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaignId)
            ->where('f.camp_id', $campId)
            ->count();

        return view('dashboard.distribution.camp', compact(
            'campaign',
            'camp',
            'admins',
            'isDelivered',
            'quantity'
        ));
    }


    public function campFamilies(Request $request, $campaignId, $campId)
    {
        $families = DB::table('campaign_deliveries as d')
            ->join('families as f', 'f.id', '=', 'd.family_id')
            ->where('d.campaign_id', $campaignId)
            ->where('f.camp_id', $campId)
            ->select(
                'f.id',
                'f.name',
                'f.id_number',
                'd.status'
            )
            ->get();

        return response()->json($families);
    }

    public function approveFamily(Request $request)
    {
        DB::beginTransaction();

        try {

            $now = now();

            // تحديث التسليم
            DB::table('campaign_deliveries')
                ->where('campaign_id', $request->campaign_id)
                ->where('family_id', $request->family_id)
                ->update([
                    'status' => 'completed',
                    'delivered_at' => $now
                ]);

            // تسجيل تاريخ
            $campaign = DB::table('campaigns')
                ->where('id', $request->campaign_id)
                ->first();

            DB::table('family_distributions')->insert([
                'family_id' => $request->family_id,
                'category_id' => $campaign->category_id,
                'delivered_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ]);

            DB::commit();

            return response()->json(['status' => 1]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 0]);
        }
    }
}
