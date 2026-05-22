<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignCampDelivery extends Model
{
    protected $table = 'campaign_camp_deliveries';

    protected $fillable = [
        'campaign_id',
        'camp_id',
        'quantity',
        'delivered_by',
        'received_by',
        'notes'
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }
}
