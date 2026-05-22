<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class complanint extends Model
{
    use HasFactory;
    protected $fillable = [
        'person_name',
        'phone',
        'title',
        'description',
        'image',
        'feedback',
        'review_status',

    ];
}
