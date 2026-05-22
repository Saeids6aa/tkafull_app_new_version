<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\campaign_distributionResource;
use App\Http\Resources\campaignsDeleverResource;
use App\Http\Resources\campaignsResource;
use App\Models\Campaign;
use App\Models\Campaign_delivery;
use App\Models\Family;
use App\Traits\UploadImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApicampaignsController extends Controller
{
    use UploadImageTrait;

    public function index(Request $request)
    {
        $query = Campaign::with(['category']);

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $campaign = $query->paginate(5);

        if ($request->filled('title') && $campaign->total() === 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'الحملة غير موجودة',
                'data'    => [],
            ], 404);
        }

        return campaignsResource::collection($campaign)->additional([
            'status' => 'success',
            'message' => 'campaigns retrieved successfully',
        ], 200);
    }

    public function show($id)
    {
        $campaign = Campaign::withCount([
            'deliveries as completed_count' => function ($query) {
                $query->where('status', 'completed');
            }
        ])->find($id);

        if (!$campaign) {
            return response()->json([
                'status'  => 'error',
                'message' => 'الحملة غير موجودة',
                'data'    => [],
            ], 404);
        }

        return (new CampaignsResource($campaign))
            ->additional([
                'status'  => 'success',
                'message' => 'تم جلب بيانات الحملة بنجاح',
            ]);
    }


    public function campaign_delevery(Request $request)
    {
        $query = Campaign_delivery::with(['campaign', 'family']);

        if ($request->filled('id_number')) {
            $query->whereHas('family', function ($q) use ($request) {
                $q->where('id_number', 'like', '%' . $request->id_number . '%');
            });
        }

        $campaign_delivery = $query->paginate(5);

        if ($request->filled('id_number') && $campaign_delivery->total() === 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'المستفيد غير موجود',
                'data'    => [],
            ], 404);
        }

        return campaignsDeleverResource::collection($campaign_delivery)->additional([
            'status' => 'success',
            'message' => 'Data retrieved successfully',
        ], 200);
    }

    public function campaign_distribution(Request $request)
    {
        $query = Campaign::query()
            ->where('status', 'inProgress');

        // البحث بالعنوان لو موجود
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        $campaigns = $query->paginate(5);

        // لو ما لقى نتائج
        if ($request->filled('title') && $campaigns->total() === 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'الحملة غير موجودة',
                'data'    => [],
            ], 404);
        }

        $titles = collect($campaigns->items())->map(function ($campaign) {
            return [
                'id'    => $campaign->id,
                'title' => $campaign->title,
            ];
        });


        return response()->json([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => $titles,
        ], 200);
    }

    public function searchfamilyInCampaign(Request $request)
    {
        $request->validate([
            'id_number'   => 'required|numeric',
            'campaign_id' => 'required|exists:campaigns,id',
        ]);

        $family = DB::table('families')
            ->join('campaign_deliveries', 'families.id', '=', 'campaign_deliveries.family_id')
            ->join('campaigns', 'campaign_deliveries.campaign_id', '=', 'campaigns.id')
            ->where('families.id_number', $request->id_number)
            ->where('campaign_deliveries.campaign_id', $request->campaign_id)
            ->where('campaign_deliveries.status', 'inProgress')
            ->select(
                'families.name as family_name',
                'families.id as family_id',
                'campaigns.id as campaign_id',
                'campaigns.title as campaign_name'
            )
            ->first();

        if (!$family) {
            return response()->json([
                'status'  => 'error',
                'message' => 'المستفيد غير موجود في هذه الحملة أو انتهى التوزيع',
                'data'    => [],
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'تم جلب بيانات المستفيد',
            'data'    => [
                'family_name'   => $family->family_name,
                'campaign_name' => $family->campaign_name,
                'family_id' => $family->family_id,
                'campaign_id' => $family->campaign_id,
            ],
        ]);
    }


    public function documentDelevery(Request $request)
    {
        $request->validate(
            [
                'campaign_id' => 'required|exists:campaigns,id',
                'family_id'   => 'required|exists:families,id',
                'status'      => 'required|in:completed,incomplete',
                'description' => 'required|string|min:3|max:255',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ],
            [
                'status.in'             => 'يجب أن تكون الحالة إما مكتملة أو غير مكتملة.',
                'description.required'  => 'الوصف مطلوب.',
                'description.string'    => 'الوصف يجب أن يكون نصًا.',
                'description.min'       => 'الوصف يجب ألا يقل عن 3 أحرف.',
                'description.max'       => 'الوصف يجب ألا يزيد عن 255 حرفًا.',
                'image.image'           => 'الملف يجب أن يكون صورة.',
                'image.mimes'           => 'الصورة يجب أن تكون من نوع: jpeg, png, jpg, gif, webp.',
                'image.max'             => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
            ]
        );

        $imagePath = $request->hasFile('image')
            ? $this->saveImages($request->file('image'), 'images/campaigns/campaign_delevery')
            : null;

        $campaign = Campaign::findOrFail($request->campaign_id);
        $delivery = Campaign_delivery::where('campaign_id', $request->campaign_id)
            ->where('family_id', $request->family_id)
            ->firstOrFail();

        $wasCompleted    = ($delivery->status === 'completed');
        $willBeCompleted = ($request->status === 'completed');

        $delivery->update([
            'status'      => $request->status,
            'description' => $request->description,
            'image'       => $imagePath,
            'updated_at'  => now(),
        ]);

        if (!$wasCompleted && $willBeCompleted) {
            if ($campaign->quantity > 0) {
                $campaign->decrement('quantity', 1);
            }

            if ($campaign->quantity <= 0) {
                $campaign->update([
                    'status'     => 'Finished',
                    'updated_at' => now(),
                ]);
            }
        }

        $familyName = Family::where('id', $request->family_id)->value('name');

        return response()->json([
            'status'  => 'success',
            'message' => "تم تسليم الطرد للمستفيد \"{$familyName}\" بنجاح",
            'data'    => [
                'campaign_id' => $campaign->id,
                'campaign'    => $campaign->title,
                'family_id'   => $request->family_id,
                'family'      => $familyName,
                'status'      => $delivery->status,
                'remain_qty'  => $campaign->quantity,
            ]
        ], 200);
    }
}
