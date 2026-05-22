<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Camp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\FamiliesImportTemplateExport;

class CampsController extends Controller
{
    public function index()
    {
        return view('dashboard.camps.index');
    }

    public function show($id)
    {
        $camp = Camp::with([
            'manager',
            'families',
            'fieldStaff'
        ])->findOrFail($id);

        $families_count = $camp->families()->count();
        $members_count = $camp->families()->sum('family_member');
        return view('dashboard.camps.show', compact(
            'camp',
            'families_count',
            'members_count'
        ));
    }
    public function AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $camps = DB::table('camps')

                ->leftJoin('admins as manager', function ($join) {
                    $join->on('manager.id', '=', 'camps.manager_id')
                        ->where('manager.isdelete', 0);
                })

                ->where('camps.isdelete', 0)

                ->select(
                    'camps.id',
                    'camps.name',
                    'camps.address',
                    'camps.created_at',

                    'manager.name as manager_name',
                    'manager.phone as manager_phone',

                    DB::raw("DATE_FORMAT(camps.created_at,'%Y-%m-%d') as Date")
                );

            return DataTables::of($camps)

                ->addColumn('actions', function ($row) {

                    return '

<a href="/dashboard/camps/show/' . $row->id . '"
class="Popup"
title="عرض بيانات المخيم">
<i class="la la-eye icon-xl text-info"></i>
</a>

<a href="/dashboard/camps/edit/' . $row->id . '"
class="Popup"
title="تعديل المخيم">
<i class="la la-edit icon-xl text-primary"></i>
</a>

<a href="/dashboard/camps/delete/' . $row->id . '"
data-name="' . htmlspecialchars($row->name) . '"
class="ConfirmLink">
<i class="fa fa-trash-alt icon-md text-danger"></i>
</a>

<a href="/dashboard/camps/export-families-template/' . $row->id . '"
title="تصدير قالب الأسر">
<i class="fa fa-file-excel icon-xl text-success"></i>
</a>

';
                })

                ->editColumn('manager_name', function ($row) {

                    if (!$row->manager_name) {
                        return '<span class="badge badge-light">لا يوجد مدير</span>';
                    }

                    return '
<div class="d-flex align-items-center justify-content-center">

    <div class="symbol symbol-40px me-2">
        <span class="symbol-label bg-light-primary">
            <i class="fa fa-user text-primary"></i>
        </span>
    </div>

    <div class="text-start">
        <div class="fw-bold">' . $row->manager_name . '</div>
        <div class="text-muted fs-7">' . $row->manager_phone . '</div>
    </div>

</div>
';
                })

                ->rawColumns(['actions', 'manager_name'])

                ->make(true);
        }
    }
    public function create()
    {
        $admins = Admin::where('role', 'camp_manager')
            ->where('isdelete', 0)
            ->whereNull('camp_id')
            ->get();
        return view('dashboard.camps.create', compact('admins'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name'       => 'required|string|min:3|max:255',
                'address'    => 'required|string|min:3|max:255',
                'manager_id' => 'nullable|exists:admins,id',

                'type' => 'required|in:tents,shader,shelter_center,zingo,other',
                'city' => 'required|string|max:255',
                'geo_address' => 'nullable|string|max:255',
            ],
            [
                'name.required' => 'الاسم مطلوب',
                'address.required' => 'العنوان مطلوب',
                'type.required' => 'نوع المخيم مطلوب',
                'city.required' => 'المدينة مطلوبة',
            ]
        );

        $created_at = Carbon::now();


        DB::insert(
            'insert into camps (name,address,type,city,geo_address,manager_id,created_at)
         values (?,?,?,?,?,?,?)',
            [
                $request->name,
                $request->address,
                $request->type,
                $request->city,
                $request->geo_address,
                $request->manager_id,
                $created_at
            ]
        );

        // 🔥 جلب ID المخيم
        $camp_id = DB::getPdo()->lastInsertId();

        // 🔥 ربط المدير بالمخيم
        if ($request->manager_id) {

            // فك أي ارتباط قديم لنفس المدير (اختياري احترافي 🔥)
            DB::table('admins')
                ->where('id', $request->manager_id)
                ->update([
                    'camp_id' => $camp_id
                ]);
        }

        return response()->json([
            'status' => 1,
            'msg' => 'تمت إضافة المخيم بنجاح'
        ]);
    }

    public function edit($id)
    {
        $camp = Camp::with(['manager', 'fieldStaff'])->findOrFail($id);

        $admins = Admin::where('role', 'camp_manager')
            ->where('isdelete', 0) // 🔥 مهم
            ->where(function ($q) use ($camp) {
                $q->whereNull('camp_id')
                    ->orWhere('id', $camp->manager_id);
            })
            ->get();

        return view('dashboard.camps.edit', compact('camp', 'admins'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|min:3|max:255',
            'address'    => 'required|string|min:3|max:255',
            'manager_id' => 'nullable|exists:admins,id',

            // 🔥 الأعمدة الجديدة
            'type' => 'required|in:tents,shader,shelter_center,zingo,other',
            'city' => 'required|string|max:255',
            'geo_address' => 'nullable|string|max:255',
        ]);

        $camp = Camp::findOrFail($id);

        $old_manager_id = $camp->manager_id;
        $new_manager_id = $request->manager_id;

        // 🔥 تحديث كل البيانات
        $camp->name = $request->name;
        $camp->address = $request->address;
        $camp->type = $request->type;
        $camp->city = $request->city;
        $camp->geo_address = $request->geo_address;
        $camp->manager_id = $new_manager_id;

        $camp->save();

        // 🔥 فقط إذا تغير المدير
        if ($old_manager_id != $new_manager_id) {

            // فك المدير القديم
            if ($old_manager_id) {
                DB::table('admins')
                    ->where('id', $old_manager_id)
                    ->update(['camp_id' => null]);
            }

            // ربط المدير الجديد
            if ($new_manager_id) {
                DB::table('admins')
                    ->where('id', $new_manager_id)
                    ->update(['camp_id' => $camp->id]);
            }
        }

        return response()->json([
            'status' => 1,
            'msg' => 'تم تحديث بيانات المخيم بنجاح'
        ]);
    }


    public function delete($id)
    {
        Camp::where('id', $id)->update(['isdelete' => 1]);
        return response()->json(['status' => 1, 'msg' => 'تم حذف المخيم بنجاح']);
    }

    public function exportFamiliesTemplate($id)
    {
        $camp = Camp::findOrFail($id);

        $fileName = 'قالب_الأسر_' . preg_replace('/[^\p{Arabic}\w\s-]/u', '', $camp->name) . '.xlsx';

        return Excel::download(
            new FamiliesImportTemplateExport($id),
            $fileName
        );
    }
}
