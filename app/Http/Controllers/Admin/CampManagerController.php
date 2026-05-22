<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Camp;
use App\Models\Family;
use Illuminate\Http\Request;

class CampManagerController extends Controller
{

public function dashboard()
{

$manager_id = auth('admin')->id();

$camp = Camp::where('manager_id',$manager_id)->first();

$families_count = Family::where('camp_id',$camp->id)->count();

$members_count = Family::where('camp_id',$camp->id)->sum('family_member');

$field_staff = Admin::where('camp_id',$camp->id)
->where('role','field_staff')
->count();

return view('dashboard.camp_manager.dashboard',compact(
'camp',
'families_count',
'members_count',
'field_staff'
));

}

}
