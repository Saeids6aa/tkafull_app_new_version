<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamiliyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            'name'    => $this->name,

            'address'  => $this->address,

            'camp' => [
                'id'   => $this->camp->id ?? null,
                'name' => $this->camp->name ?? null,
            ],
            'phone'     => $this->phone,
            'status' => $this->status ?? 'pending',
            'id_number'     => $this->id_number,
            'family_member'     => $this->family_member,
        ];
    }
}
