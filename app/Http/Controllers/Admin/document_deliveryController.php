<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Document_delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class document_deliveryController  extends Controller
{
    // ✅ عرض صفحة الحملات (DataTable)
    public function index()
    {
        return view('dashboard.document_delevery.index');
    }

    // ✅ DataTable
    public function AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $admin = auth()->guard('admin')->user();

            $query = DB::table('campaigns')
                ->leftJoin('campaign_deliveries', 'campaign_deliveries.campaign_id', '=', 'campaigns.id')
                ->leftJoin('campaign_camp', 'campaign_camp.campaign_id', '=', 'campaigns.id')
                ->leftJoin('camps', 'camps.id', '=', 'campaign_camp.camp_id')

                ->select(
                    DB::raw('MIN(campaign_deliveries.id) as id'),
                    'campaigns.id as campaign_id',
                    'campaigns.title as campaign_name',

                    DB::raw('GROUP_CONCAT(DISTINCT camps.name SEPARATOR " , ") as campName'),

                    DB::raw("MAX(DATE_FORMAT(campaign_deliveries.updated_at,'%Y-%m-%d')) as Date"),
                    DB::raw("'completed' as status")
                )

                ->where('campaign_deliveries.isDelete', 0)

                // 🔥🔥 هذا هو الحل
                ->where('campaigns.status', 'Finished')

                ->groupBy(
                    'campaigns.id',
                    'campaigns.title'
                )
                ->orderBy('campaigns.id', 'desc');
            return DataTables::of($query)
                ->addColumn('actions', function ($row) {
                    return '<a href="' . route('document_delevery.show', $row->campaign_id) . '"
       title="عرض التوثيقات">
       <i class="la la-eye icon-xl" style="color:green;padding:4px"></i>
    </a>';
                })
                ->editColumn('status', function ($row) {
                    return '<span class="badge bg-success">تم التسليم</span>';
                })
                ->rawColumns(['actions', 'status'])
                ->make(true);
        }
    }
    public function show($campaign_id)
    {
        $campaign = Campaign::findOrFail($campaign_id);

        $documents = Document_delivery::where('campaign_id', $campaign_id)
            ->where('isDelete', 0)
            ->latest()
            ->get();

        return view('dashboard.document_delevery.show', compact('campaign', 'documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required|exists:campaigns,id',
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $campaign = Campaign::findOrFail($request->campaign_id);

        if ($campaign->status != 'Finished') {
            return response()->json(['status' => 0, 'msg' => 'الحملة غير مكتملة']);
        }

        $existingCount = Document_delivery::where('campaign_id', $request->campaign_id)
            ->where('isDelete', 0)
            ->count();

        $newImagesCount = count($request->file('images'));

        if (($existingCount + $newImagesCount) > 10) {
            $remaining = 10 - $existingCount;
            return response()->json([
                'status' => 0,
                'msg' => "يمكنك رفع {$remaining} صورة فقط"
            ]);
        }

        foreach ($request->file('images') as $image) {

            $imageName = time() . '_' . uniqid() . '.' . $image->extension();

            $image->move(public_path('images/campaigns/document'), $imageName);

            Document_delivery::create([
                'campaign_id' => $request->campaign_id,
                'description' => $request->description,
                'image' => $imageName,
                'isDelete' => 0,
            ]);
        }

        return response()->json([
            'status' => 1,
            'msg' => 'تم رفع التوثيقات بنجاح'
        ]);
    }

    public function destroy($id)
    {
        $doc = Document_delivery::findOrFail($id);
        $doc->update(['isDelete' => 1]);

        return response()->json([
            'status' => 1,
            'msg' => 'تم حذف الصورة بنجاح'
        ]);
    }
}
