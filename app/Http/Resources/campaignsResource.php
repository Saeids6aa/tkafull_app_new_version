<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignsResource extends JsonResource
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
            'title'       => $this->title,
            'description' => $this->description,

            'category' => [
                'id'   => $this->category->id ?? null,
                'name' => $this->category->name ?? null,
            ],

            'camp' => [
                'id'   => $this->camp->id ?? null,
                'name' => $this->camp->name ?? null,
            ],

            'status' => $this->status,

            'beneficiaries_count' => $this->completed_count ?? 0,
            'start_date' => $this->created_at_formatted,
            'end_date' => $this->updated_at_formatted,
        ];
    }
}
