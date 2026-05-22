<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    use HasFactory;
    protected $table = "families";

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'family_member',
        'previous_address',
        'current_address',
        'housing_type',
        'housing_status',
        'humanitarian_status',
        'need_level',
        'has_income',
        'income_amount',
        'displacement_count',
        'notes',
        'camp_id',
        'status',
        'image',
        'row_key',

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($family) {

            if (!$family->row_key) {

                $last = self::orderBy('id', 'desc')->first();

                if ($last && $last->row_key) {
                    $num = (int) str_replace('FAM', '', $last->row_key);
                    $next = $num + 1;
                } else {
                    $next = 1;
                }

                $family->row_key = 'FAM' . str_pad($next, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function wives()
    {
        return $this->hasMany(family_wive::class);
    }

    public function children()
    {
        return $this->hasMany(family_children::class);
    }

    public function extraMembers()
    {
        return $this->hasMany(family_extra_members::class);
    }

    public function specialNeeds()
    {
        return $this->hasMany(family_special_needs::class);
    }

    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }
    public function campaignDeliveries()
    {
        return $this->hasMany(Campaign_delivery::class, 'family_id');
    }

    public function recalculateFamilyMembers(): void
    {
        $this->family_member =
            1
            + $this->wives()->count()
            + $this->children()->count()
            + $this->extraMembers()->count();

        $this->save();
    }
    public function deliveries()
    {
        return $this->hasMany(Campaign_delivery::class, 'family_id');
    }

    public function getHumanitarianStatusLabelAttribute()
    {
        return [
            'displaced' => 'نازح',
            'partially_damaged' => 'متضرر جزئياً',
            'fully_damaged' => 'مدمر بالكامل',
            'martyrs_family' => 'عائلة شهيد',
            'lost_breadwinner' => 'فاقد المعيل',
        ][$this->humanitarian_status] ?? '-';
    }
    public function getHousingTypeLabelAttribute()
    {
        return [
            'tent' => 'خيمة',
            'apartment' => 'شقة',
            'barracks' => 'بركس',
            'farm_room' => 'غرفة زراعية',
            'other' => 'أخرى',
        ][$this->housing_type] ?? '-';
    }

    public function getHousingStatusLabelAttribute()
    {
        return [
            'good' => 'جيد',
            'medium' => 'متوسط',
            'poor' => 'سيء',
            'uninhabitable' => 'غير صالح للسكن',
        ][$this->housing_status] ?? '-';
    }

    public function getNeedLevelLabelAttribute()
    {
        return [
            'high' => 'عالي',
            'medium' => 'متوسط',
            'low' => 'منخفض',
        ][$this->need_level] ?? '-';
    }
    public function getHasIncomeLabelAttribute()
    {
        return $this->has_income ? 'نعم' : 'لا';
    }
}
