<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Camp;
use App\Models\Campaign;
use App\Models\Campaign_delivery;
use App\Models\Category;
use App\Models\Doner;
use App\Models\Family;
use Illuminate\Http\Request;

class ApiIndexController extends Controller
{
    public function index()
    {

        $famililiesCount = Family::where('status', 'approved')->count();
        $Campaign_deliveryCount = Campaign_delivery::where('status', 'completed')->count();
        $campsCount = Camp::count();
        $donersCount = Doner::count();
        $categoriesCount = Category::count();
        $campiagnCount = Campaign::count();


        return response()->json([
            'status'  => 'success',
            'data'    => [
                'famililiesCount'        => $famililiesCount,
                'Campaign_deliveryCount'      => $Campaign_deliveryCount,
                'campsCount'     => $campsCount,
                'donersCount'   => $donersCount,
                'categoriesCount'     => $categoriesCount,
                'campiagnCount'     => $campiagnCount,
            ]
        ], 200);
    }
}
