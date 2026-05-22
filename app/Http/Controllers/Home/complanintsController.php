<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\complanint;
use App\Traits\UploadImageTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class complanintsController extends Controller
{
    use UploadImageTrait;

    public function index()
    {
        return view('Home.complaints.index');
    }

    public function ajaxDT(Request $request)
    {
        if ($request->ajax()) {

            $q = Complaint::query();


           if (!empty($request->review_status)) {
                $q->where('complaints.review_status', $request->review_status);
            }

                         if (!empty($request->month)) {
            // Carbon يتفهم "YYYY-MM"
            $month = Carbon::parse($request->month);
            $start = $month->copy()->startOfMonth()->startOfDay(); // 2025-05-01 00:00:00
            $end   = $month->copy()->endOfMonth()->endOfDay();     // 2025-05-31 23:59:59
            $q->whereBetween('complaints.created_at', [$start, $end]);
        }
               $q ->select(
                    'complaints.id',
                    'complaints.person_name',
                    'complaints.phone',
                    'complaints.title',
                    'complaints.description',
                    'complaints.image',
                    'complaints.feedback',
                    'complaints.review_status',
                    'complaints.created_at',
                    DB::raw("DATE_FORMAT(complaints.created_at,'%Y-%m-%d') as Date")
                );
                           
 
            $q->where('complaints.isDelete', 0);


            return DataTables::of($q)
                ->editColumn('image', function ($Complaint): string {
                    if (!$Complaint->image) return '-';
                    $url = asset('images/complaints/complaint_image/' . $Complaint->image);
                    return '<img src="' . $url . '" width="60" height="60" class="img-thumbnail rounded" alt="img" />';
                })
                ->editColumn('review_status', function ($Complaint): string {
                    return $Complaint->review_status === 'Reviewed'
                        ? '<span class="badge bg-success">تم المراجعة</span>'
                        : '<span class="badge bg-warning text-dark">قيد المراجعة</span>';
                })
                ->addColumn('actions', function ($complaint) {
                    return '
               <a href="/dashboard/complaints/feedback/' . $complaint->id . '" 
           data-id="' . $complaint->id . '" 
           data-feedback="' . e($complaint->feedback ?? '') . '" 
           data-status="' . e($complaint->review_status ?? 'UnderReview') . '" 
           title=" تغذية راجعة "
           class="Popup" data-toggle="modal">
           <i class="fa fa-clipboard-check icon-md" style="color:blue;padding:4px"></i>
        </a>

        <a href="/dashboard/complaints/delete/' . $complaint->id . '" 
           data-id="' . $complaint->id . '" 
           data-name="' . htmlspecialchars($complaint->person_name) . '" 
           class="ConfirmLink" id="' . $complaint->id . '">
           <i class="fa fa-trash-alt icon-md" style="color:red"></i>
        </a>
    ';
                })
                ->rawColumns(['image', 'review_status', 'actions'])
                ->make(true);
        }
    }

    public function create()
    {
        return view('Home.complaints.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'person_name' => 'required|string|min:2|max:255',
            'phone'       => 'required|string|max:20',
            'title'       => 'required|string|min:3|max:255',
            'description' => 'required|string|min:5|max:5000',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->saveImages($request->file('image'), 'images/complaints/complaint_image');
        }

        Complaint::create([
            'person_name'   => $request->person_name,
            'phone'         => $request->phone,
            'title'         => $request->title,
            'description'   => $request->description,
            'image'         => $imagePath,
            'feedback'      => null,
            'review_status' => 'UnderReview',
        ]);

        return response()->json(['status' => 1, 'msg' => 'تم إرسال الشكوى بنجاح']);
    }
    function delete($id)
    {
        $Complaint = Complaint::findOrFail($id);

        $Complaint->isDelete = 1;
        $Complaint->save();

        return response()->json([
            'status' => 1,
            "msg" => "تم حذف الشكوى \"{$Complaint->person_name}\"  بنجاح"
        ]);
    }
    public function feedback($id)
    {
        $Complaint = Complaint::findOrFail($id);
        return view('Home.complaints.Feedback', compact('Complaint'));
    }
    public function updateFeedback(Request $request, $id)
    {
        $data = $request->validate([
            'feedback'      => 'nullable|string|max:5000',
            'review_status' => 'required|in:UnderReview,Reviewed',
        ]);

        $c = Complaint::findOrFail($id);
        $c->feedback      = $data['feedback'] ?? null;
        $c->review_status = $data['review_status'];
        $c->save();
        return response()->json(['ok' => true, 'msg' => 'تم تحديث المراجعة بنجاح.']);
    }
}
