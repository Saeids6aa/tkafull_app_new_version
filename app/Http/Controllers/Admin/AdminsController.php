<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Doner;
use App\Models\Family;
use Carbon\Carbon;
use App\Traits\UploadImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use App\Models\Camp;

class AdminsController extends Controller
{
    use UploadImageTrait;

    function index()
    {
        return view('dashboard.admins.index');
    }

    public function AjaxDT(Request $request)
    {
        if (request()->ajax()) {

            $admins = Admin::select(
                'admins.id',
                'admins.name',
                'admins.phone',
                'admins.id_number',
                'admins.password',
                'admins.role',
                'admins.image',
                'admins.created_at',
                DB::raw("DATE_FORMAT(admins.created_at,'%Y-%m-%d') as Date")
            )
                ->where('admins.isDelete', 0);

            // فلترة حسب role
            if (!empty($request->role)) {
                $admins->where('admins.role', $request->role);
            }

            // فلترة حسب id_number
            if (!empty($request->id_number)) {
                $admins->where('admins.id_number', 'like', '%' . $request->id_number . '%');
            }


            $admins = $admins->get();
            return DataTables::of($admins)

                ->addColumn('actions', function ($admins) {
                    return ' <a href="/dashboard/admins/show/' . $admins->id . '"data-id="' . $admins->id . '" title="بيانات المسؤول"class="Popup" data-toggle="modal"><i class="la la-eye icon-xl" style="color:green;padding:4px"></i></a>
                            <a href="/dashboard/admins/edit/' . $admins->id . '" data-id="' . $admins->id . '" title="تعديل صلاحيةالمسؤول ' . ($admins->name) . '" class="Popup" data-toggle="modal"><i class="la la-edit icon-xl" style="color:blue;padding:4px"></i></a>
                            <a href="/dashboard/admins/delete/' . $admins->id . '" data-id="' . $admins->id . '"   data-name="' . htmlspecialchars($admins->name) . '"   class="ConfirmLink "' . ' id="' . $admins->id . '"><i class="fa fa-trash-alt icon-md" style="color:red"></i></a>';
                })->editColumn('image', function ($campaigns) {
                    $url = asset('images/admin/admin_image/' . $campaigns->image);
                    return '<img src="' . $url . '" border="0" style="border-radius: 8px;" width="60" height="60" class="img-rounded" align="center" />';
                })->editColumn('role', function ($row) {

                    if ($row->role === 'super_admin') {
                        return '<span class="badge bg-success">المدير</span>';
                    } elseif ($row->role === 'camp_manager') {
                        return '<span class="badge bg-warning">مدير المخيم</span>';
                    } elseif ($row->role === 'doner') {
                        return '<span class="badge bg-primary">المانح</span>';
                    } elseif ($row->role === 'field_staff') {
                        return '<span class="badge bg-info">الموظف الميداني</span>';
                    }
                })->rawColumns(['actions', 'image', 'role'])->make(true);
        }
    }


    public function create()
    {
        return view('dashboard.admins.create');
    }
    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'name'       => 'required|string|min:3|max:255',
                'phone' => [
                    'required',
                    'string',
                    'max:10',
                    Rule::unique('admins', 'phone'),
                ],
                'whatsupp_number' => 'nullable|numeric|digits_between:7,15|unique:admins,whatsupp_number',

                'adderss'    => 'required|min:3|max:255',
                'id_number' => [
                    'required',
                    'regex:/^[0-9]{9}$/',
                    Rule::unique('admins', 'id_number')
                ],
                'image'      => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',

                'role'       => 'required|in:super_admin,doner,field_staff,camp_manager,warehouse_manager',
                'password'   => 'required|string|min:6|max:32|confirmed',

