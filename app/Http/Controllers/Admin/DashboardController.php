<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Camp;
use App\Models\Campaign;
use App\Models\Campaign_delivery;
use App\Models\Doner;
use App\Models\Family;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

public function index()
{

$admin = auth('admin')->user();


/* ============================
   إذا كان مدير مخيم
============================ */

if($admin->role == 'camp_manager'){

    $camp = Camp::where('manager_id',$admin->id)->first();

    $total_families = Family::where('camp_id',$camp->id)
        ->where('status','approved')
        ->count();

    $camps_stats = Camp::where('id',$camp->id)
        ->withCount(['families'=>function($q){
            $q->where('status','approved');
        }])
        ->get();

    foreach ($camps_stats as $camp_stat) {

        $camp_stat->percentage = 100;

    }

    return view('dashboard', [

        'camps_count' => 1,

        'families_count' => $total_families,

        'deliveries_count' => Campaign_delivery::where('status','completed')
            ->whereHas('family',function($q) use ($camp){
                $q->where('camp_id',$camp->id);
            })
            ->count(),

        'donors_count' => Doner::count(),

        'Campaign_count' => Campaign::where('status','Finished')
            ->whereHas('camps',function($q) use ($camp){
                $q->where('camps.id',$camp->id);
            })
            ->count(),

        'camps_stats' => $camps_stats,

        'campaign_deliveries' => Campaign_delivery::with(['family','campaign'])
            ->whereHas('family',function($q) use ($camp){
                $q->where('camp_id',$camp->id);
            })
            ->latest()
            ->take(5)
            ->get(),

        'complanints' => Campaign::with('camps')
            ->whereHas('camps',function($q) use ($camp){
                $q->where('camps.id',$camp->id);
            })
            ->latest()
            ->take(5)
            ->get(),

    ]);

}


/* ============================
   إذا كان سوبر أدمن
============================ */

$total_families = Family::where('status','approved')->count();

$camps_stats = Camp::withCount(['families' => function ($q) {
    $q->where('status','approved');
}])->get();

foreach ($camps_stats as $camp) {

    $camp->percentage = $total_families > 0
        ? round(($camp->families_count / $total_families) * 100, 1)
        : 0;
}

return view('dashboard', [

    'camps_count' => Camp::count(),

    'families_count' => $total_families,

    'deliveries_count' => Campaign_delivery::where('status','completed')->count(),

    'donors_count' => Doner::count(),

    'Campaign_count' => Campaign::where('status','Finished')->count(),

    'camps_stats' => $camps_stats,

    'campaign_deliveries' => Campaign_delivery::with(['family','campaign'])
        ->lastCompleted()
        ->take(5)
        ->get(),

    'complanints' => Campaign::with('camps')
        ->latest()
        ->take(5)
        ->get(),
]);

}

}
