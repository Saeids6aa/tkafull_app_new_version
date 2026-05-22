<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class campaign_distributionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
           return [
            'id'          => $this->id,

            'campaign' => [
                'id'   => $this->campaign->id ?? null,
                'name' => $this->campaign->title ?? null,
            ],

            'status' => $this->status,

        ];
    }
}
