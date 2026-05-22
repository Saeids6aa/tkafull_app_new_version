<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign_delivery extends Model
{
    use HasFactory;
    protected $fillable = [
        'status',
        'campaign_id',
        'family_id',
        'admin_id',
        'image',
        'description',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
    public function scopeLastCompleted($query, $limit = 5)
    {
        return $query->where('status', 'completed')->latest()->take($limit);
    }
}
