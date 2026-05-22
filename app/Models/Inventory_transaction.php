<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory_transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'quantity',
        'reference_type',
        'reference_id',
        'admin_id',
        'item_id',
        'giving_id',
        'note'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

public function campaign()
{
    return $this->belongsTo(Campaign::class, 'reference_id');
}

    public function campDelivery()
    {
        return $this->belongsTo(CampaignCampDelivery::class, 'reference_id');
    }

    public function giving()
    {
        return $this->belongsTo(Giving::class, 'giving_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }


}
