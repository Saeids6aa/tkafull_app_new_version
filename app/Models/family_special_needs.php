<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class family_special_needs extends Model
{
    use HasFactory;
    protected $fillable = [
        'family_id',
        'type',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
