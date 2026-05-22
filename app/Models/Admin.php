<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'password',
        'image',
        'role',
        'donor_id',
        'adderss',
        'camp_id'
    ];
    protected $appends = ['image_url', 'created_at_formatted'];

    protected $hidden = [
        'password',
        'created_at',
        'updated_at',
    ];

    public function camps()
    {
        return $this->hasMany(Camp::class, 'manager_id');
    }


    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('images/admin/admin_image/' . $this->image);
        }
        return asset('images/default.png');
    }

    public function camp()
    {

        return $this->belongsTo(Camp::class, 'camp_id');
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at
            ? $this->created_at->format('Y-m-d H:i')
            : null;
    }
    public function isSuperAdmin()
    {
        return $this->role === 'super_admin';
    }

    public function isCampUser()
    {
        return in_array($this->role, ['camp_manager', 'field_staff']);
    }
}
