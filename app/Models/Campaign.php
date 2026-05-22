<?php

namespace App\Models;

use App\Models\Camp;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'admin_id',
        'camp_id',
        'quantity',
        'status',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class); // campaigns.category_id -> categories.id
    }

    public function camps()
    {
        return $this->belongsToMany(
            Camp::class,
            'campaign_camp',
            'campaign_id',
            'camp_id'
        );
    }
    public function admin()
    {
        return $this->belongsTo(Admin::class); // campaigns.admin_id -> admins.id
    }
    public function giving()
    {
        return $this->belongsTo(Giving::class, 'giving_id');
    }
    public function givings()
    {
        return $this->belongsToMany(
            Giving::class,
            'campaign_giving',
            'campaign_id',
            'giving_id'
        )
            ->withPivot('quantity')
            ->with('doner', 'category');
    }

    public function deliveries()
    {
        return $this->hasMany(Campaign_delivery::class, 'campaign_id', 'id');
    }


    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at
            ? Carbon::parse($this->created_at)->locale('ar')->translatedFormat('j F Y')
            : null;
    }

    public function getUpdatedAtFormattedAttribute()
    {
        return $this->updated_at
            ? Carbon::parse($this->updated_at)->locale('ar')->translatedFormat('j F Y')
            : null;
    }


    protected $appends = ['created_at_formatted', 'updated_at_formatted'];
    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
