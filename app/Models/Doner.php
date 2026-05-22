<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doner extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'contact_phone',
        'address',
    ];
    public function givings()
    {
        return $this->hasMany(\App\Models\Giving::class);
    }
}
