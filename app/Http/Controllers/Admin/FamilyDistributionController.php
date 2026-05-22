<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class FamilyDistributionController extends Controller
{





    public function store(Request $request)
    {
        $request->validate([
            'delivery_id' => 'required|exists:campaign_deliveries,id',
            'status' => 'required|in:completed,incomplete',
            'description' => 'required|string|min:3|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $this->saveImages(
                $request->file('image'),
                'images/campaigns/campaign_delevery'
            );
        }

        try {

            DB::beginTransaction();

            // 🔥 جيب السجل باستخدام delivery_id
            $delivery = DB::table('campaign_deliveries')
                ->where('id', $request->delivery_id)
                ->lockForUpdate()
                ->first();

            if (!$delivery) {

                DB::rollBack();

                return response()->json([
                    'status' => 0,
                    'msg' => 'لم يتم العثور على سجل التسليم'
                ]);
            }

            // 🔥 خذ القيم من DB (مو من request)
            $campaign_id = $delivery->campaign_id;
            $family_id   = $delivery->family_id;

            if ($delivery->status === 'completed') {

                DB::rollBack();

                return response()->json([
                    'status' => 0,
                    'msg' => 'تم تسليم الطرد مسبقاً لهذه الأسرة'
                ]);
            }

            $wasCompleted = $delivery->status === 'completed';
            $willBeCompleted = $request->status === 'completed';

            // ✅ تحديث الحالة
            DB::table('campaign_deliveries')
                ->where('id', $delivery->id)
                ->update([
                    'status' => $request->status,
                    'description' => $request->description,
                    'image' => $imagePath,
                    'admin_id' => auth()->guard('admin')->id(),
                    'updated_at' => now()
                ]);

            // ================== خصم الكمية ==================
            if (!$wasCompleted && $willBeCompleted) {

                $updated = DB::table('campaigns')
                    ->where('id', $campaign_id)
                    ->where('quantity', '>', 0)
                    ->decrement('quantity');

                if (!$updated) {
                    throw new \Exception('لا يوجد كمية متبقية في الحملة');
                }

                $remaining = DB::table('campaigns')
                    ->where('id', $campaign_id)
                    ->value('quantity');

                if ($remaining == 0) {

                    DB::table('campaigns')
                        ->where('id', $campaign_id)
                        ->update([
                            'status' => 'Finished',
                            'updated_at' => now()
                        ]);
                }
            }

            DB::commit();

            // 🔥 اسم الأسرة
            $familyName = DB::table('families')
                ->where('id', $family_id)
                ->value('name');

            return response()->json([
                'status' => 1,
                'msg' => "تم تسليم الطرد للمستفيد \"{$familyName}\" بنجاح"
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function campFamiliesIndex($campaign_id, $camp_id)
    {
        $campaign = DB::table('campaigns')
            ->where('id', $campaign_id)
            ->first();

        $camp = DB::table('camps')
            ->where('id', $camp_id)
            ->first();

        $inProgress = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'inProgress')
            ->count();

        $delivered = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'completed')
            ->count();

        $incomplete = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'incomplete')
            ->count();

        return view('dashboard.campaign_deliveries.camp_familiesIndex', compact(
            'campaign',
            'camp',
            'campaign_id',
            'camp_id',
            'inProgress',
            'delivered',
            'incomplete'
        ));
    }

    public function campFamiliesAjaxDTIndex(Request $request)
    {
        if ($request->ajax()) {

            $campaign_id = $request->campaign_id;
            $camp_id = $request->camp_id;
            $min = (int) $request->min_members;
            $max = (int) $request->max_members;
            $id_number = $request->id_number;
            $query = DB::table('campaign_deliveries as cd')
                ->join('families as f', 'f.id', '=', 'cd.family_id')
                ->select([
                    'cd.id',
                    'cd.status',
                    'cd.is_reassigned',
                    'f.name as family_name',
                    'f.id_number as family_id_number',
                    'f.family_member as family_member',
                ])
                ->where('cd.campaign_id', $campaign_id)
                ->where('f.camp_id', $camp_id)
                ->where('cd.is_reassigned', 0)
                ->where('cd.status', '!=', 'completed')

                ->when($request->filled('min_members'), function ($q) use ($min) {
                    $q->where('f.family_member', '>=', $min);
                })

                ->when($request->filled('max_members'), function ($q) use ($max) {
                    $q->where('f.family_member', '<=', $max);
                })

                ->when(!empty($id_number), function ($q) use ($id_number) {
                    $q->where('f.id_number', 'like', "%{$id_number}%");
                })
                ->when(!empty($request->name), function ($q) use ($request) {
                    $q->where('f.name', 'like', "%{$request->name}%");
                });


            return DataTables::of($query)

                ->addColumn('checkbox', function ($row) {


                    if ($row->status == 'completed') {
                        return '';
                    }

                    if ($row->status == 'incomplete' && $row->is_reassigned == 1) {
                        return '';
                    }

                    return '<input type="checkbox" class="family_checkbox" value="' . $row->id . '">';
                })


                ->addColumn('status_text', function ($row) {

                    if ($row->status == 'pending') {
                        return '
                        <span class="badge badge-light-warning">
                            <i class="fa fa-clock"></i>
                            قيد الانتظار
                        </span>
                    ';
                    }

                    if ($row->status == 'inProgress') {
                        return '
                        <span class="badge badge-light-primary">
                            <i class="fa fa-truck"></i>
                            قيد التسليم
                        </span>
                    ';
                    }

                    if ($row->status == 'completed') {
                        return '
                        <span class="badge badge-light-success">
                            <i class="fa fa-check"></i>
                            تم التسليم
                        </span>
                    ';
                    }

                    if ($row->status == 'incomplete') {

                        // 🔥 تم إعادة التوزيع
                        if ($row->is_reassigned == 1) {
                            return '
                            <span class="badge badge-light-info">
                                <i class="fa fa-sync-alt"></i>
                                تم إعادة التوزيع
                            </span>
                        ';
                        }

                        return '
                        <span class="badge badge-light-danger">
                            <i class="fa fa-times"></i>
                            فشل التسليم
                        </span>
                    ';
                    }

                    return '<span class="badge badge-light">غير معروف</span>';
                })


                ->addColumn('actions', function ($row) {


                    if ($row->status == 'completed') {
                        return '
                        <button class="btn btn-sm btn-light-success" disabled>
                            <i class="fa fa-check"></i> تم التسليم
                        </button>
                    ';
                    }

                    if ($row->status == 'incomplete' && $row->is_reassigned == 1) {
                        return '
                        <span class="badge badge-light-success">
    <i class="fa fa-check"></i>
    تم إعادة التوزيع
</span>
                    ';
                    }


                    if ($row->status == 'incomplete' && $row->is_reassigned == 0) {
                        return '
        <div class="d-flex justify-content-center align-items-center">

           <button class="btn btn-sm btn-light-warning reassign-btn mr-1"
        data-id="' . $row->id . '">

    <i class="fa fa-sync-alt mr-2"></i>
    إعادة نوزيع
</button>

        </div>
    ';
                    }


                    return '
                    <div class="d-flex justify-content-center align-items-center">

                        <button class="btn btn-sm btn-light-success mr-2 deliver-btn"
                                data-id="' . $row->id . '">
                            <i class="fa fa-check"></i>
                            تسليم
                        </button>

                        <button class="btn btn-sm btn-light-danger failBtn"
                                data-id="' . $row->id . '">
                            <i class="fa fa-times"></i>
                            فشل
                        </button>

                    </div>
                ';
                })

                ->rawColumns(['checkbox', 'status_text', 'actions'])
                ->make(true);
        }
    }


    public function deliverFamilies(Request $request)
    {
        $ids = $request->ids;
        // dd($request->ids);
        if (!is_array($ids) || count($ids) == 0) {
            return response()->json([
                'status' => 0,
                'msg' => 'لم يتم اختيار أي أسرة'
            ]);
        }

        DB::beginTransaction();

        try {

            // 🔥 جيب البيانات قبل التحديث
            $rows = DB::table('campaign_deliveries')
                ->whereIn('id', $ids)
                ->where('status', '!=', 'completed')
                ->get();

            if ($rows->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'msg' => 'كل الأسر محددة مسبقًا كمسلّمة'
                ]);
            }

            // 🔥 تحديث الحالة
            DB::table('campaign_deliveries')
                ->whereIn('id', $ids)
                ->where('status', '!=', 'completed')
                ->update([
                    'status' => 'completed',
                    'delivered_at' => now(),
                    'admin_id' => auth()->guard('admin')->id(),
                    'description' => 'تم تسليم الطرود',
                    'updated_at' => now()
                ]);

            if ($rows->isEmpty()) {
                return response()->json([
                    'status' => 0,
                    'msg' => 'لا يوجد بيانات للتسليم'
                ]);
            }

            $campaign = DB::table('campaigns')
                ->where('id', $rows[0]->campaign_id)
                ->first();

            $now = now();

            $insertData = $rows->map(function ($row) use ($now, $campaign) {
                return [
                    'family_id'   => $row->family_id,
                    'campaign_id' => $row->campaign_id,
                    'category_id' => $campaign->category_id,
                    'quantity'    => 1,
                    'delivered_at' => $now,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            })->toArray();

            DB::table('family_distributions')->insert($insertData);


            // ================== 🔥 الإضافة فقط ==================

            $campaign_id = $rows[0]->campaign_id;

            $delivered = DB::table('campaign_deliveries')
                ->where('campaign_id', $campaign_id)
                ->where('status', 'completed')
                ->count();

            $campaign_total = $campaign->quantity;

            if ($delivered >= $campaign_total) {

                DB::table('campaigns')
                    ->where('id', $campaign_id)
                    ->update([
                        'status' => 'Finished',
                        'updated_at' => now()
                    ]);

                // 🔥 تحرير الحجز
                DB::table('inventory_reservations')
                    ->where('campaign_id', $campaign_id)
                    ->update([
                        'status' => 'consumed',
                        'updated_at' => now()
                    ]);
            }

            // ===================================================


            DB::commit();

            return response()->json([
                'status' => 1,
                'msg' => 'تم التسليم الطرد بنجاح'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                // 'msg' => 'حدث خطأ أثناء التسليم',
                // 'error' => $e->getMessage()
                'msg' => $e->getMessage(),
            ]);
        }
    }

    public function campFamiliesStats(Request $request)
    {
        $campaign_id = $request->campaign_id;
        $camp_id = $request->camp_id;

        $inProgress = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'inProgress')
            ->count();

        $delivered = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'completed')
            ->count();

        $incomplete = DB::table('campaign_deliveries as cd')
            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->where('cd.campaign_id', $campaign_id)
            ->where('f.camp_id', $camp_id)
            ->where('cd.status', 'incomplete')
            ->count();

        return response()->json([
            'inProgress' => $inProgress,
            'delivered' => $delivered,
            'incomplete' => $incomplete
        ]);
    }
    public function campFamilies($campaignId, $campId)
    {

        $campaign = DB::table('campaigns')
            ->where('id', $campaignId)
            ->first();

        $camp = DB::table('camps')
            ->where('id', $campId)
            ->first();

        if (!$campaign || !$camp) {
            abort(404);
        }

        return view(
            'dashboard.campaign_deliveries.camp_families',
            compact('campaign', 'camp')
        );
    }

    public function campFamilies_AjaxDT(Request $request, $campaignId, $campId)
    {

        if (!$request->ajax()) {
            abort(404);
        }

        $q = DB::table('campaign_deliveries as d')

            ->join('families as f', 'f.id', '=', 'd.family_id')
            ->join('camps as c', 'c.id', '=', 'f.camp_id')

            ->where('d.campaign_id', $campaignId)
            ->where('f.camp_id', $campId)

            ->select(
                'd.id',
                'f.name',
                'c.name as campName',
                'f.phone',
                'f.family_member',
                'f.id_number',
                'd.status as delivery_status'
            );

        return DataTables::of($q)

            ->editColumn('delivery_status', function ($row) {

                if ($row->delivery_status == 'pending') {
                    return '<span class="badge bg-warning">بانتظار التسليم</span>';
                }

                if ($row->delivery_status == 'inProgress') {
                    return '<span class="badge bg-primary">قيد التسليم</span>';
                }

                if ($row->delivery_status == 'completed') {
                    return '<span class="badge bg-success">تم التسليم</span>';
                }

                return $row->delivery_status;
            })

            ->addColumn('actions', function ($row) use ($campaignId) {

                //     $url = route('family.distribution.approve', [
                //         'campaign' => $campaignId,
                //         'family'   => $row->id
                //     ]);

                //     return '<a href="' . $url . '" class="btn btn-success btn-sm">
                // تسليم
                // </a>';
            })

            ->rawColumns(['delivery_status', 'actions'])

            ->make(true);
    }


    public function failFamilies(Request $request)
    {
        $ids = $request->ids;
        $description = $request->description;

        if (!is_array($ids) || count($ids) == 0) {
            return response()->json([
                'status' => 0,
                'msg' => 'لم يتم اختيار أي أسرة'
            ]);
        }

        if (!$description) {
            return response()->json([
                'status' => 0,
                'msg' => 'يجب كتابة سبب الفشل'
            ]);
        }

        DB::beginTransaction();

        try {

            DB::table('campaign_deliveries')
                ->whereIn('id', $ids)
                ->where('status', '!=', 'completed')
                ->update([
                    'status' => 'incomplete',
                    'description' => $description,
                    'admin_id' => auth()->guard('admin')->id(),
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg' => 'تم تسجيل فشل التسليم'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg' => 'حدث خطأ أثناء العملية',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function eligibleFamilies(Request $request)
    {
        $campaign_id = $request->campaign_id;
        $camp_id     = $request->camp_id;

        $name       = $request->name;
        $id_number  = $request->id_number;

        $excludedFamilies = DB::table('campaign_deliveries')
            ->where('campaign_id', $campaign_id)
            ->pluck('family_id')
            ->toArray();

        $sub = DB::table('families')
            ->leftJoin('family_distributions as fd', 'fd.family_id', '=', 'families.id')
            ->select(
                'families.id',
                'families.name',
                'families.id_number',
                DB::raw('MAX(fd.delivered_at) as last_received_at')
            )
            ->where('families.camp_id', $camp_id)
            ->whereNotIn('families.id', $excludedFamilies)

            ->when(!empty($name), function ($q) use ($name) {
                $q->where('families.name', 'like', "%{$name}%");
            })

            ->when(!empty($id_number), function ($q) use ($id_number) {
                $q->where('families.id_number', 'like', "%{$id_number}%");
            })

            ->groupBy('families.id', 'families.name', 'families.id_number');

        $query = DB::query()->fromSub($sub, 't')

            ->orderByRaw('
            CASE
                WHEN t.last_received_at IS NULL THEN 0
                ELSE 1
            END
        ')
            ->orderBy('t.last_received_at', 'asc');

        return DataTables::of($query)

            ->addColumn('select', function ($row) {
                return '<input type="radio" name="family_select" class="select-family" value="' . $row->id . '">';
            })

            ->rawColumns(['select'])
            ->make(true);
    }

    public function reassignFamily(Request $request)
    {
        $delivery_id = $request->delivery_id;
        $family_id   = $request->family_id;

        DB::beginTransaction();

        try {

            $old = DB::table('campaign_deliveries')
                ->where('id', $delivery_id)
                ->first();

            if (!$old) {
                throw new \Exception('سجل غير موجود');
            }


            if ($old->status != 'incomplete') {
                throw new \Exception('لا يمكن إعادة التوزيع إلا من سجل فشل');
            }

            $exists = DB::table('campaign_deliveries')
                ->where('campaign_id', $old->campaign_id)
                ->where('family_id', $family_id)
                ->exists();


            if ($exists) {
                throw new \Exception('هذه الأسرة مضافة مسبقاً للحملة');
            }

            DB::table('campaign_deliveries')->insert([
                'campaign_id' => $old->campaign_id,
                'admin_id' => auth()->guard('admin')->id(),
                'family_id'   => $family_id,
                'status'      => 'inProgress',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            DB::table('campaign_deliveries')
                ->where('id', $delivery_id)
                ->update([
                    'is_reassigned' => 1,
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'status' => 1,
                'msg' => 'تم إعادة توزيع الطرد بنجاح'
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'status' => 0,
                'msg' => $e->getMessage()
            ]);
        }
    }

    public function deliveryLogAjax(Request $request)
    {
        $query = DB::table('campaign_deliveries as cd')

            ->join('families as f', 'f.id', '=', 'cd.family_id')
            ->leftJoin('admins as a', 'a.id', '=', 'cd.admin_id')

            ->select(
                'cd.id',
                'f.name',
                'f.id_number',
                'cd.status',
                DB::raw("DATE_FORMAT(cd.updated_at,'%Y-%m-%d %H:%i') as date"),
                'a.name as admin_name'
            )

            ->where('cd.campaign_id', $request->campaign_id)

            // 🔥 فقط الحالات اللي بدك تعرضها
            ->whereIn('cd.status', ['completed', 'incomplete'])

            ->orderByDesc('cd.id');
        if (!empty($request->status)) {
            $query->where('cd.status', $request->status);
        }
        return DataTables::of($query)

            ->editColumn('status', function ($row) {

                if ($row->status == 'completed') {
                    return '<span class="badge bg-success">تم التسليم</span>';
                }

                if ($row->status == 'incomplete') {
                    return '<span class="badge bg-danger">فشل التسليم</span>';
                }

                return '-';
            })

            ->editColumn('admin_name', function ($row) {
                return $row->admin_name ?? '-';
            })

            ->addIndexColumn()

            ->rawColumns(['status'])

            ->make(true);
    }
}
