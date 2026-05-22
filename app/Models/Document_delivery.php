<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document_delivery extends Model
{  protected $table = 'document_deliveries';

    protected $fillable = [
        'campaign_id',
        'description',
        'image',
        'isDelete',
    ];

    protected $attributes = [
        'isDelete' => 0,
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function getImagePathAttribute()
    {
        return asset('images/campaigns/document/' . $this->image);
    }

}
