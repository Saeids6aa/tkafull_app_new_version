<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class campaignsDeleverResource extends JsonResource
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

              'family' => [
                'id'   => $this->family->id ?? null,
                'name' => $this->family->name ?? null,
                'id_number' => $this->family->id_number ?? null,
            ],

            'status' => $this->status,
            'updated_at' => $this->updated_at

        ];
    }
}
