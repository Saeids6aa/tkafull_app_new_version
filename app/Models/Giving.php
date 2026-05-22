<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Giving extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'quantity',
        'original_quantity',
        'category_id',
        'doner_id',
        'item_id',
        'notes',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function doner()
    {
        return $this->belongsTo(Doner::class, 'doner_id');
    }

    public function campaigns()
    {
        return $this->belongsToMany(
            \App\Models\Campaign::class,
            'campaign_giving',
            'giving_id',
            'campaign_id'
        )->withPivot('quantity');
    }
}
