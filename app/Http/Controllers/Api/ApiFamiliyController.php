<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FamiliyResource;
use App\Models\Family;
use Illuminate\Http\Request;

class ApiFamiliyController extends Controller
{
    public function index(Request $request)
    {
        $query = Family::with(['camp',]);

        if ($request->filled('id_number')) {
            $query->where('id_number', 'like', '%' . $request->id_number . '%');
        }

        $families = $query->paginate(5);

        if ($request->filled('id_number') && $families->total() === 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'رقم الهوية غير صحيح أو غير موجود لدينا',
                'data'    => [],
            ], 404);
        }


        return FamiliyResource::collection($families)->additional([
            'status' => 'success',
            'message' => 'Families retrieved successfully',
        ], 200);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate(
                [
                    'name'          => 'required|string|min:3|max:255',
                    'address'       => 'required|string|min:3|max:255',
                    'id_number'     => 'required|min:9|numeric|unique:families,id_number',
                    'family_member' => 'required|integer|min:1',
                    'camp_id'       => 'required|exists:camps,id',
                    'phone' => [
                        'required',
                        'regex:/^\+?[0-9]{0,13}$/',
                        'unique:families,phone',
                    ],
                ],
                [
                    'name.required' => 'الاسم مطلوب',
                    'name.string'   => 'الاسم يجب ان يكون نص',
                    'name.min'      => 'الاسم يجب ان يكون علي الاقل 3 احرف',
                    'name.max'      => 'الاسم يجب ان لا يتعدي 255 حرف',

                    'address.required' => 'العنوان مطلوب',
                    'address.string'   => 'العنوان يجب ان يكون نص',
                    'address.min'      => 'العنوان يجب ان يكون علي الاقل 3 احرف',
                    'address.max'      => 'العنوان يجب ان لا يتعدي 255 حرف',

                    'id_number.required' => 'رقم الهوية مطلوب',
                    'id_number.numeric'  => 'رقم الهوية يجب ان يكون أرقام فقط',
                    'id_number.unique'   => 'رقم الهوية مسجل مسبقاً',

                    'family_member.required' => 'عدد افراد الاسرة مطلوب',
                    'family_member.integer'  => 'عدد افراد الاسرة يجب ان يكون رقم',
                    'family_member.min'      => 'يجب ان يكون أقل عدد للاسرة 1',

                    'camp_id.required' => 'المخيم مطلوب',
                    'camp_id.exists'   => 'المخيم غير موجود',

                    'phone.required'   => 'رقم الهاتف مطلوب',
                    'phone.regex'      => 'صيغة رقم الهاتف غير صحيحة',
                    'phone.unique'     => 'رقم الهاتف مسجل مسبقاً',
                ]
            );

            $family = Family::create($validated);


            return (new FamiliyResource($family))->additional([
                'status'  => 'success',
                'message' => 'Family added successfully',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'فشل التحقق من البيانات',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'حدث خطأ غير متوقع',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
