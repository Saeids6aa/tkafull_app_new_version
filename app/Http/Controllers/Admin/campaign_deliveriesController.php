<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class campaign_deliveriesController extends Controller
{

    public function index()
    {
        return view('dashboard.campaign_deliveries.index');
    }


    /*
    ===============================
    جدول الحملات
    ===============================
    */

    public function AjaxDT(Request $request)
    {

        if (!$request->ajax()) {
            abort(404);
        }

        $q = DB::table('campaigns')
            ->join('categories', 'categories.id', '=', 'campaigns.category_id')
            ->leftJoin('campaign_camp_deliveries as ccd', 'ccd.campaign_id', '=', 'campaigns.id');

        // 🔹 فلترة الحالة
        if ($request->status) {
            $q->where('campaigns.status', $request->status);
        }

        // 🔹 فلترة الفئة
        if ($request->category_id) {
            $q->where('campaigns.category_id', $request->category_id);
        }

        // 🔹 فلترة التاريخ
        if ($request->month) {

            $month = Carbon::parse($request->month);

            $q->whereBetween('campaigns.created_at', [
                $month->copy()->startOfMonth(),
                $month->copy()->endOfMonth()
            ]);
        }

        $q->where('campaigns.isDelete', 0);

        $q->select(
            'campaigns.id',
            'campaigns.title',
            'campaigns.quantity',
            'campaigns.status',
            'campaigns.created_at',
            'categories.name as categoryName',
            DB::raw("DATE_FORMAT(campaigns.created_at,'%Y-%m-%d') as Date"),
            DB::raw("COUNT(ccd.id) as has_delivery") // 🔥 المهم
        )
            ->groupBy(
                'campaigns.id',
                'campaigns.title',
                'campaigns.quantity',
                'campaigns.status',
                'campaigns.created_at',
                'categories.name'
            )
            ->orderByDesc('campaigns.id');

        $data = $q->get();

        return DataTables::of($data)

            // 🔥 زر الإجراء
            ->addColumn('actions', function ($row) {

                if ($row->has_delivery == 0) {
                    return '';
                }

                $url = route('campaign_deliveries.show', $row->id);

                return '<a href="' . $url . '" class="btn btn-sm btn-success">
                        إدارة التوزيع
                    </a>';
            })

            // 🔥 الحالة
            ->editColumn('status', function ($row) {

                if ($row->has_delivery == 0) {
                    return '<span class="badge bg-dark">
                            بانتظار استلام الحصة
                        </span>';
                }

                switch ($row->status) {

                    case 'pending':
                        return '<span class="badge bg-warning">
                                بانتظار التوزيع على المخيمات
                            </span>';

                    case 'family_distribution':
                        return '<span class="badge bg-info">
                                بانتظار التوزيع على الأسر
                            </span>';

                    case 'inProgress':
                        return '<span class="badge bg-primary">
                                قيد التوزيع
                            </span>';

                    case 'Finished':
                        return '<span class="badge bg-success">
                                منتهية
                            </span>';

                    default:
                        return '<span class="badge bg-secondary">'
                            . e($row->status) .
                            '</span>';
                }
            })

            ->rawColumns(['actions', 'status'])
            ->make(true);
    }





    public function show($id)
    {
        $delivery = DB::table('campaigns')
            ->leftJoin('categories', 'categories.id', '=', 'campaigns.category_id')
            ->select(
                'campaigns.*',
                'campaigns.title as campaign_title',
                'categories.name as category_name'
            )
            ->where('campaigns.id', $id)
            ->first();

        if (!$delivery) {
            abort(404);
        }


        $total = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->count();

        $completed = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->where('status', 'completed')
            ->count();

        $inProgress = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->where('status', 'inProgress')
            ->count();

        $incomplete = DB::table('campaign_deliveries')
            ->where('campaign_id', $id)
            ->where('status', 'incomplete')
            ->count();

        $progress = $total > 0
            ? round(($completed / $total) * 100)
            : 0;

        $stats = [
            'total' => $total,
            'completed' => $completed,
            'inProgress' => $inProgress,
            'incomplete' => $incomplete,
            'progress' => $progress
        ];

        return view(
            'dashboard.campaign_deliveries.show',
            compact('delivery', 'stats')
        );
    }


    public function campsAjax(Request $request, $id)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $q = DB::table('campaign_camp_deliveries as cd')

            ->join('camps as c', 'c.id', '=', 'cd.camp_id')

            ->leftJoin('admins as receiver', 'receiver.id', '=', 'cd.received_by')

            ->where('cd.campaign_id', $id)

            ->select(

                'c.id',
                'c.name',

                'cd.id as warehouse_delivery',
                'cd.quantity',
                'cd.created_at as delivered_at',
                'receiver.name as receiver_name',

                // 🔥 total
                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries d
                JOIN families f ON f.id = d.family_id
                WHERE d.campaign_id = $id AND f.camp_id = c.id
            ) as total"),

                // 🔥 completed
                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries d
                JOIN families f ON f.id = d.family_id
                WHERE d.campaign_id = $id
                AND f.camp_id = c.id
                AND d.status = 'completed'
            ) as completed"),

                // 🔥 inProgress
                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries d
                JOIN families f ON f.id = d.family_id
                WHERE d.campaign_id = $id
                AND f.camp_id = c.id
                AND d.status = 'inProgress'
            ) as inProgress"),

                // 🔥 incomplete
                DB::raw("(SELECT COUNT(*) FROM campaign_deliveries d
                JOIN families f ON f.id = d.family_id
                WHERE d.campaign_id = $id
                AND f.camp_id = c.id
                AND d.status = 'incomplete'
            ) as incomplete"),
            )

            ->orderBy('cd.id', 'asc');


        return DataTables::of($q)

            ->addColumn('progress', function ($row) {

                if ($row->total == 0) {
                    return '0%';
                }

                return round(($row->completed / $row->total) * 100) . '%';
            })->addColumn('progress', function ($row) {

                if ($row->total == 0) {
                    return '<div class="d-flex align-items-center gap-2">
                    <div class="progress w-100" style="height:8px;">
                        <div class="progress-bar bg-secondary" style="width:0%"></div>
                    </div>
                    <small class="text-muted">0%</small>
                </div>';
                }

                $percent = round(($row->completed / $row->total) * 100);

                return '<div class="d-flex align-items-center gap-2">
                <div class="progress w-100" style="height:8px;">
                    <div class="progress-bar bg-success" style="width:' . $percent . '%"></div>
                </div>
                <small class="fw-bold">' . $percent . '%</small>
            </div>';
            })

            ->addColumn('actions', function ($row) use ($id) {

                $url = route('campaign.camp.families', [
                    'campaign_id' => $id,
                    'camp_id' => $row->id
                ]);

                return '
        <a href="' . $url . '" class="btn btn-secondary mr-2">
          إدارة التسليم
        </a>
    ';
            })

            ->rawColumns(['actions', 'progress'])

            ->make(true);
    }

    public function Search()
    {
        return view('dashboard.campaign_deliveries.search_deliveries');
    }


    public function Search_AjaxDT(Request $request)
    {
        if (!$request->ajax()) {
            abort(404);
        }

        $campaign_id = $request->campaign_id;
        $camp_id = $request->camp_id;

        $query = DB::table('campaign_deliveries as d')

            ->leftJoin('families as f', 'f.id', '=', 'd.family_id')
            ->leftJoin('camps as c', 'c.id', '=', 'f.camp_id')
            ->leftJoin('campaigns as camp', 'camp.id', '=', 'd.campaign_id')
            ->leftJoin('admins as a', 'a.id', '=', 'd.admin_id')

            ->where('d.isDelete', 0);

        // ✅ فلترة حسب المخيم
        if (!empty($camp_id)) {
            $query->where('f.camp_id', $camp_id);
        }

        // ✅ فلترة حسب الحملة
        if (!empty($campaign_id)) {
            $query->where('d.campaign_id', $campaign_id);
        }

        // ✅ الحالة
        if (!empty($request->status)) {
            $query->where('d.status', $request->status);
        }

        // ✅ بحث (اسم + هوية)
        if (!empty($request->id_number)) {
            $query->where(function ($q) use ($request) {
                $q->where('f.id_number', 'like', '%' . $request->id_number . '%')
                    ->orWhere('f.name', 'like', '%' . $request->id_number . '%');
            });
        }

        // ✅ عدد الأفراد
        if (!empty($request->family_member)) {
            $query->where('f.family_member', $request->family_member);
        }

        // ✅ التاريخ
        if ($request->filled('startDate') && $request->filled('endDate')) {

            [$sy, $sm] = explode('-', $request->startDate);
            [$ey, $em] = explode('-', $request->endDate);

            $start = Carbon::createFromDate((int)$sy, (int)$sm, 1)->startOfMonth();
            $end   = Carbon::createFromDate((int)$ey, (int)$em, 1)->endOfMonth();

            $query->whereBetween('d.updated_at', [$start, $end]);
        }

        // ✅ select (🔥 أهم تعديل)
        $query->select(
            'd.id as delivery_id',
            'd.family_id',
            'd.campaign_id', // 🔥 جديد
            'f.name',
            'f.phone',
            'f.id_number',
            'f.family_member',
            'c.name as campName',
            'd.status as delivery_status',
            'd.updated_at',
            'camp.title as campaign_title',
            'a.name as delivered_by',
            DB::raw("DATE_FORMAT(d.updated_at,'%Y-%m-%d') as delivered_at")
        );

        return DataTables::of($query)

            // ================== الحالة ==================
            ->editColumn('delivery_status', function ($row) {

                if (!$row->delivery_status) {
                    return '<span class="badge badge-secondary">لم يتم التسليم</span>';
                }

                if ($row->delivery_status == 'completed') {
                    return '<span class="badge badge-success">تم التسليم</span>';
                }

                if ($row->delivery_status == 'incomplete') {
                    return '<span class="badge badge-danger">فشل التسليم</span>';
                }

                return '<span class="badge badge-warning">قيد الانتظار</span>';
            })

            // ================== الأزرار ==================
            ->addColumn('actions', function ($row) {

                // ✅ تم التسليم (✔️)
                if ($row->delivery_status == 'completed') {
                    return '
            <div class="text-center">
                <i class="fa fa-check-circle text-success" style="font-size:22px;"></i>
            </div>
        ';
                }

                // ❌ فشل
                if ($row->delivery_status == 'incomplete') {
                    return '
            <button class="btn btn-sm btn-warning retry-btn"
                data-id="' . $row->delivery_id . '">
                إعادة المحاولة
            </button>';
                }

                return '
<div class="d-flex justify-content-center align-items-center gap-1">

    <button class="btn btn-light-success btn-sm px-2 deliver-btn"
        data-id="' . $row->delivery_id . '">
        <i class="fa fa-check"></i>
        تسليم
    </button>

    <button class="btn btn-light-danger btn-sm px-2 fail-btn"
        data-id="' . $row->delivery_id . '">
        <i class="fa fa-times"></i>
        فشل
    </button>

</div>';
            })
            ->addColumn('delivered_at', function ($row) {

                if ($row->delivery_status == 'completed') {
                    return date('Y-m-d', strtotime($row->updated_at));
                }

                return '---';
            })

            ->rawColumns(['delivery_status', 'actions', 'delivered_at'])
            ->make(true);
    }
}
