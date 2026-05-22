<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class family_wive extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_id',
        'name',
        'id_number',
        'birth_date',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
