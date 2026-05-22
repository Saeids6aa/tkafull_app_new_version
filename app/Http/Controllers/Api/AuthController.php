<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Traits\UploadImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class AuthController extends Controller
{
    use UploadImageTrait;

    public function login(Request $request)
    {


        $credentials = $request->validate([
            'name'    => 'required',
            'password' => 'required',
        ]);

        if (!Auth::guard('admin')->attempt($credentials)) {
            return response()->json([
                'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة'
            ], 401);
        }

        $admin = Auth::guard('admin')->user();
        $token = $admin->createToken('AdminToken', ['admin'])->plainTextToken;

        return response()->json([
            'admin' => $admin,
            'token' => $token,
        ]);
    }


    public function logout(Request $request)
    {
        $request->user('admin')->currentAccessToken()->delete();

        return response()->json([
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }



    public function profile_update(Request $request)
    {

        $id = auth('api')->id();
        $admin = Admin::where('id', $id)->first();

        $request->validate([
            'name'      => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^\+?[0-9]{0,13}$/',
                Rule::unique('admins', 'phone')->ignore($admin->id),
            ],
            'id_number' => [
                'nullable',
                'numeric',
                'digits:9',
                Rule::unique('admins', 'id_number')->ignore($admin->id),
            ],

            'adderss'   => 'required|max:255',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password'  => 'nullable|string|min:6|max:32|confirmed',
        ]);


        $data = $request->only(['name', 'phone', 'id_number', 'address']);

        if ($request->hasFile('image')) {
            if ($admin->image && file_exists(public_path('images/admin/admin_image/' . $admin->image))) {
                File::delete(public_path('images/admin/admin_image/' . $admin->image));
            }

            $newFilename = $this->saveImages($request->file('image'), 'images/admin/admin_image');
            $admin->image = $newFilename ?? $admin->image;
        }

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }


        // if ($request->filled('id_number')) {
        //     $admin->id_number = $request->id_number;
        // }



        $admin->update($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'تم تحديث بياناتك الشخصية بنجاح ',
            'data'    => [
                'id'        => $admin->id,
                'name'      => $admin->name,
                'phone'     => $admin->phone,
                'adderss'   => $admin->adderss,
                'image'     => $admin->image ? asset('images/admin/admin_image/' . $admin->image) : null,
            ]
        ], 200);
    }
}
