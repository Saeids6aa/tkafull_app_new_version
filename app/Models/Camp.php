<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camp extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'manager_id'
    ];
    public function families()
    {
        return $this->hasMany(Family::class);
    }
public function manager()
{
    return $this->belongsTo(Admin::class, 'manager_id');
}


public function fieldStaff()
{
    return $this->hasMany(Admin::class, 'camp_id')
                ->where('role', 'field_staff');
}
}
