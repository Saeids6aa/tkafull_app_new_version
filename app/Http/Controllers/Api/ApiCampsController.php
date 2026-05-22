<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CampsResource;
use App\Models\Camp;
use Illuminate\Http\Request;

class ApiCampsController extends Controller
{
    public function index()
    {
        $camps = Camp::select('id', 'name')->get();

        return CampsResource::collection($camps)->additional([
            'status'  => 'success',
            'message' => 'Camps retrieved successfully',
        ], 200);
    }
}
