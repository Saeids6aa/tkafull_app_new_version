<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class family_children extends Model
{
    use HasFactory;
      protected $fillable = [
        'family_id',
        'name',
        'id_number',
        'birth_date',
        'gender',
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

}
