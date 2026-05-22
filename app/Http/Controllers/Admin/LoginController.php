<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

      public function login()
    {
        return view('Home.login');
    }


    public function store(Request $request)
    {
        $request->validate(
            [
                'id_number' => 'required',
                'password' => 'required',
            ],
        );

        if (!Auth::guard('admin')->attempt(
            $this->credentials($request)
        )) {

            return back()->withErrors([
                'message' => 'خطأ في رقم الهوية او كلمة المرور !'
            ]);
        }
        return redirect()->route('dashboard');
    }


    protected function credentials(Request $request)
    {
        return $request->only($this->username(), 'password');
    }

     public function username()
    {
        return 'id_number';
    }


    public function logout(Request $request)
    {
        auth()->guard('admin')->logout();
        $request->session()->invalidate();
        return redirect()->route('admin.login');
    }

}