                'donor_id'   => 'nullable|exists:doners,id',
                'camp_id'    => 'nullable|exists:camps,id'
            ],
            [
                'name.required' => 'الاسم مطلوب',
                'name.min' => 'الاسم يجب أن يكون على الأقل 3 أحرف',

                'phone.required' => 'رقم الهاتف مطلوب',
                'phone.regex' => 'صيغة رقم الهاتف غير صحيحة',
                'phone.unique' => 'رقم الهاتف مستخدم مسبقاً',

                'whatsupp_number.numeric' => 'رقم الواتساب يجب أن يحتوي أرقام فقط',
                'whatsupp_number.digits_between' => 'رقم الواتساب يجب أن يكون بين 8 و 15 رقم',
                'whatsupp_number.unique' => 'رقم الواتساب مستخدم مسبقاً',

                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.digits' => 'رقم الهوية يجب أن يكون 9 أرقام',
                'id_number.unique' => 'رقم الهوية مستخدم مسبقاً',

                'adderss.required' => 'العنوان مطلوب',
                'adderss.min' => 'العنوان يجب أن يكون على الأقل 3 أحرف',

                'image.image' => 'يجب أن يكون الملف صورة',
                'image.mimes' => 'صيغة الصورة غير مدعومة',
                'image.max' => 'حجم الصورة يجب ألا يتجاوز 5MB',

                'role.required' => 'الصلاحية مطلوبة',
                'role.in' => 'الصلاحية غير صحيحة',

                'password.min' => 'كلمة المرور قصيرة',
                'password.max' => 'كلمة المرور طويلة',
                'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
            ]
        );

        $imagePath = $this->saveImages($request->file('image'), 'images/admin/admin_image');
        $created_at = Carbon::now();

        DB::insert(
            'insert into admins (donor_id,camp_id,name,phone,whatsupp_number,id_number,adderss,password,image,role,created_at)
         values (?,?,?,?,?,?,?,?,?,?,?)',
            [
                $request->donor_id,
                $request->camp_id,
                $request->name,
                $request->phone,
                $request->whatsupp_number, // 🔥 الجديد
                $request->id_number,
                $request->adderss,
                bcrypt($request->password),
                $imagePath,
                $request->role,
                $created_at,
            ]
        );

        $admin_id = DB::getPdo()->lastInsertId();

        // ربط مدير المخيم
        if ($request->role == 'camp_manager' && $request->camp_id) {

            DB::table('camps')
                ->where('id', $request->camp_id)
                ->update([
                    'manager_id' => $admin_id
                ]);
        }

        return response()->json([
            'status' => 1,
            "msg" => "تم إضافة الأدمن \"$request->name\" بنجاح"
        ]);
    }
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('dashboard.admins.edit', compact('admin'));
    }



    public function update(Request $request, $id)
    {
        $Admin = Admin::findOrFail($id);

        $data = $request->validate(
            [
                'name'       => ['required', 'string', 'min:3', 'max:255'],
                'donor_id'   => ['nullable'],
                'adderss'    => ['required', 'string', 'min:3', 'max:255'],

                'phone' => [
                    'required',
                    'regex:/^\+?[0-9]{8,15}$/',
                    Rule::unique('admins', 'phone')->ignore($Admin->id),
                ],

                // 🔥 الجديد (واتساب)
                'whatsupp_number' => [
                    'nullable',
                    'numeric',
                    'digits_between:8,15',
                    Rule::unique('admins', 'whatsupp_number')->ignore($Admin->id),
                ],

                'id_number'  => [
                    'required',
                    'numeric',
                    Rule::unique('admins', 'id_number')->ignore($Admin->id),
                ],

                'image'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],

                'role'       => ['required', Rule::in(['super_admin', 'doner', 'field_staff', 'camp_manager', 'warehouse_manager'])],

                'password'   => ['nullable', 'string', 'min:6', 'max:32', 'confirmed'],
            ],
            [
                'name.required' => 'الاسم مطلوب',
                'phone.required' => 'رقم الهاتف مطلوب',
                'phone.regex' => 'صيغة رقم الهاتف غير صحيحة',
                'phone.unique' => 'رقم الهاتف مستخدم مسبقاً',

                'whatsupp_number.numeric' => 'رقم الواتساب يجب أن يكون أرقام فقط',
                'whatsupp_number.unique' => 'رقم الواتساب مستخدم مسبقاً',

                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.numeric' => 'رقم الهوية يجب أن يحتوي أرقاماً فقط',
                'id_number.unique' => 'رقم الهوية مستخدم مسبقاً',

                'image.image' => 'الملف يجب أن يكون صورة',
                'image.mimes' => 'صيغة الصورة غير مدعومة',
                'image.max' => 'أقصى حجم للصورة 2MB',

                'role.required' => 'الدور مطلوب',
                'role.in' => 'قيمة الدور غير صحيحة',

                'password.confirmed' => 'تأكيد كلمة المرور غير مطابق',

                'adderss.required' => 'العنوان مطلوب',
            ]
        );

        // 🔥 كلمة المرور
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        // 🔥 الصورة
        if ($request->hasFile('image')) {
            $filename = Str::uuid() . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('images/admin/admin_image'), $filename);
            $data['image'] = $filename;
        } else {
            unset($data['image']);
        }

        // 🔥 احتياط العنوان
        if (!isset($data['adderss'])) {
            $data['adderss'] = $Admin->adderss;
        }

        // 🔥 تحديث
        $Admin->update($data);

        return response()->json([
            'status' => 1,
            "msg" => "تم تحديث المشرف \"{$Admin->name}\" بنجاح"
        ]);
    }


    function delete($id)
    {
        $Admin = Admin::findOrFail($id);

        $Admin->isDelete = 1;
        $Admin->save();

        return response()->json([
            'status' => 1,
            "msg" => "تم حذف المشرف\"{$Admin->name}\"  بنجاح"
        ]);
    }


    public function show($id)
    {
        $admin = Admin::with('camp')->findOrFail($id);

        return view('dashboard.admins.show', compact('admin'));
    }

    public function approve_families()
    {
        return view('dashboard.admins.approve_families');
    }
    public function family_view($id)
    {
        $family = Family::with('camp')->findOrFail($id);

        return view('dashboard.families.approve_show', compact('family'));
    }

    public function approve_families_AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $families = Family::with('camp:id,name');

            if (!empty($request->id_number)) {
                $families->where('families.id_number', 'like', '%' . $request->id_number . '%');
            }

            if (!empty($request->camp_id)) {
                $families->where('families.camp_id', $request->camp_id);
            }

            if (!empty($request->family_member)) {
                $families->where('families.family_member', $request->family_member);
            }

            $families = $families->select(
                'families.id',
                'families.name',
                'families.phone',
                'families.id_number',
                'families.camp_id',
                'families.created_at',
                'families.family_member',
                'families.status',
                DB::raw("DATE_FORMAT(families.created_at,'%Y-%m-%d') as Date")
            )->where('families.status', 'pending')->get();


            return DataTables::of($families)

                // checkbox
                ->addColumn('checkbox', function ($row) {
                    return '<input type="checkbox" class="family_checkbox" value="' . $row->id . '">';
                })

                // اسم المخيم
                ->addColumn('camp_name', function ($row) {
                    return $row->camp?->name ?? '-';
                })

                // عرض التفاصيل
                ->addColumn('view', function ($row) {
                    return '
    <a href="/dashboard/admins/family-view/' . $row->id . '"
       class="btn btn-icon btn-light-primary btn-sm rounded Popup"
       title="عرض بيانات الأسرة">

       <i class="fa fa-eye"></i>

    </a>';
                })


                // اعتماد
                ->addColumn('change_status', function ($row) {
                    return '
    <button type="button"
        class="btn btn-icon btn-success btn-sm rounded active-btn"
        data-id="' . $row->id . '"
        title="اعتماد الأسرة">

        <i class="fa fa-check"></i>

    </button>';
                })


                // رفض
                ->addColumn('change_status_to_rejected', function ($row) {
                    return '
    <button type="button"
        class="btn btn-icon btn-light-danger btn-sm rounded reject-btn"
        data-id="' . $row->id . '"
        title="رفض الأسرة">

        <i class="fa fa-times"></i>

    </button>';
                })
                ->editColumn('status', function ($row) {

                    if ($row->status === 'approved') {
                        return '<span class="badge bg-success">معتمد</span>';
                    }

                    if ($row->status === 'pending') {
                        return '<span class="badge bg-primary">قيد المعالجة</span>';
                    }

                    if ($row->status === 'rejected') {
                        return '<span class="badge bg-danger">مرفوض</span>';
                    }
                })

                ->rawColumns([
                    'checkbox',
                    'view',
                    'change_status',
                    'change_status_to_rejected',
                    'status'
                ])

                ->make(true);
        }
    }
    public function bulk_family_status(Request $request)
    {

        $ids = $request->ids;

        $status = $request->status;

        Family::whereIn('id', $ids)->update([
            'status' => $status
        ]);

        return response()->json([
            'status' => 1,
            'msg' => 'تم تحديث حالة الأسر بنجاح'
        ]);
    }
    public function activate_family($id)
    {
        DB::beginTransaction();
        try {
            $families = DB::table('families')->where('id', $id)->first();
            if (!$families) {
                DB::rollBack();
                return response()->json(['status' => 0, 'msg' => 'families not found']);
            }
            $newStatus = $families->status == "pending" ? 'approved' : 'pending';
            DB::table('families')->where('id', $id)->update(['status' => $newStatus]);
            DB::commit();
            return response()->json(['status' => 1, 'msg' => 'families updated successfully']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => 0, 'msg' => 'families can\'t be updated', 'error' => $th->getMessage()]);
        }
    }


    public function reject_family($id)
    {
        DB::beginTransaction();
        try {
            $families = DB::table('families')->where('id', $id)->first();
            if (!$families) {
                DB::rollBack();
                return response()->json(['status' => 0, 'msg' => 'families not found']);
            }
            $newStatus = $families->status == "pending" ? 'rejected' : 'pending';
            DB::table('families')->where('id', $id)->update(['status' => $newStatus]);
            DB::commit();
            return response()->json(['status' => 1, 'msg' => 'families updated successfully']);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(data: ['status' => 0, 'msg' => 'families can\'t be updated', 'error' => $th->getMessage()]);
        }
    }



    public function edit_profile($id)
    {
        $id = auth('admin')->id();
        $admin = Admin::find($id);
        return view('dashboard.admins.profile.index', compact('admin'));
    }




    public function profile_updete(Request $request, $id)
    {
        $id = auth('admin')->id();
        $admin = Admin::findOrFail($id);
        // dd($request->all());

        $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'nullable|string|max:20',
            'adderss' => 'required|max:255',
            'id_number' => [
                'required',
                'numeric',
                'digits:9', // لازم يكون 9 خانات بالضبط
                Rule::unique('admins', 'id_number')->ignore($admin->id),
            ],

            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password'  => 'nullable|string|min:6|max:32|confirmed',
        ]);


        $admin->name      = $request->name;
        $admin->phone     = $request->phone;
        $admin->id_number = $request->id_number;
        $admin->adderss = $request->adderss;

        if ($request->hasFile('image')) {
            // حذف القديمة إذا موجودة
            if ($admin->image && file_exists(public_path('images/admin/admin_image/' . $admin->image))) {
                File::delete(public_path('images/admin/admin_image/' . $admin->image));
            }

            // رفع جديدة
            $newFilename = $this->saveImages($request->file('image'), 'images/admin/admin_image');
            $admin->image = $newFilename ?? $admin->image;
        }





        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return redirect()->back()->with('success', 'تم تحديث بياناتك الشخصية بنجاح ✅');
        // return response()->json(['status' => 1, 'msg' => 'تم تحديث بياناتك الشخصية بنجاح ✅']);
    }




    public function get_doners(Request $request)
    {
        $doners = Doner::select('id', 'name')->orderBy('name')->get();
        return response()->json($doners);
    }
    public function get_camps()
    {
        $camps = Camp::select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json($camps);
    }
}
