<?php

namespace App\Http\Controllers\Admin;

use App\Filters\FamilyFilter;
use App\Http\Controllers\Controller;
use App\Models\Camp;
use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class familiesController extends Controller
{
    public function index()
    {

        $camps = Camp::orderBy('name')->get();

        return view('dashboard.families.index', compact('camps'));
    }


    public function ajaxDT(Request $request)
    {
        $filters = $request->all();

        $query = Family::with('camp:id,name')
            ->select(
                'id',
                'name',
                'status',
                'id_number',
                'family_member',
                'camp_id',
                'housing_type',
                'humanitarian_status',
                'has_income',
                'need_level',
                'created_at'
            );

        // ✅ تطبيق الفلاتر عبر الكلاس الاحترافي
        $query = (new \App\Filters\FamilyFilter($query, $filters))->apply();
        $humanMap = [
            'displaced' => 'نازح',
            'partially_damaged' => 'متضرر جزئياً',
            'fully_damaged' => 'مدمر بالكامل',
            'martyrs_family' => 'عائلة شهيد',
            'lost_breadwinner' => 'فاقد المعيل',
        ];

        $housingTypeMap = [
            'tent' => 'خيمة',
            'apartment' => 'شقة',
            'barracks' => 'بركس',
            'farm_room' => 'غرفة زراعية',
            'other' => 'أخرى',
        ];
        return DataTables::of($query)

            ->addColumn('camp_name', function ($row) {
                return $row->camp?->name ?? '-';
            })

            ->addColumn('actions', function ($family) {

                $user = auth()->guard('admin')->user();

                $actions = '<a href="/dashboard/families/show/' . $family->id . '"
                        class="Popup"
                        title="بيانات العائلة">
                        <i class="la la-eye icon-xl text-success px-1"></i>
                        </a>';

                if ($user->role !== 'field_staff') {

                    $actions .= '<a href="/dashboard/families/edit/' . $family->id . '"
                            title="تعديل بيانات العائلة">
                            <i class="la la-edit icon-xl text-primary px-1"></i>
                            </a>';

                    $actions .= '<a href="/dashboard/families/delete/' . $family->id . '"
                            class="ConfirmLink"
                            data-id="' . $family->id . '"
                            data-name="' . e($family->name) . '">
                            <i class="fa fa-trash-alt text-danger px-1"></i>
                            </a>';
                }

                return $actions;
            })

            ->editColumn('status', function ($row) {
                return match ($row->status) {
                    'approved' => '<span class="badge bg-success">معتمد</span>',
                    'pending'  => '<span class="badge bg-primary">قيد المعالجة</span>',
                    'rejected' => '<span class="badge bg-danger">مرفوض</span>',
                    default    => '-',
                };
            })

            ->editColumn('has_income', function ($row) {
                return $row->has_income
                    ? '<span class="badge bg-info">لديه دخل</span>'
                    : '<span class="badge bg-secondary">لا يوجد دخل</span>';
            })->editColumn('humanitarian_status', function ($row) use ($humanMap) {
                return $humanMap[$row->humanitarian_status] ?? '-';
            })->editColumn('housing_type', function ($row) use ($housingTypeMap) {
                return $housingTypeMap[$row->housing_type] ?? '-';
            })

            ->rawColumns(['actions', 'status', 'has_income'])
            ->make(true);
    }

    public function create()
    {
        $camps = Camp::select('id', 'name')->orderBy('name')->get();
        return view('dashboard.families.create', compact('camps'));
    }


  public function store(Request $request)
{

    $phone = preg_replace('/\D/', '', $request->phone ?? '');

    if (str_starts_with($phone, '970') || str_starts_with($phone, '972')) {
        $phone = substr($phone, 3);
    }

    if (str_starts_with($phone, '0')) {
        $phone = substr($phone, 1);
    }


    $request->merge(['phone' => $phone]);

    $request->validate([
        'name' => 'required|string|min:3|max:255',

        // أفراد الأسرة
        'wives.*.id_number' => 'nullable|digits:9',
        'children.*.id_number' => 'nullable|digits:9',
        'extra_members.*.id_number' => 'nullable|digits:9',

        // بيانات أساسية
        'phone' => [
            'required',
            'regex:/^5\d{8}$/',
            'unique:families,phone',
        ],

        'id_number' => [
            'required',
            'digits:9',
            'unique:families,id_number',
        ],

        'camp_id' => 'required|exists:camps,id',

        'humanitarian_status' => 'nullable|in:displaced,partially_damaged,fully_damaged,martyrs_family,lost_breadwinner',
        'need_level'          => 'nullable|in:high,medium,low',
        'family_member'       => 'nullable|integer|min:1',

        // 🏠 السكن
        'previous_address' => 'nullable|string|max:255',
        'current_address'  => 'nullable|string|max:255',
        'housing_type'     => 'nullable|in:tent,apartment,barracks,farm_room,other',
        'housing_status'   => 'nullable|in:good,medium,poor,uninhabitable',
        'displacement_count' => 'nullable|integer|min:0',

        // 💰 الدخل
        'income_amount' => 'nullable|numeric|min:0',
        'has_income'    => 'nullable|in:yes,no',

        // 📝 أخرى
        'notes' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

    ], [

        'name.required' => 'الاسم مطلوب',
        'name.min'      => 'الاسم يجب أن يكون على الأقل 3 أحرف',

        'phone.required' => 'رقم الهاتف مطلوب',
        'phone.regex'    => 'رقم الجوال غير صالح',
        'phone.unique'   => 'رقم الهاتف مسجل مسبقًا',

        'id_number.required' => 'رقم الهوية مطلوب',
        'id_number.digits'   => 'رقم الهوية يجب أن يتكون من 9 أرقام',
        'id_number.unique'   => 'رقم الهوية مسجل مسبقًا',

        'camp_id.required' => 'المخيم مطلوب',
        'camp_id.exists'   => 'المخيم المحدد غير موجود',

        'humanitarian_status.in' => 'القيمة المدخلة للحالة الإنسانية غير صحيحة',
        'need_level.in'          => 'القيمة المدخلة لدرجة الاحتياج غير صحيحة',

        'housing_type.in'   => 'نوع السكن غير صحيح',
        'housing_status.in' => 'حالة السكن غير صحيحة',

        'displacement_count.integer' => 'عدد مرات النزوح يجب أن يكون رقمًا',
        'displacement_count.min'     => 'عدد مرات النزوح لا يمكن أن يكون أقل من صفر',

        'income_amount.numeric' => 'قيمة الدخل يجب أن تكون رقمًا',
        'income_amount.min'     => 'قيمة الدخل لا يمكن أن تكون أقل من صفر',

        'wives.*.id_number.digits' => 'رقم هوية الزوجة يجب أن يتكون من 9 أرقام',
        'children.*.id_number.digits' => 'رقم هوية الابن يجب أن يتكون من 9 أرقام',
        'extra_members.*.id_number.digits' => 'رقم هوية الفرد الإضافي يجب أن يتكون من 9 أرقام',
    ]);

    $imageName = null;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images/admin/families'), $imageName);
    }

    // حد الزوجات
    if ($request->filled('wives') && count($request->wives) > 4) {
        return response()->json([
            'status' => 0,
            'msg'    => 'لا يمكن إضافة أكثر من 4 زوجات',
        ], 422);
    }

    DB::transaction(function () use ($request, $imageName) {

        // 🔥🔥 توليد row_key (الجديد فقط)
        $lastFamily = \App\Models\Family::orderBy('id', 'desc')->first();

        if ($lastFamily && $lastFamily->row_key) {
            $lastNumber = (int) str_replace('FAM', '', $lastFamily->row_key);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        $rowKey = 'FAM' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $family = Family::create([
            'row_key'            => $rowKey, // 🔥🔥 المضاف

            'name'                => $request->name,
            'phone'               => $request->phone,
            'id_number'           => $request->id_number,

            'humanitarian_status' => $request->humanitarian_status ?? null,
            'need_level'          => $request->need_level ?? null,

            'previous_address'    => $request->previous_address,
            'current_address'     => $request->current_address,
            'housing_type'        => $request->housing_type,
            'housing_status'      => $request->housing_status,
            'displacement_count'  => $request->displacement_count ?? 0,
            'camp_id'             => $request->camp_id,

            'has_income'          => $request->has_income === 'yes',
            'income_amount'       => $request->income_amount,
            'notes'               => $request->notes,

            'status'              => 'pending',
            'image'               => $imageName
        ]);

        // الزوجات
        if ($request->filled('wives')) {
            foreach (array_slice($request->wives, 0, 4) as $wife) {
                if (!empty($wife['name'])) {
                    $family->wives()->create([
                        'name'       => $wife['name'],
                        'id_number'  => $wife['id_number'] ?? null,
                        'birth_date' => $wife['birth_date'] ?? null,
                    ]);
                }
            }
        }

        // الأبناء
        if ($request->filled('children')) {
            foreach ($request->children as $child) {
                if (!empty($child['name'])) {
                    $family->children()->create([
                        'name'       => $child['name'],
                        'id_number'  => $child['id_number'] ?? null,
                        'birth_date' => $child['birth_date'] ?? null,
                        'gender'     => $child['gender'] ?? 'male',
                    ]);
                }
            }
        }

        // الأفراد الإضافيون
        if ($request->filled('extra_members')) {
            foreach ($request->extra_members as $member) {
                if (!empty($member['name'])) {
                    $family->extraMembers()->create([
                        'name'       => $member['name'],
                        'id_number'  => $member['id_number'] ?? null,
                        'birth_date' => $member['birth_date'] ?? null,
                        'reason'     => $member['reason'] ?? 'other',
                    ]);
                }
            }
        }

        // الاحتياجات الخاصة
        if ($request->filled('special_needs')) {
            foreach ($request->special_needs as $need) {
                if (!empty($need['type'])) {
                    $family->specialNeeds()->create([
                        'type' => $need['type'],
                    ]);
                }
            }
        }

        $family->recalculateFamilyMembers();
    });

    return response()->json([
        'status' => 1,
        'msg'    => 'تمت إضافة الأسرة بنجاح'
    ]);
}


    public function edit($id)
    {
        $family = Family::with([
            'wives',
            'children',
            'extraMembers',
            'specialNeeds'
        ])->findOrFail($id);

        $camps = Camp::select('id', 'name')->orderBy('name')->get();

        return view('dashboard.families.edit', compact('family', 'camps'));
    }


    public function update(Request $request, $id)
    {
        $family = Family::findOrFail($id);

        $request->validate(
            [
                'name' => 'required|string|min:3|max:255',

                'phone' => [
                    'required',
                    'regex:/^\+(970|972)5[0-9]{8}$/',
                    'unique:families,phone,' . $family->id,
                ],

                'id_number' => [
                    'required',
                    'digits:9',
                    'unique:families,id_number,' . $family->id,
                ],

                'camp_id'               => 'required|exists:camps,id',
                // 'family_member'         => 'required|integer|min:1',
                'humanitarian_status' => 'nullable|in:displaced,partially_damaged,fully_damaged,martyrs_family,lost_breadwinner,other',
                'need_level' => 'nullable|in:high,medium,low',
                'image'                 => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

                'previous_address'      => 'nullable|string|max:255',
                'current_address'       => 'nullable|string|max:255',
                'income_amount'         => 'nullable|numeric|min:0',

                'housing_type' => 'nullable|in:tent,apartment,barracks,farm_room',
                'housing_status' => 'nullable|in:good,medium,poor,uninhabitable',
                'displacement_count' => 'nullable|integer|min:0',
            ],
            [
                // الاسم
                'name.required' => 'الاسم مطلوب',
                'name.min'      => 'الاسم يجب أن يكون على الأقل 3 أحرف',

                // الهاتف
                'phone.required' => 'رقم الهاتف مطلوب',
                'phone.regex'    => 'رقم الجوال يجب أن يكون بصيغة +9705XXXXXXXX أو +9725XXXXXXXX',
                'phone.unique'   => 'رقم الهاتف مسجل مسبقًا',

                // الهوية
                'id_number.required' => 'رقم الهوية مطلوب',
                'id_number.digits'   => 'رقم الهوية يجب أن يتكون من 9 أرقام',
                'id_number.unique'   => 'رقم الهوية مسجل مسبقًا',

                // المخيم
                'camp_id.required' => 'المخيم مطلوب',
                'camp_id.exists'   => 'المخيم المحدد غير موجود',

                // الحالة
                'humanitarian_status.required' => 'نوع الحالة الإنسانية مطلوب',
                'need_level.required'          => 'درجة الاحتياج مطلوبة',
            ]
        );

        /* ===== الصورة (اختيارية) ===== */
        $imageName = $family->image;

        if ($request->hasFile('image')) {

            if ($family->image && file_exists(public_path('images/admin/families/' . $family->image))) {
                unlink(public_path('images/admin/families/' . $family->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/admin/families'), $imageName);
        }

        DB::transaction(function () use ($request, $family, $imageName) {

            $family->update([
                'name'                => $request->name,
                'phone'               => $request->phone,
                'id_number'           => $request->id_number,
                // 'family_member'       => $request->family_member,

                'humanitarian_status' => $request->humanitarian_status ?? null,
                'need_level' => $request->need_level ?? null,
                'previous_address'    => $request->previous_address,
                'current_address'     => $request->current_address,
                'housing_type'        => $request->housing_type ?: null,
                'housing_status'      => $request->housing_status ?: null,
                'displacement_count'  => $request->displacement_count !== null ? $request->displacement_count : null,
                'camp_id'             => $request->camp_id,

                'has_income' => $request->has_income ? 1 : 0,
                'income_amount'       => $request->income_amount,
                'notes'               => $request->notes,

                'image'               => $imageName,
            ]);
            $family->recalculateFamilyMembers();
        });


        return response()->json([
            'status' => 1,
            'msg'    => 'تم تحديث بيانات الأسرة بنجاح',
        ]);
    }


    public function delete($id)
    {
        $family = Family::find($id);

        if (!$family) {
            return response()->json([
                'status' => 0,
                'msg' => 'الأسرة غير موجودة أو تم حذفها مسبقًا'
            ], 404);
        }

        $family->delete();

        return response()->json([
            'status' => 1,
            'msg' => 'تم حذف الأسرة بنجاح'
        ]);
    }


    public function show($id)
    {
        $family = Family::with([
            'camp:id,name',
            'wives',
            'children',
            'extraMembers',
            'specialNeeds',
        ])->findOrFail($id);

        return view('dashboard.families.show', compact('family'));
    }

    //add new child
    public function createNewChild(Family $family)
    {
        return view('dashboard.families.addNewChild', compact('family'));
    }

    public function storeNewChild(Request $request, Family $family)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255',

            'id_number' => [
                'nullable',
                'digits:9',
                'unique:family_childrens,id_number',
            ],

            'birth_date' => 'required|date',

            'gender' => 'required|in:male,female',
        ], [
            'name.required' => 'اسم المولود مطلوب',

            'id_number.digits' => 'رقم الهوية يجب أن يتكون من 9 أرقام',
            'id_number.unique' => 'رقم الهوية مستخدم مسبقًا',

            'birth_date.required' => 'تاريخ الميلاد مطلوب',

            'gender.required' => 'الجنس مطلوب',
        ]);

        DB::transaction(function () use ($request, $family) {

            // 1️⃣ إضافة الابن
            $family->children()->create([
                'name'       => $request->name,
                'id_number'  => $request->id_number,
                'birth_date' => $request->birth_date,
                'gender'     => $request->gender,
            ]);

            // 2️⃣ تحديث عدد أفراد الأسرة
            $family->increment('family_member');
        });

        $family->recalculateFamilyMembers();


        return response()->json([
            'status' => 1,
            'msg'    => 'تمت إضافة المولود بنجاح',
            'close'  => true,
            'refresh' => true, // لتحديث المودال
        ]);
    }

    //Add New Wife


    public function createNewWife(Family $family)
    {
        return view('dashboard.families.addNewWife', compact('family'));
    }

    public function storeNewWife(Request $request, Family $family)
    {
        if ($family->wives()->count() >= 4) {
            return response()->json([
                'status' => 0,
                'msg' => 'لا يمكن إضافة أكثر من 4 زوجات'
            ], 422);
        }

        $request->validate([
            'name' => 'required|string|min:3|max:255',

            'id_number' => [
                'nullable',
                'digits:9',
                'unique:family_wives,id_number',
            ],

            'birth_date' => 'nullable|date',
        ], [
            'name.required' => 'اسم الزوجة مطلوب',

            'id_number.digits' => 'رقم الهوية يجب أن يتكون من 9 أرقام',
            'id_number.unique' => 'رقم الهوية مستخدم مسبقًا',

            'birth_date.required' => 'تاريخ الميلاد مطلوب',

        ]);

        $family->wives()->create([
            'name' => $request->name,
            'id_number' => $request->id_number,
            'birth_date' => $request->birth_date,
        ]);

        $family->recalculateFamilyMembers();


        return response()->json([
            'status' => 1,
            'msg' => 'تمت إضافة الزوجة بنجاح',
            'close' => true,
            'refresh' => true,
        ]);
    }
}
